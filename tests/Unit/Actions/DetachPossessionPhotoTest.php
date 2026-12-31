<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\DetachPossessionPhoto;
use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\File;
use App\Models\Possession;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class DetachPossessionPhotoTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_removes_a_secondary_photo_and_releases_its_file(): void
    {
        Queue::fake();

        $kevin = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $kevin->account_id]);
        $jar = Possession::factory()->create(['vault_id' => $vault->id, 'name' => 'Candy jar']);
        $front = File::factory()->image()->used(1)->create(['account_id' => $kevin->account_id, 'vault_id' => $vault->id]);
        $blurry = File::factory()->image()->used(1)->create(['account_id' => $kevin->account_id, 'vault_id' => $vault->id]);
        $jar->photos()->attach($front, ['is_main' => true]);
        $jar->photos()->attach($blurry, ['is_main' => false]);

        new DetachPossessionPhoto(user: $kevin, possession: $jar, file: $blurry)->execute();

        $this->assertEquals([$front->id], $jar->photos()->pluck('files.id')->all());
        $this->assertSame(0, $blurry->refresh()->reference_count);
        $this->assertInstanceOf(CarbonImmutable::class, $blurry->orphaned_at);

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::PossessionPhotoRemoval
                && $job->parameters === ['name' => 'Candy jar']
                && $job->isAbout($jar),
        );
    }

    #[Test]
    public function removing_the_main_photo_makes_the_earliest_added_of_the_others_main(): void
    {
        Queue::fake();

        $kevin = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $kevin->account_id]);
        $jar = Possession::factory()->create(['vault_id' => $vault->id]);
        [$main, $earliest, $latest] = File::factory()->image()->used(1)->count(3)->create(['account_id' => $kevin->account_id, 'vault_id' => $vault->id])->all();

        $this->travelTo('2026-12-01 10:00:00');
        $jar->photos()->attach($earliest, ['is_main' => false]);
        $this->travelTo('2026-12-01 10:05:00');
        $jar->photos()->attach($latest, ['is_main' => false]);
        $this->travelTo('2026-12-01 10:10:00');
        $jar->photos()->attach($main, ['is_main' => true]);

        new DetachPossessionPhoto(user: $kevin, possession: $jar, file: $main)->execute();

        $this->assertDatabaseHas('possession_file', ['possession_id' => $jar->id, 'file_id' => $earliest->id, 'is_main' => true]);
        $this->assertDatabaseHas('possession_file', ['possession_id' => $jar->id, 'file_id' => $latest->id, 'is_main' => false]);
    }

    #[Test]
    public function removing_the_only_photo_leaves_none(): void
    {
        Queue::fake();

        $kevin = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $kevin->account_id]);
        $jar = Possession::factory()->create(['vault_id' => $vault->id]);
        $front = File::factory()->image()->used(1)->create(['account_id' => $kevin->account_id, 'vault_id' => $vault->id]);
        $jar->photos()->attach($front, ['is_main' => true]);

        new DetachPossessionPhoto(user: $kevin, possession: $jar, file: $front)->execute();

        $this->assertSame(0, $jar->photos()->count());
    }

    #[Test]
    public function it_refuses_a_photo_of_another_possession(): void
    {
        $kevin = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $kevin->account_id]);
        $jar = Possession::factory()->create(['vault_id' => $vault->id]);
        $chili = Possession::factory()->create(['vault_id' => $vault->id]);
        $photo = File::factory()->image()->used(1)->create(['account_id' => $kevin->account_id, 'vault_id' => $vault->id]);
        $chili->photos()->attach($photo, ['is_main' => true]);

        $this->expectException(ModelNotFoundException::class);

        new DetachPossessionPhoto(user: $kevin, possession: $jar, file: $photo)->execute();
    }

    #[Test]
    public function it_refuses_a_possession_of_another_account(): void
    {
        $kevin = User::factory()->create();
        $jar = Possession::factory()->create();
        $photo = File::factory()->image()->used(1)->create(['account_id' => $jar->account_id, 'vault_id' => $jar->vault_id]);
        $jar->photos()->attach($photo, ['is_main' => true]);

        $this->expectException(ModelNotFoundException::class);

        new DetachPossessionPhoto(user: $kevin, possession: $jar, file: $photo)->execute();
    }
}
