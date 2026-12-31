<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Jobs;

use App\Enums\AccountImportSourceEnum;
use App\Enums\AccountImportStatusEnum;
use App\Enums\MeasurementEnum;
use App\Helpers\Measurement;
use App\Jobs\ReadAccountImport;
use App\Models\AccountImport;
use App\Models\AccountImportItem;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Mockery;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ReadAccountImportTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_reads_a_monica_four_export_and_waits_for_the_person_to_confirm(): void
    {
        $import = $this->importOf((string) file_get_contents(base_path('tests/Fixtures/Imports/monica-4-small.json')));

        ReadAccountImport::dispatchSync($import);

        $import->refresh();

        $this->assertSame(AccountImportStatusEnum::Read, $import->status);
        $this->assertSame(AccountImportSourceEnum::MonicaFour, $import->source_format);
        $this->assertSame(24, $import->items()->count());
        $this->assertNull($import->vault_id);
    }

    #[Test]
    public function it_deletes_the_uploaded_file_once_it_is_read_so_no_credential_stays_on_disk(): void
    {
        $import = $this->importOf((string) file_get_contents(base_path('tests/Fixtures/Imports/monica-4-small.json')));

        ReadAccountImport::dispatchSync($import);

        Storage::disk('local')->assertMissing($import->path);

        foreach (Storage::disk('local')->allFiles() as $file) {
            $this->assertStringNotContainsString('google2fa_secret', (string) Storage::disk('local')->get($file));
        }
    }

    #[Test]
    public function it_deletes_everything_it_had_written_when_it_refuses_a_file(): void
    {
        $import = $this->importOf((string) file_get_contents(base_path('tests/Fixtures/Imports/monica-4-invalid.json')));

        ReadAccountImport::dispatchSync($import);

        Storage::disk('local')->assertMissing($import->directory());
        $this->assertInstanceOf(CarbonImmutable::class, $import->refresh()->ended_at);
    }

    #[Test]
    public function it_recognises_a_vcard_file_by_its_content(): void
    {
        $import = $this->importOf((string) file_get_contents(base_path('tests/Fixtures/Imports/vcard-one.vcf')));

        ReadAccountImport::dispatchSync($import);

        $import->refresh();

        $this->assertSame(AccountImportStatusEnum::Read, $import->status);
        $this->assertSame(AccountImportSourceEnum::VCard, $import->source_format);
    }

    #[Test]
    public function it_recognises_a_vcard_file_that_starts_with_a_byte_order_mark_and_lowercase_markers(): void
    {
        $import = $this->importOf("\xEF\xBB\xBF\r\nbegin:vcard\r\nversion:3.0\r\nfn:Jim Halpert\r\nend:vcard\r\n");

        ReadAccountImport::dispatchSync($import);

        $this->assertSame(AccountImportSourceEnum::VCard, $import->refresh()->source_format);
    }

    #[Test]
    public function it_refuses_a_text_file_that_is_not_a_card(): void
    {
        $import = $this->importOf((string) file_get_contents(base_path('tests/Fixtures/Imports/not-a-card.txt')));

        ReadAccountImport::dispatchSync($import);

        $this->assertSame(AccountImportStatusEnum::Refused, $import->refresh()->status);
    }

    #[Test]
    public function it_deletes_the_uploaded_file_when_reading_fails(): void
    {
        $import = $this->importOf('{"version": "1.0-preview.1"}');

        new ReadAccountImport(import: $import)->failed(null);

        $import->refresh();

        $this->assertSame(AccountImportStatusEnum::Refused, $import->status);
        $this->assertInstanceOf(CarbonImmutable::class, $import->ended_at);
        Storage::disk('local')->assertMissing($import->directory());
    }

    #[Test]
    public function it_reads_an_export_of_this_application_and_waits_for_the_person_to_confirm(): void
    {
        $import = $this->importOf('{"version": "2.0-preview.1", "account": {"structures": [], "life_event_types": [], "relationship_types": [], "vaults": [{"uuid": "20000000-0000-4000-8000-000000000001", "name": "Scranton", "description": null, "colour": "blue", "contacts": [], "entities": [], "relationships": [], "life_events": [], "reminders": [], "files": []}]}}');

        ReadAccountImport::dispatchSync($import);

        $import->refresh();

        $this->assertSame(AccountImportStatusEnum::Read, $import->status);
        $this->assertSame(AccountImportSourceEnum::Monica, $import->source_format);
        $this->assertSame(['vault'], $import->items()->pluck('kind')->all());
    }

    #[Test]
    public function it_refuses_a_file_it_cannot_read_and_says_why(): void
    {
        Log::spy();
        $import = $this->importOf((string) file_get_contents(base_path('tests/Fixtures/Imports/monica-4-invalid.json')));

        ReadAccountImport::dispatchSync($import);

        $import->refresh();

        $this->assertSame(AccountImportStatusEnum::Refused, $import->status);
        $this->assertStringContainsString('not complete', (string) $import->refusal);
        $this->assertSame(0, $import->items()->count());
        $this->assertSame([['measurement' => MeasurementEnum::DataTransferred, 'attributes' => ['kind' => 'account_import', 'outcome' => 'refused']]], Measurement::counted(MeasurementEnum::DataTransferred));
        Log::shouldHaveReceived('warning')->with('An import file could not be read.', Mockery::on(fn (array $context): bool => $context['import'] === $import->id));
    }

    #[Test]
    public function it_refuses_a_file_that_is_no_export_at_all(): void
    {
        $import = $this->importOf('{"name": "Creed Bratton", "occupation": "quality assurance"}');

        ReadAccountImport::dispatchSync($import);

        $import->refresh();

        $this->assertSame(AccountImportStatusEnum::Refused, $import->status);
        $this->assertNull($import->source_format);
    }

    #[Test]
    public function it_reads_nothing_again_once_the_file_has_been_read(): void
    {
        Storage::fake('local');

        $import = AccountImport::factory()->create(['status' => AccountImportStatusEnum::Read]);
        $item = AccountImportItem::factory()->create(['account_id' => $import->account_id, 'account_import_id' => $import->id]);

        new ReadAccountImport(import: $import)->handle();

        $this->assertSame(AccountImportStatusEnum::Read, $import->refresh()->status);
        $this->assertModelExists($item);
    }

    #[Test]
    public function it_puts_a_copy_back_on_the_queue_while_another_copy_holds_the_import(): void
    {
        $import = AccountImport::factory()->create();
        $job = new ReadAccountImport(import: $import)->withFakeQueueInteractions();
        $middleware = $job->middleware()[0];
        Cache::lock($middleware->getLockKey($job), 60)->get();

        $middleware->handle($job, fn () => $this->fail('The copy ran while another copy held the import.'));

        $job->assertReleased(delay: 60);
    }

    #[Test]
    public function it_reads_a_vcard_file_sent_from_a_vault(): void
    {
        $import = $this->importOf((string) file_get_contents(base_path('tests/Fixtures/Imports/vcard-one.vcf')), bound: true);

        ReadAccountImport::dispatchSync($import);

        $this->assertSame(AccountImportStatusEnum::Read, $import->refresh()->status);
    }

    #[Test]
    public function it_refuses_an_export_sent_from_a_vault_and_points_to_the_import_screen(): void
    {
        $import = $this->importOf((string) file_get_contents(base_path('tests/Fixtures/Imports/monica-4-small.json')), bound: true);

        ReadAccountImport::dispatchSync($import);

        $import->refresh();

        $this->assertSame(AccountImportStatusEnum::Refused, $import->status);
        $this->assertSame('Only a vCard file can be imported from a vault. Import this file from the Import screen of the settings.', $import->refusal);
        $this->assertSame(0, $import->items()->count());
    }

    private function importOf(string $contents, bool $bound = false): AccountImport
    {
        Storage::fake('local');

        $import = AccountImport::factory()->create();

        if ($bound) {
            $import->update(['vault_id' => Vault::factory()->create(['account_id' => $import->account_id])->id]);
        }

        Storage::disk('local')->put($import->path, $contents);

        return $import;
    }
}
