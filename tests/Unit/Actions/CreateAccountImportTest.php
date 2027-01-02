<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\CreateAccountImport;
use App\Enums\AccountImportStatusEnum;
use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Jobs\ReadAccountImport;
use App\Models\AccountImport;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use RuntimeException;
use Tests\TestCase;

final class CreateAccountImportTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_keeps_the_file_under_the_account_and_has_it_read(): void
    {
        Storage::fake('local');
        Queue::fake();

        $michael = User::factory()->create();
        $contents = (string) file_get_contents(base_path('tests/Fixtures/Imports/monica-4-small.json'));

        $import = new CreateAccountImport(
            user: $michael,
            file: UploadedFile::fake()->createWithContent('monica.json', $contents),
        )->execute();

        $this->assertInstanceOf(AccountImport::class, $import);
        $this->assertSame('accounts/'.$michael->account_id.'/transfers/'.$import->uuid.'/upload.json', $import->path);
        Storage::disk('local')->assertExists($import->path);

        $this->assertDatabaseHas('account_imports', [
            'id' => $import->id,
            'account_id' => $michael->account_id,
            'user_id' => $michael->id,
            'status' => AccountImportStatusEnum::Reading->value,
            'source_checksum' => hash('sha256', $contents),
        ]);

        Queue::assertPushed(ReadAccountImport::class, fn (ReadAccountImport $job): bool => $job->import->is($import));
        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::AccountImportStarted
                && $job->account->id === $michael->account_id
                && $job->user->id === $michael->id,
        );
    }

    #[Test]
    public function it_removes_the_upload_when_the_work_around_it_is_rolled_back(): void
    {
        Storage::fake('local');
        Queue::fake();

        $michael = User::factory()->create();

        try {
            DB::transaction(function () use ($michael): never {
                new CreateAccountImport(
                    user: $michael,
                    file: UploadedFile::fake()->createWithContent('monica.json', '{"version": "1.0-preview.1"}'),
                )->execute();

                throw new RuntimeException('Dunder Mifflin was sold.');
            });
        } catch (RuntimeException) {
            $this->assertSame([], Storage::disk('local')->allFiles());
        }
    }

    #[Test]
    public function it_refuses_a_second_import_while_the_first_runs(): void
    {
        Storage::fake('local');
        Queue::fake();

        $michael = User::factory()->create();
        AccountImport::factory()->create(['user_id' => $michael->id, 'status' => AccountImportStatusEnum::Writing]);

        $this->expectException(AuthorizationException::class);

        new CreateAccountImport(
            user: $michael,
            file: UploadedFile::fake()->createWithContent('monica.json', '{}'),
        )->execute();
    }

    #[Test]
    public function it_binds_the_import_to_the_vault_it_was_sent_from(): void
    {
        Storage::fake('local');
        Queue::fake();

        $pam = User::factory()->create();
        $scranton = Vault::factory()->create(['account_id' => $pam->account_id]);

        $import = new CreateAccountImport(
            user: $pam,
            file: UploadedFile::fake()->createWithContent('contacts.vcf', (string) file_get_contents(base_path('tests/Fixtures/Imports/vcard-one.vcf'))),
            vault: $scranton,
        )->execute();

        $this->assertDatabaseHas('account_imports', [
            'id' => $import->id,
            'vault_id' => $scranton->id,
            'status' => AccountImportStatusEnum::Reading->value,
        ]);
    }

    #[Test]
    public function it_refuses_a_vault_of_another_account(): void
    {
        Storage::fake('local');
        Queue::fake();

        $pam = User::factory()->create();
        $stamford = Vault::factory()->create();

        try {
            new CreateAccountImport(
                user: $pam,
                file: UploadedFile::fake()->createWithContent('contacts.vcf', 'BEGIN:VCARD'),
                vault: $stamford,
            )->execute();
            $this->fail('The vault of another account was accepted.');
        } catch (ModelNotFoundException) {
            $this->assertSame(0, AccountImport::query()->count());
            Queue::assertNothingPushed();
        }
    }
}
