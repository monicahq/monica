<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels\Vaults;

use App\Enums\FieldTypeEnum;
use App\Enums\VersionStatusEnum;
use App\Models\Contact;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\FieldValueRow;
use App\Models\Section;
use App\Models\SectionVersion;
use App\Models\StructureVersion;
use App\Models\StructureVersionPage;
use App\Models\StructureVersionSection;
use App\Models\Template;
use App\Models\User;
use App\Models\Vault;
use App\ViewModels\Vaults\ContactFieldRowsViewModel;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

final class ContactFieldRowsViewModelTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_shows_ten_notes_at_a_time_newest_first(): void
    {
        $user = User::factory()->create();
        $notes = $this->repeater($user, 'Notes', [FieldTypeEnum::Textarea]);
        $contact = $this->contact($user, $notes);

        foreach (range(1, 25) as $number) {
            $this->writeRow($contact, $notes, "Note {$number}", CarbonImmutable::parse('2026-01-01')->addDays($number));
        }

        $first = new ContactFieldRowsViewModel(user: $user, vault: $contact->vault, contact: $contact, field: $notes);

        $this->assertTrue($first->readsAsNotes());
        $this->assertCount(10, $first->noteEntries());
        $this->assertSame('<p>Note 25</p>', $first->noteEntries()[0]['shownHtml']);
        $this->assertSame('<p>Note 16</p>', $first->noteEntries()[9]['shownHtml']);
        $this->assertSame(25, $first->rows()->total());
        $this->assertStringContainsString(route('contacts.fieldRows.index', ['vault' => $contact->vault, 'contact' => $contact, 'field' => $notes]), (string) $first->nextPageUrl());
        $this->assertStringContainsString('page=2', (string) $first->nextPageUrl());
        $this->assertFalse($first->showsEnd());

        $last = new ContactFieldRowsViewModel(user: $user, vault: $contact->vault, contact: $contact, field: $notes, page: 3);

        $this->assertCount(5, $last->noteEntries());
        $this->assertSame('<p>Note 5</p>', $last->noteEntries()[0]['shownHtml']);
        $this->assertNull($last->nextPageUrl());
        $this->assertTrue($last->showsEnd());
        $this->assertSame(5, $last->count());
    }

    #[Test]
    public function it_shows_ten_rows_of_any_other_repeater_in_the_order_somebody_set(): void
    {
        $user = User::factory()->create();
        $phones = $this->repeater($user, 'Phones', [FieldTypeEnum::Text, FieldTypeEnum::Text]);
        $contact = $this->contact($user, $phones);

        foreach (range(1, 12) as $number) {
            $this->writeRow($contact, $phones, "555-01{$number}", CarbonImmutable::parse('2026-01-01')->subDays($number));
        }

        $viewModel = new ContactFieldRowsViewModel(user: $user, vault: $contact->vault, contact: $contact, field: $phones);

        $this->assertFalse($viewModel->readsAsNotes());
        $this->assertCount(10, $viewModel->shapedRows());
        $this->assertSame('555-011', $viewModel->shapedRows()[0]['fields'][0]['value']);
        $this->assertSame('555-0110', $viewModel->shapedRows()[9]['fields'][0]['value']);
        $this->assertCount(2, $viewModel->shapedRows()[0]['fields']);
        $this->assertSame("field-{$phones->id}-rows", $viewModel->rowsId());
        $this->assertSame("field-{$phones->id}-more", $viewModel->footerId());
    }

    #[Test]
    public function it_orders_the_rows_it_is_handed_as_it_would_have_read_them(): void
    {
        $user = User::factory()->create();
        $phones = $this->repeater($user, 'Phones', [FieldTypeEnum::Text]);
        $notes = $this->repeater($user, 'Notes', [FieldTypeEnum::Textarea]);
        $contact = $this->contact($user, $phones);

        foreach (range(1, 12) as $number) {
            $this->writeRow($contact, $phones, "555-01{$number}", CarbonImmutable::parse('2026-01-01')->subDays($number));
            $this->writeRow($contact, $notes, "Note {$number}", CarbonImmutable::parse('2026-01-01')->addDays($number));
        }

        $handed = fn (Field $field): ContactFieldRowsViewModel => new ContactFieldRowsViewModel(
            user: $user,
            vault: $contact->vault,
            contact: $contact,
            field: $field,
            total: 12,
            preloadedRows: $contact->fieldValueRows()->where('field_id', $field->id)->with('values')->get()->shuffle(),
        );

        $read = fn (Field $field): ContactFieldRowsViewModel => new ContactFieldRowsViewModel(
            user: $user,
            vault: $contact->vault,
            contact: $contact,
            field: $field,
        );

        $this->assertSame(array_column($read($phones)->shapedRows(), 'id'), array_column($handed($phones)->shapedRows(), 'id'));
        $this->assertSame(array_column($read($notes)->noteEntries(), 'id'), array_column($handed($notes)->noteEntries(), 'id'));
        $this->assertCount(10, $handed($notes)->noteEntries());
        $this->assertSame(12, $handed($phones)->rows()->total());
        $this->assertSame($read($phones)->nextPageUrl(), $handed($phones)->nextPageUrl());
    }

    #[Test]
    public function it_leaves_out_the_rows_of_another_contact(): void
    {
        $user = User::factory()->create();
        $notes = $this->repeater($user, 'Notes', [FieldTypeEnum::Textarea]);
        $michael = $this->contact($user, $notes);
        $dwight = $this->contact($user, $notes);

        $this->writeRow($michael, $notes, 'World’s best boss.', CarbonImmutable::parse('2026-01-01'));
        $this->writeRow($dwight, $notes, 'Assistant to the regional manager.', CarbonImmutable::parse('2026-01-02'));

        $viewModel = new ContactFieldRowsViewModel(user: $user, vault: $michael->vault, contact: $michael, field: $notes);

        $this->assertCount(1, $viewModel->noteEntries());
        $this->assertSame('<p>World’s best boss.</p>', $viewModel->noteEntries()[0]['shownHtml']);
    }

    #[Test]
    public function it_splits_a_note_into_paragraphs_only_at_blank_lines_whatever_its_characters(): void
    {
        $user = User::factory()->create();
        $notes = $this->repeater($user, 'Notes', [FieldTypeEnum::Textarea]);
        $contact = $this->contact($user, $notes);

        $this->writeRow($contact, $notes, "Zakupy ą\nmleko\n\nchleb", CarbonImmutable::parse('2026-01-01'));

        $viewModel = new ContactFieldRowsViewModel(user: $user, vault: $contact->vault, contact: $contact, field: $notes);

        $this->assertSame("<p>Zakupy ą<br />\nmleko</p>\n<p>chleb</p>", $viewModel->noteEntries()[0]['shownHtml']);
    }

    #[Test]
    public function it_draws_the_markdown_of_a_note_and_shows_html_and_unsafe_links_as_text(): void
    {
        $user = User::factory()->create();
        $notes = $this->repeater($user, 'Notes', [FieldTypeEnum::Textarea]);
        $contact = $this->contact($user, $notes);

        $this->writeRow($contact, $notes, "**Email history**\n\n**Who:** Pam\n- Call\n- Write\n\n<script>alert(1)</script>\n\n[Call](javascript:alert(1))\n\n[Site](https://example.com)\n\n[Mail](mailto:pam@example.com)", CarbonImmutable::parse('2026-01-01'));

        $viewModel = new ContactFieldRowsViewModel(user: $user, vault: $contact->vault, contact: $contact, field: $notes);

        $entry = $viewModel->noteEntries()[0];

        $this->assertStringContainsString('<strong>Email history</strong>', $entry['shownHtml']);
        $this->assertStringContainsString('<strong>Who:</strong> Pam', $entry['shownHtml']);
        $this->assertStringNotContainsString('<li>Call</li>', $entry['shownHtml']);
        $this->assertStringContainsString('<li>Call</li>', $entry['hiddenHtml']);
        $this->assertStringContainsString('&lt;script&gt;', $entry['hiddenHtml']);
        $this->assertStringNotContainsString('<script>', $entry['hiddenHtml']);
        $this->assertStringContainsString('<p>Call</p>', $entry['hiddenHtml']);
        $this->assertStringContainsString('href="https://example.com"', $entry['hiddenHtml']);
        $this->assertStringContainsString('href="mailto:pam@example.com"', $entry['hiddenHtml']);
        $this->assertStringNotContainsString('javascript:', $entry['hiddenHtml'].$entry['shownHtml']);
    }

    #[Test]
    public function it_keeps_a_fenced_code_block_with_a_blank_line_in_one_piece(): void
    {
        $user = User::factory()->create();
        $notes = $this->repeater($user, 'Notes', [FieldTypeEnum::Textarea]);
        $contact = $this->contact($user, $notes);

        $this->writeRow($contact, $notes, "Intro\n\n```\nfirst\n\nsecond\n```\n\nAfter the code", CarbonImmutable::parse('2026-01-01'));

        $viewModel = new ContactFieldRowsViewModel(user: $user, vault: $contact->vault, contact: $contact, field: $notes);

        $entry = $viewModel->noteEntries()[0];

        $this->assertStringContainsString('<pre>', $entry['shownHtml']);
        $this->assertStringContainsString("first\n\nsecond", $entry['shownHtml']);
        $this->assertStringNotContainsString('```', $entry['shownHtml'].$entry['hiddenHtml']);
        $this->assertStringNotContainsString('After the code', $entry['shownHtml']);
        $this->assertStringContainsString('<p>After the code</p>', $entry['hiddenHtml']);
    }

    #[Test]
    #[TestWith(['[Pam]: <https://example.com>', '[Pam]: &lt;https://example.com&gt;', ''])]
    #[TestWith(["<div>First</div>\n\nSecond\n\nThird", "&lt;div&gt;First&lt;/div&gt;\n<p>Second</p>", '<p>Third</p>'])]
    #[TestWith(["    first\n    second", "<pre><code>first\nsecond\n</code></pre>", ''])]
    public function it_preserves_note_content_when_rendering_the_preview(string $text, string $shown, string $hidden): void
    {
        $user = User::factory()->create();
        $notes = $this->repeater($user, 'Notes', [FieldTypeEnum::Textarea]);
        $contact = $this->contact($user, $notes);
        $this->writeRow($contact, $notes, $text, CarbonImmutable::parse('2026-01-01'));

        $viewModel = new ContactFieldRowsViewModel(user: $user, vault: $contact->vault, contact: $contact, field: $notes);
        $entry = $viewModel->noteEntries()[0];

        $this->assertSame($shown, $entry['shownHtml']);
        $this->assertSame($hidden, $entry['hiddenHtml']);
    }

    /** @param  array<int, FieldTypeEnum>  $childTypes */
    private function repeater(User $user, string $label, array $childTypes): Field
    {
        $template = Template::factory()->create(['account_id' => $user->account_id]);
        $version = StructureVersion::factory()->create(['structure_id' => $template->structure->id]);
        $version->pages()->delete();

        $page = StructureVersionPage::factory()->create([
            'structure_version_id' => $version->id,
            'account_id' => $version->account_id,
            'key' => 'general',
            'label' => 'General',
        ]);

        $section = Section::factory()->create(['account_id' => $user->account_id, 'name' => $label]);
        $sectionVersion = SectionVersion::factory()->create(['section_id' => $section->id]);

        $repeater = Field::factory()->create([
            'section_version_id' => $sectionVersion->id,
            'label' => $label,
            'type' => FieldTypeEnum::Repeater,
            'is_repeatable' => true,
        ]);

        foreach ($childTypes as $index => $type) {
            Field::factory()->create([
                'section_version_id' => $sectionVersion->id,
                'parent_field_id' => $repeater->id,
                'type' => $type,
                'label' => "{$label} {$index}",
                'position' => $index + 1,
            ]);
        }

        StructureVersionSection::factory()->create([
            'structure_version_id' => $version->id,
            'structure_version_page_id' => $page->id,
            'section_version_id' => $sectionVersion->id,
        ]);

        $version->update(['status' => VersionStatusEnum::Published]);

        return $repeater->refresh();
    }

    private function contact(User $user, Field $repeater): Contact
    {
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        return Contact::factory()->create([
            'vault_id' => $vault->id,
            'account_id' => $user->account_id,
            'structure_version_id' => StructureVersionSection::query()->where('section_version_id', $repeater->section_version_id)->sole()->structure_version_id,
        ]);
    }

    private function writeRow(Contact $contact, Field $repeater, string $text, CarbonImmutable $at): FieldValueRow
    {
        $row = FieldValueRow::factory()->create([
            'valuable_id' => $contact->id,
            'field_id' => $repeater->id,
            'position' => FieldValueRow::query()->where('field_id', $repeater->id)->where('valuable_id', $contact->id)->count() + 1,
        ]);

        $row->forceFill(['created_at' => $at])->save();

        $child = $repeater->children->first();

        FieldValue::factory()->create([
            'valuable_id' => $contact->id,
            'field_id' => $child->id,
            'field_value_row_id' => $row->id,
            'value_string' => $child->type === FieldTypeEnum::Textarea ? null : $text,
            'value_text' => $child->type === FieldTypeEnum::Textarea ? $text : null,
        ]);

        return $row;
    }
}
