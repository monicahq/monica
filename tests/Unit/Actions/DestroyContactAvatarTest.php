<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\DestroyContactAvatar;
use App\Actions\UpdateContactAvatar;
use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\Contact;
use App\Models\File;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use RuntimeException;
use Tests\TestCase;

final class DestroyContactAvatarTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_takes_the_picture_off_the_contact_and_logs_the_action(): void
    {
        Queue::fake();
        Storage::fake('local');

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $contact = Contact::factory()->create([
            'vault_id' => $vault->id,
            'first_name' => 'Dwight',
            'last_name' => 'Schrute',
        ]);

        $contact = new UpdateContactAvatar(
            user: $user,
            vault: $vault,
            contact: $contact,
            upload: UploadedFile::fake()->image('dwight.jpg', 400, 400),
        )->execute();

        $file = $contact->avatar;

        $contact = new DestroyContactAvatar(
            user: $user,
            vault: $vault,
            contact: $contact->refresh(),
        )->execute();

        $this->assertFalse($contact->hasAvatar());

        $this->assertDatabaseHas('contacts', [
            'id' => $contact->id,
            'avatar_file_id' => null,
        ]);

        $this->assertInstanceOf(File::class, $file);

        $file->refresh();

        $this->assertEquals(0, $file->reference_count);
        $this->assertInstanceOf(CarbonImmutable::class, $file->orphaned_at);

        Storage::disk('local')->assertExists($file->path);

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::ContactAvatarDeletion
                && $job->parameters === ['name' => 'Dwight Schrute'],
        );
    }

    #[Test]
    public function it_does_nothing_to_a_contact_drawn_as_their_initials(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $contact = Contact::factory()->create(['vault_id' => $vault->id]);

        $contact = new DestroyContactAvatar(
            user: $user,
            vault: $vault,
            contact: $contact,
        )->execute();

        $this->assertFalse($contact->hasAvatar());

        Queue::assertNotPushed(LogUserAction::class);
    }

    #[Test]
    public function it_refuses_a_contact_kept_in_another_vault(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $other = Vault::factory()->create(['account_id' => $user->account_id]);
        $contact = Contact::factory()->create(['vault_id' => $other->id]);

        $this->expectException(ModelNotFoundException::class);

        new DestroyContactAvatar(
            user: $user,
            vault: $vault,
            contact: $contact,
        )->execute();
    }

    #[Test]
    public function it_keeps_the_picture_when_its_file_cannot_be_let_go_of(): void
    {
        Queue::fake();
        Storage::fake('local');

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $contact = new UpdateContactAvatar(
            user: $user,
            vault: $vault,
            contact: Contact::factory()->create(['vault_id' => $vault->id]),
            upload: UploadedFile::fake()->image('dwight.jpg', 400, 400),
        )->execute();
        $file = $contact->avatar;
        Queue::fake();
        File::updating(fn () => throw new RuntimeException('The file could not be written.'));

        try {
            new DestroyContactAvatar(user: $user, vault: $vault, contact: $contact->refresh())->execute();
            $this->fail('The file was expected to refuse the change.');
        } catch (RuntimeException) {
        }

        $this->assertSame($file->id, $contact->fresh()->avatar_file_id);
        $this->assertSame(1, $file->fresh()->reference_count);
        Queue::assertNotPushed(LogUserAction::class);
    }
}
