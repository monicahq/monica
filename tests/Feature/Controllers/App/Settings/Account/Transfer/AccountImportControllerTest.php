<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Settings\Account\Transfer;

use App\Actions\ReadMonicaFourFile;
use App\Actions\ReadVCardFile;
use App\Enums\AccountImportSourceEnum;
use App\Enums\AccountImportStatusEnum;
use App\Jobs\CreateDefaultTemplate;
use App\Jobs\ReadAccountImport;
use App\Jobs\WriteAccountImportBatch;
use App\Models\AccountImport;
use App\Models\Contact;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class AccountImportControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $michael;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        Queue::fake();
        config(['monica.self_hosted' => true]);

        $this->michael = User::factory()->create();
        new CreateDefaultTemplate(user: $this->michael)->handle();
    }

    #[Test]
    public function it_shows_the_import_screen_and_the_kinds_of_file_it_accepts(): void
    {
        $this->actingAs($this->michael)->withConfirmedPassword()
            ->get(route('settings.accountImports.index'))
            ->assertOk()
            ->assertSee('Files Monica can import')
            ->assertSee('vCard file')
            ->assertSee('Read this file')
            ->assertDontSee('Prepare the export');
    }

    #[Test]
    public function it_shows_the_screen_without_the_password_and_asks_for_it_in_a_card(): void
    {
        $this->actingAs($this->michael)
            ->get(route('settings.accountImports.index'))
            ->assertOk()
            ->assertSee('Confirm it is you');
    }

    #[Test]
    public function it_takes_a_file_and_has_it_read(): void
    {
        $response = $this->actingAs($this->michael)->withConfirmedPassword()->post(route('settings.accountImports.create'), [
            'file' => UploadedFile::fake()->createWithContent('monica.json', '{"version": "1.0-preview.1"}'),
        ]);

        $import = AccountImport::query()->where('user_id', $this->michael->id)->firstOrFail();

        $response->assertRedirect(route('settings.accountImports.show', $import));
        Queue::assertPushed(ReadAccountImport::class);
    }

    #[Test]
    public function it_refuses_an_upload_without_a_file(): void
    {
        $this->actingAs($this->michael)->withConfirmedPassword()
            ->post(route('settings.accountImports.create'))
            ->assertSessionHasErrors('file');
    }

    #[Test]
    public function it_shows_what_a_file_holds_and_asks_where_it_goes(): void
    {
        $import = $this->readImport();

        $this->actingAs($this->michael)->withConfirmedPassword()
            ->get(route('settings.accountImports.show', $import))
            ->assertOk()
            ->assertSee('What the file holds')
            ->assertSee('Dwight Schrute')
            ->assertSee('x-data="importContactPicker(', false)
            ->assertSee('name="vault"', false)
            ->assertSee('name="me"', false);
    }

    #[Test]
    public function it_preselects_none_when_the_file_does_not_identify_the_user(): void
    {
        $import = $this->readImport();
        $import->update(['me_source_uuid' => null]);

        $this->actingAs($this->michael)->withConfirmedPassword()
            ->get(route('settings.accountImports.show', $import))
            ->assertOk()
            ->assertSee("value: '',", false)
            ->assertSee('<option value="" selected>None of them is me</option>', false);
    }

    #[Test]
    public function it_shows_a_validation_error_when_the_contact_choice_is_an_array(): void
    {
        $import = $this->readImport();

        $this->actingAs($this->michael)->withConfirmedPassword()
            ->from(route('settings.accountImports.show', $import))
            ->followingRedirects()
            ->put(route('settings.accountImports.update', $import), [
                'vault_name' => 'Dunder Mifflin',
                'me' => ['10000000-0000-4000-8000-000000000001'],
            ])
            ->assertOk()
            ->assertSee('The me field must be a string.');
    }

    #[Test]
    public function it_starts_writing_into_a_new_vault(): void
    {
        $import = $this->readImport();

        $this->actingAs($this->michael)->withConfirmedPassword()
            ->put(route('settings.accountImports.update', $import), [
                'vault_name' => 'Dunder Mifflin',
                'me' => '10000000-0000-4000-8000-000000000001',
            ])
            ->assertRedirect(route('settings.accountImports.show', $import))
            ->assertSessionHas('status');

        $this->assertSame(AccountImportStatusEnum::Writing, $import->refresh()->status);
        $this->assertSame('10000000-0000-4000-8000-000000000001', $import->me_source_uuid);
        $this->assertDatabaseHas('account_import_items', [
            'account_import_id' => $import->id,
            'kind' => 'me',
            'source_uuid' => '10000000-0000-4000-8000-000000000001',
        ]);
        Queue::assertPushed(WriteAccountImportBatch::class);
    }

    #[Test]
    public function it_puts_a_refusal_from_the_limits_on_the_form(): void
    {
        config(['monica.self_hosted' => false, 'monica.free_contact_limit' => 2, 'monica.free_vault_limit' => 5]);
        $import = $this->readImport();

        $this->actingAs($this->michael)->withConfirmedPassword()
            ->put(route('settings.accountImports.update', $import), ['vault_name' => 'Dunder Mifflin'])
            ->assertSessionHasErrors('vault');

        $this->assertSame(AccountImportStatusEnum::Read, $import->refresh()->status);
    }

    #[Test]
    public function it_cancels_an_import_and_goes_back_to_the_list(): void
    {
        $import = $this->readImport();

        $this->actingAs($this->michael)->withConfirmedPassword()
            ->delete(route('settings.accountImports.destroy', $import))
            ->assertRedirect(route('settings.accountImports.index'));

        $this->assertModelMissing($import);
    }

    #[Test]
    public function it_tells_the_reader_when_the_import_has_already_ended(): void
    {
        $import = $this->readImport();
        $import->update(['status' => AccountImportStatusEnum::Completed]);

        $this->actingAs($this->michael)->withConfirmedPassword()
            ->delete(route('settings.accountImports.destroy', $import))
            ->assertRedirect(route('settings.accountImports.show', $import))
            ->assertSessionHas('error', 'This import has already ended.');

        $this->assertModelExists($import);
    }

    #[Test]
    public function it_asks_what_to_do_with_the_cards_a_vault_already_holds_and_no_contact_as_me(): void
    {
        $import = $this->readCards();
        $vault = Vault::factory()->create(['account_id' => $this->michael->account_id, 'name' => 'Scranton']);
        Contact::factory()->create(['account_id' => $vault->account_id, 'vault_id' => $vault->id, 'vcard_uid' => 'jim-halpert-0001']);

        $this->actingAs($this->michael)->withConfirmedPassword()
            ->get(route('settings.accountImports.show', $import))
            ->assertOk()
            ->assertSee('1 person of this file is already in Scranton')
            ->assertSee('name="add_contacts_already_held"', false)
            ->assertDontSee('name="me"', false);
    }

    #[Test]
    public function it_asks_nothing_when_no_vault_holds_a_card_of_the_file(): void
    {
        $import = $this->readCards();

        $this->actingAs($this->michael)->withConfirmedPassword()
            ->get(route('settings.accountImports.show', $import))
            ->assertOk()
            ->assertDontSee('name="add_contacts_already_held"', false);
    }

    #[Test]
    public function it_passes_the_choice_of_the_cards_already_held_to_the_start(): void
    {
        $import = $this->readCards();
        $vault = Vault::factory()->create(['account_id' => $this->michael->account_id]);
        Contact::factory()->create(['account_id' => $vault->account_id, 'vault_id' => $vault->id, 'vcard_uid' => 'jim-halpert-0001']);

        $this->actingAs($this->michael)->withConfirmedPassword()
            ->put(route('settings.accountImports.update', $import), ['vault' => $vault->id, 'add_contacts_already_held' => '1'])
            ->assertRedirect(route('settings.accountImports.show', $import));

        $this->assertNull($import->items()->where('kind', 'contact')->sole()->outcome);
    }

    #[Test]
    public function it_refuses_a_choice_that_is_not_a_boolean(): void
    {
        $import = $this->readCards();

        $this->actingAs($this->michael)->withConfirmedPassword()
            ->put(route('settings.accountImports.update', $import), ['vault_name' => 'Scranton', 'add_contacts_already_held' => 'maybe'])
            ->assertSessionHasErrors('add_contacts_already_held');
    }

    #[Test]
    public function it_shows_the_vault_of_an_import_started_from_a_vault_and_offers_no_other(): void
    {
        $scranton = Vault::factory()->create(['account_id' => $this->michael->account_id, 'name' => 'Scranton']);
        Contact::factory()->create(['account_id' => $scranton->account_id, 'vault_id' => $scranton->id, 'vcard_uid' => 'jim-halpert-0001']);
        $import = $this->readCards($scranton);

        $this->actingAs($this->michael)->withConfirmedPassword()
            ->get(route('settings.accountImports.show', $import))
            ->assertOk()
            ->assertSee('Scranton')
            ->assertSee('1 person of this file is already in Scranton')
            ->assertSee('name="add_contacts_already_held"', false)
            ->assertDontSee('name="vault"', false)
            ->assertDontSee('name="vault_name"', false);
    }

    #[Test]
    public function it_starts_an_import_started_from_a_vault_without_asking_for_one(): void
    {
        $scranton = Vault::factory()->create(['account_id' => $this->michael->account_id]);
        $import = $this->readCards($scranton);

        $this->actingAs($this->michael)->withConfirmedPassword()
            ->put(route('settings.accountImports.update', $import), [])
            ->assertRedirect(route('settings.accountImports.show', $import))
            ->assertSessionHas('status');

        $this->assertSame(AccountImportStatusEnum::Writing, $import->refresh()->status);
        $this->assertSame($scranton->id, $import->vault_id);
    }

    private function readCards(?Vault $vault = null): AccountImport
    {
        $import = AccountImport::factory()->create(['user_id' => $this->michael->id, 'vault_id' => $vault?->id]);
        Storage::disk('local')->put($import->path, (string) file_get_contents(base_path('tests/Fixtures/Imports/vcard-one.vcf')));

        new ReadVCardFile(import: $import)->execute();
        $import->refresh()->update(['status' => AccountImportStatusEnum::Read]);

        return $import;
    }

    private function readImport(): AccountImport
    {
        $import = AccountImport::factory()->create(['user_id' => $this->michael->id]);
        Storage::disk('local')->put($import->path, (string) file_get_contents(base_path('tests/Fixtures/Imports/monica-4-small.json')));

        new ReadMonicaFourFile(import: $import)->execute();
        $import->refresh()->update(['status' => AccountImportStatusEnum::Read, 'source_format' => AccountImportSourceEnum::MonicaFour]);

        return $import;
    }
}
