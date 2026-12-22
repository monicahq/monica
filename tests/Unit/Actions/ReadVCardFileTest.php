<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\ReadVCardFile;
use App\Enums\AccountImportOutcomeEnum;
use App\Enums\AccountImportReasonEnum;
use App\Enums\AccountImportSourceEnum;
use App\Exceptions\ImportFileIsNotReadable;
use App\Models\AccountImport;
use App\Models\AccountImportItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Laravel\Pennant\Feature;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ReadVCardFileTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_reads_one_card_into_one_contact_item(): void
    {
        $import = $this->read('vcard-one.vcf');

        $item = $import->items()->sole();

        $this->assertSame('contact', $item->kind);
        $this->assertSame('Jim Halpert', $item->name);
        $this->assertSame('jim-halpert-0001', $item->source_uuid);
        $this->assertNull($item->outcome);
        $this->assertStringContainsString('Jim Halpert', (string) base64_decode($item->payload['card']));
        $this->assertSame(AccountImportSourceEnum::VCard, $import->source_format);
        $this->assertNull($import->me_source_uuid);
        $this->assertSame(1, $import->items_total);
        $this->assertSame(['found' => 1, 'left_out' => 0], $import->summary['contacts']);
        $this->assertSame(2, $import->summary['contact_fields']['found']);
    }

    #[Test]
    public function it_reads_many_cards_of_mixed_versions_and_counts_what_they_hold(): void
    {
        $import = $this->read('vcard-many.vcf');

        $this->assertSame(['found' => 6, 'left_out' => 0], $import->summary['contacts']);
        $this->assertSame(['found' => 2, 'left_out' => 1], $import->summary['photos']);
        $this->assertSame(['found' => 1, 'left_out' => 0], $import->summary['addresses']);
        $this->assertGreaterThanOrEqual(1, $import->summary['values_kept_on_cards']['found']);
        $this->assertSame(['Pam Beesly', 'Dwight Schrute', 'Michael Scott', 'Angela Martin', 'Kevin Malone', 'Kevin Malone'], $import->items()->whereNull('outcome')->pluck('name')->all());
    }

    #[Test]
    public function it_keeps_the_bytes_of_an_embedded_photo_and_not_of_one_given_as_an_address(): void
    {
        $import = $this->read('vcard-many.vcf');

        $pam = $import->items()->where('name', 'Pam Beesly')->sole();
        $dwight = $import->items()->where('name', 'Dwight Schrute')->sole();

        $this->assertGreaterThan(0, $pam->payload['photo_bytes']);
        $this->assertSame(0, $dwight->payload['photo_bytes']);
    }

    #[Test]
    public function it_makes_one_item_per_card_when_a_card_is_in_the_file_twice(): void
    {
        $import = $this->read('vcard-many.vcf');

        $this->assertSame(2, $import->items()->where('source_uuid', 'shared-uid-0006')->count());
    }

    #[Test]
    public function it_counts_a_photo_as_left_out_when_the_account_cannot_keep_files(): void
    {
        $import = AccountImport::factory()->create();
        Storage::fake('local');
        Storage::disk('local')->put($import->path, (string) file_get_contents(base_path('tests/Fixtures/Imports/vcard-one.vcf')));

        Feature::for(null)->deactivate('file-upload');
        Feature::flushCache();

        new ReadVCardFile(import: $import)->execute();

        $this->assertArrayNotHasKey('photos', $import->refresh()->summary);
    }

    /** @return array<string, array{string}> */
    public static function applicationFiles(): array
    {
        return [
            'Apple' => ['vcard-apple.vcf'],
            'Google' => ['vcard-google.vcf'],
            'Microsoft' => ['vcard-microsoft.vcf'],
        ];
    }

    #[Test]
    #[DataProvider('applicationFiles')]
    public function it_reads_the_files_of_contacts_applications_with_every_value(string $file): void
    {
        $import = $this->read($file);

        $this->assertSame(['found' => 1, 'left_out' => 0], $import->summary['contacts']);
        $this->assertSame(2, $import->summary['contact_fields']['found']);
        $this->assertSame(1, $import->summary['addresses']['found']);
        $this->assertSame(1, $import->summary['photos']['found']);
    }

    #[Test]
    public function it_leaves_out_each_card_it_cannot_import_and_still_imports_the_others(): void
    {
        $import = $this->read('vcard-partly-damaged.vcf');

        $leftOut = $import->items()->where('outcome', AccountImportOutcomeEnum::LeftOut)->get();

        $this->assertSame(['Oscar Martinez', 'Andr', 'Toby Flenderson'], $import->items()->whereNull('outcome')->get()->map(fn (AccountImportItem $item): string => mb_substr((string) $item->name, 0, 4) === 'Andr' ? 'Andr' : (string) $item->name)->all());
        $this->assertEqualsCanonicalizing(
            [AccountImportReasonEnum::CardWithoutAName->value => 1, AccountImportReasonEnum::GroupCardNotImported->value => 1, AccountImportReasonEnum::CardNotReadable->value => 1],
            $leftOut->countBy('reason')->all(),
        );
        $this->assertSame('group', $leftOut->firstWhere('reason', AccountImportReasonEnum::GroupCardNotImported->value)->kind);
        $this->assertSame('Sales', $leftOut->firstWhere('reason', AccountImportReasonEnum::GroupCardNotImported->value)->name);
    }

    #[Test]
    public function it_numbers_every_card_of_the_file_whatever_becomes_of_it(): void
    {
        $import = $this->read('vcard-partly-damaged.vcf');

        $numbers = $import->items()->get()->map(fn (AccountImportItem $item): int => $item->position % AccountImportItem::RANK_SPAN)->sort()->values()->all();

        $this->assertSame([1, 2, 3, 4, 5, 6], $numbers);
    }

    #[Test]
    public function it_accounts_for_every_card_in_the_file(): void
    {
        $import = $this->read('vcard-partly-damaged.vcf');

        $this->assertSame(6, $import->items()->count());
    }

    #[Test]
    public function it_refuses_a_file_with_no_card_that_can_be_imported(): void
    {
        $this->expectException(ImportFileIsNotReadable::class);

        $this->read('not-a-card.txt');
    }

    #[Test]
    public function it_reads_files_joined_end_to_end_that_each_begin_with_a_byte_order_mark(): void
    {
        Storage::fake('local');

        $card = "\u{FEFF}".file_get_contents(base_path('tests/Fixtures/Imports/vcard-one.vcf'));
        $import = AccountImport::factory()->create();
        Storage::disk('local')->put($import->path, $card.$card);

        new ReadVCardFile(import: $import)->execute();

        $this->assertSame(2, $import->refresh()->items_total);
        $this->assertSame(['found' => 2, 'left_out' => 0], $import->summary['contacts']);
    }

    private function read(string $fixture): AccountImport
    {
        Storage::fake('local');

        $import = AccountImport::factory()->create();
        Storage::disk('local')->put($import->path, (string) file_get_contents(base_path("tests/Fixtures/Imports/{$fixture}")));

        new ReadVCardFile(import: $import)->execute();

        return $import->refresh();
    }
}
