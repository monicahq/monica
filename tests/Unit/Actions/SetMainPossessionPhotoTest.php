<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\SetMainPossessionPhoto;
use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\File;
use App\Models\Possession;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SetMainPossessionPhotoTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_makes_a_secondary_photo_the_main_one(): void
    {
        Queue::fake();

        $oscar = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $oscar->account_id]);
        $machine = Possession::factory()->create(['vault_id' => $vault->id, 'name' => 'Espresso machine']);
        $receipt = File::factory()->image()->create(['account_id' => $oscar->account_id, 'vault_id' => $vault->id]);
        $front = File::factory()->image()->create(['account_id' => $oscar->account_id, 'vault_id' => $vault->id]);
        $machine->photos()->attach($receipt, ['is_main' => true]);
        $machine->photos()->attach($front, ['is_main' => false]);

        new SetMainPossessionPhoto(user: $oscar, possession: $machine, file: $front)->execute();

        $this->assertDatabaseHas('possession_file', ['possession_id' => $machine->id, 'file_id' => $front->id, 'is_main' => true]);
        $this->assertDatabaseHas('possession_file', ['possession_id' => $machine->id, 'file_id' => $receipt->id, 'is_main' => false]);

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::PossessionMainPhotoChange
                && $job->parameters === ['name' => 'Espresso machine']
                && $job->isAbout($machine),
        );
    }

    #[Test]
    public function it_refuses_a_photo_of_another_possession(): void
    {
        $oscar = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $oscar->account_id]);
        $machine = Possession::factory()->create(['vault_id' => $vault->id]);
        $grinder = Possession::factory()->create(['vault_id' => $vault->id]);
        $photo = File::factory()->image()->create(['account_id' => $oscar->account_id, 'vault_id' => $vault->id]);
        $grinder->photos()->attach($photo, ['is_main' => true]);

        $this->expectException(ModelNotFoundException::class);

        new SetMainPossessionPhoto(user: $oscar, possession: $machine, file: $photo)->execute();
    }

    #[Test]
    public function it_refuses_a_possession_of_another_account(): void
    {
        $oscar = User::factory()->create();
        $machine = Possession::factory()->create();
        $photo = File::factory()->image()->create(['account_id' => $machine->account_id, 'vault_id' => $machine->vault_id]);
        $machine->photos()->attach($photo, ['is_main' => true]);

        $this->expectException(ModelNotFoundException::class);

        new SetMainPossessionPhoto(user: $oscar, possession: $machine, file: $photo)->execute();
    }
}
