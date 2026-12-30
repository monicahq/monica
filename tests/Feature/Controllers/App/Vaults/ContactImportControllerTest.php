<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Vaults;

use App\Enums\AccountImportStatusEnum;
use App\Jobs\ReadAccountImport;
use App\Models\AccountImport;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ContactImportControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $pam;

    private Vault $scranton;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        Queue::fake();

        $this->pam = User::factory()->create();
        $this->scranton = Vault::factory()->create(['account_id' => $this->pam->account_id, 'name' => 'Scranton']);
    }

    #[Test]
    public function it_shows_the_upload_form_naming_the_vault(): void
    {
        $this->actingAs($this->pam)
            ->get(route('contacts.imports.new', $this->scranton))
            ->assertOk()
            ->assertSee('Import a vCard file')
            ->assertSee('The contacts of the file go into Scranton')
            ->assertSee(route('contacts.imports.create', $this->scranton))
            ->assertSee('Confirm it is you');
    }

    #[Test]
    public function it_is_offered_from_the_people_page(): void
    {
        $this->actingAs($this->pam)
            ->get(route('contacts.index', ['vault' => $this->scranton, 'filter' => 'all']))
            ->assertOk()
            ->assertSee(route('contacts.imports.new', $this->scranton));
    }

    #[Test]
    public function it_takes_a_file_for_the_vault_and_sends_to_its_review(): void
    {
        $response = $this->actingAs($this->pam)->withConfirmedPassword()
            ->post(route('contacts.imports.create', $this->scranton), [
                'file' => UploadedFile::fake()->createWithContent('contacts.vcf', (string) file_get_contents(base_path('tests/Fixtures/Imports/vcard-one.vcf'))),
            ]);

        $import = AccountImport::query()->where('user_id', $this->pam->id)->sole();

        $response->assertRedirect(route('settings.accountImports.show', $import))->assertSessionHas('status');
        $this->assertSame($this->scranton->id, $import->vault_id);
        Queue::assertPushed(ReadAccountImport::class);
    }

    #[Test]
    public function it_refuses_an_upload_without_a_file(): void
    {
        $this->actingAs($this->pam)->withConfirmedPassword()
            ->post(route('contacts.imports.create', $this->scranton), [])
            ->assertSessionHasErrors('file');

        $this->assertSame(0, AccountImport::query()->count());
    }

    #[Test]
    public function it_puts_a_refusal_of_the_action_on_the_form(): void
    {
        AccountImport::factory()->create(['user_id' => $this->pam->id, 'status' => AccountImportStatusEnum::Read]);

        $this->actingAs($this->pam)->withConfirmedPassword()
            ->post(route('contacts.imports.create', $this->scranton), [
                'file' => UploadedFile::fake()->createWithContent('contacts.vcf', 'BEGIN:VCARD'),
            ])
            ->assertRedirect(route('contacts.imports.new', $this->scranton))
            ->assertSessionHasErrors('file');
    }

    #[Test]
    public function it_does_not_find_a_vault_of_another_account(): void
    {
        $stamford = Vault::factory()->create();

        $this->actingAs($this->pam)
            ->get(route('contacts.imports.new', $stamford))
            ->assertNotFound();

        $this->actingAs($this->pam)->withConfirmedPassword()
            ->post(route('contacts.imports.create', $stamford), [
                'file' => UploadedFile::fake()->createWithContent('contacts.vcf', 'BEGIN:VCARD'),
            ])
            ->assertNotFound();

        $this->assertSame(0, AccountImport::query()->count());
    }
}
