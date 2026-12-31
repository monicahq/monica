<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels\Vaults;

use App\Enums\CalendarSystemEnum;
use App\Enums\DateFormatEnum;
use App\Enums\DefaultFieldEnum;
use App\Enums\FieldTypeEnum;
use App\Enums\ReminderInactiveReasonEnum;
use App\Enums\VaultColourEnum;
use App\Enums\VersionStatusEnum;
use App\Models\Contact;
use App\Models\ContactRhythm;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\FieldValueRow;
use App\Models\LifeEvent;
use App\Models\NotificationPreference;
use App\Models\RecordSnapshot;
use App\Models\Relationship;
use App\Models\Reminder;
use App\Models\ReminderOccurrence;
use App\Models\Section;
use App\Models\SectionVersion;
use App\Models\StructureVersion;
use App\Models\StructureVersionPage;
use App\Models\StructureVersionSection;
use App\Models\Template;
use App\Models\User;
use App\Models\Vault;
use App\ViewModels\Vaults\ContactViewModel;
use App\ViewModels\Vaults\FamilyTreeBlock;
use App\ViewModels\Vaults\KeepInTouchRow;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Laravel\Pennant\Feature;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ContactViewModelTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function overview_counts_fields_but_only_loads_highlighted_fields_and_their_values(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, ['Work' => ['Job' => ['Employer', 'Position', 'Heading']]]);
        $employer = $this->fieldCalled($version, 'Employer');
        $employer->update(['is_highlighted' => true]);
        $this->fieldCalled($version, 'Heading')->update(['type' => FieldTypeEnum::Heading]);
        $contact = $this->contact($user, $version);
        $this->write($contact, $employer, 'Dunder Mifflin');
        $this->write($contact, $this->fieldCalled($version, 'Position'), 'Manager');

        $loaded = [];
        Field::retrieved(function (Field $field) use (&$loaded): void {
            $loaded[] = $field->id;
        });
        FieldValue::retrieved(function (FieldValue $value) use (&$loaded): void {
            $loaded[] = $value->field_id;
        });

        $view = new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact);
        $this->assertSame(2, $view->pages()[1]['count']);
        $this->assertSame('Dunder Mifflin', $view->headerFacts()[0]['value']);
        $this->assertSame([$employer->id, $employer->id], $loaded);
    }

    #[Test]
    public function the_tabs_are_the_overview_and_then_the_pages_of_the_version(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, ['Health' => ['Ongoing' => ['Knee', 'Sleep']]]);
        $contact = $this->contact($user, $version);

        $pages = (new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact))->pages();

        $this->assertSame(ContactViewModel::PAGE_OVERVIEW, $pages[0]['key']);
        $this->assertNull($pages[0]['count']);
        $this->assertTrue($pages[0]['isSelected']);

        $this->assertSame('health', $pages[1]['key']);
        $this->assertSame('Health', $pages[1]['label']);
        $this->assertSame(2, $pages[1]['count']);
        $this->assertFalse($pages[1]['isSelected']);
    }

    #[Test]
    public function it_offers_the_vcard_only_while_vcard_export_is_on_for_the_account(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $contact = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);

        $this->assertSame(
            route('contacts.vcard.show', ['vault' => $vault, 'contact' => $contact]),
            new ContactViewModel(user: $user, vault: $vault, contact: $contact)->vCardUrl(),
        );

        $user->account->features()->deactivate('vcard-export');
        Feature::flushCache();

        $this->assertNull(new ContactViewModel(user: $user, vault: $vault, contact: $contact)->vCardUrl());
    }

    #[Test]
    public function the_page_the_key_names_is_the_one_that_is_open(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, ['Health' => ['Ongoing' => ['Knee']]]);
        $contact = $this->contact($user, $version);

        $viewModel = new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact, selectedPageKey: 'health');

        $this->assertFalse($viewModel->onOverview());
        $this->assertSame('Health', $viewModel->selectedPage()?->label);
    }

    #[Test]
    public function a_key_the_version_does_not_have_falls_back_to_the_overview(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, ['Health' => ['Ongoing' => ['Knee']]]);
        $contact = $this->contact($user, $version);

        foreach ([null, 'overview', 'schrute-farms'] as $key) {
            $viewModel = new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact, selectedPageKey: $key);

            $this->assertTrue($viewModel->onOverview());
            $this->assertSame([], $viewModel->sections());
        }
    }

    #[Test]
    public function the_open_page_carries_its_sections_and_the_fields_inside_them(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, ['Health' => ['Ongoing' => ['Knee'], 'Practitioners' => ['Doctor']]]);
        $contact = $this->contact($user, $version);

        $sections = (new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact, selectedPageKey: 'health'))->sections();

        $this->assertCount(2, $sections);
        $this->assertSame('Ongoing', $sections[0]['name']);
        $this->assertSame('Knee', $sections[0]['fields'][0]['label']);
        $this->assertSame('Practitioners', $sections[1]['name']);
    }

    #[Test]
    public function a_block_falls_back_when_the_section_holds_a_glyph_it_may_not_use(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, ['Health' => ['Ongoing' => ['Knee']]]);
        $contact = $this->contact($user, $version);
        $version->assembly->first()->sectionVersion->section->update(['icon' => 'chevron-down', 'colour' => '#ff0000']);

        $sections = (new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact, selectedPageKey: 'health'))->sections();

        $this->assertSame(Section::DEFAULT_ICON, $sections[0]['icon']);
        $this->assertSame(VaultColourEnum::neutralTint(), $sections[0]['tint']);
    }

    #[Test]
    public function a_block_says_where_it_is_opened_and_where_it_is_written(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, ['Health' => ['Ongoing' => ['Knee']]]);
        $contact = $this->contact($user, $version);
        $row = $version->assembly->first();

        $sections = (new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact, selectedPageKey: 'health'))->sections();

        $this->assertSame("section-{$row->id}", $sections[0]['regionId']);
        $this->assertFalse($sections[0]['isEditing']);
        $this->assertTrue($sections[0]['isEditable']);
        $this->assertSame(
            route('contacts.sections.edit', ['vault' => $contact->vault, 'contact' => $contact, 'structureVersionSection' => $row]),
            $sections[0]['editUrl'],
        );
        $this->assertSame(
            route('contacts.sections.update', ['vault' => $contact->vault, 'contact' => $contact, 'structureVersionSection' => $row]),
            $sections[0]['saveUrl'],
        );
    }

    #[Test]
    public function only_the_block_that_was_asked_for_is_the_one_being_edited(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, ['Health' => ['Ongoing' => ['Knee'], 'Practitioners' => ['Doctor']]]);
        $contact = $this->contact($user, $version);

        $sections = (new ContactViewModel(
            user: $user,
            vault: $contact->vault,
            contact: $contact,
            selectedPageKey: 'health',
            editingSection: $version->assembly->first(),
        ))->sections();

        $this->assertTrue($sections[0]['isEditing']);
        $this->assertFalse($sections[1]['isEditing']);
    }

    #[Test]
    public function a_block_with_nothing_fillable_in_it_is_not_offered_an_edit(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, ['Health' => ['Ongoing' => ['Doctor']]]);
        $contact = $this->contact($user, $version);

        $field = Field::query()->where('label', 'Doctor')->firstOrFail();
        $field->sectionVersion->update(['status' => VersionStatusEnum::Draft]);
        $field->update(['type' => FieldTypeEnum::Avatar]);

        $sections = (new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact, selectedPageKey: 'health'))->sections();

        $this->assertFalse($sections[0]['isEditable']);
    }

    #[Test]
    public function a_version_with_no_page_still_draws_the_overview(): void
    {
        $user = User::factory()->create();
        $template = Template::factory()->create(['account_id' => $user->account_id]);
        $version = StructureVersion::factory()->published()->create(['structure_id' => $template->structure->id]);
        $version->pages()->delete();
        $contact = $this->contact($user, $version->refresh());

        $viewModel = new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact);

        $tabs = $viewModel->pages();

        $this->assertCount(2, $tabs);
        $this->assertSame(ContactViewModel::PAGE_OVERVIEW, $tabs[0]['key']);
        $this->assertSame(ContactViewModel::PAGE_RELATIONSHIPS, $tabs[1]['key']);
        $this->assertTrue($viewModel->onOverview());
    }

    #[Test]
    public function only_the_contact_standing_for_the_user_is_said_to_be_them(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, ['Health' => ['Ongoing' => ['Knee']]]);
        $me = $this->contact($user, $version, ['is_me' => true]);
        $somebodyElse = $this->contact($user, $version, ['first_name' => 'Dwight', 'last_name' => 'Schrute']);

        $this->assertTrue((new ContactViewModel(user: $user, vault: $me->vault, contact: $me))->isMe());
        $this->assertFalse((new ContactViewModel(user: $user, vault: $somebodyElse->vault, contact: $somebodyElse))->isMe());
    }

    #[Test]
    public function it_reads_back_what_was_written_in_a_field(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, ['Health' => ['Ongoing' => ['Knee']]]);
        $contact = $this->contact($user, $version);
        $this->write($contact, $this->fieldCalled($version, 'Knee'), 'Twisted it skiing');

        $viewModel = new ContactViewModel(
            user: $user,
            vault: $contact->vault,
            contact: $contact,
            selectedPageKey: 'health',
        );

        $this->assertSame('Twisted it skiing', $viewModel->sections()[0]['fields'][0]['value']);
    }

    #[Test]
    public function a_field_nobody_has_answered_reads_as_nothing(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, ['Health' => ['Ongoing' => ['Knee']]]);
        $contact = $this->contact($user, $version);

        $viewModel = new ContactViewModel(
            user: $user,
            vault: $contact->vault,
            contact: $contact,
            selectedPageKey: 'health',
        );

        $this->assertNull($viewModel->sections()[0]['fields'][0]['value']);
    }

    #[Test]
    public function a_value_set_aside_is_not_on_the_page_at_all(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, ['Health' => ['Ongoing' => ['Knee']]]);
        $contact = $this->contact($user, $version);
        $value = $this->write($contact, $this->fieldCalled($version, 'Knee'), 'Twisted it skiing');
        $value->update(['is_detached' => true, 'detached_at' => now()]);

        $viewModel = new ContactViewModel(
            user: $user,
            vault: $contact->vault,
            contact: $contact,
            selectedPageKey: 'health',
        );

        $this->assertNull($viewModel->sections()[0]['fields'][0]['value']);
    }

    #[Test]
    public function the_header_gives_the_age_of_somebody_whose_birthday_is_far_away(): void
    {
        CarbonImmutable::setTestNow('2026-11-20');
        $jim = $this->contactWithBirthday('1978-03-10');

        $this->assertSame(['age' => '48 years old', 'upcoming' => null], $this->birthdayLineOf($jim));
    }

    #[Test]
    public function the_header_says_nothing_when_there_is_no_birthday(): void
    {
        CarbonImmutable::setTestNow('2026-11-20');
        $user = User::factory()->create();
        $jim = Contact::factory()->create(['account_id' => $user->account_id]);

        $this->assertNull(new ContactViewModel(user: $user, vault: $jim->vault, contact: $jim)->birthdayLine());
    }

    #[Test]
    public function the_header_says_nothing_when_the_year_is_unknown_and_the_birthday_is_far_away(): void
    {
        CarbonImmutable::setTestNow('2026-11-20');

        $this->assertNull($this->birthdayLineOf($this->contactWithBirthday('1900-03-10', yearIsUnknown: true)));
    }

    #[Test]
    public function the_header_says_nothing_when_the_month_is_unknown_even_inside_the_window(): void
    {
        CarbonImmutable::setTestNow('2026-11-20');

        $this->assertNull($this->birthdayLineOf($this->contactWithBirthday('1978-11-26', monthIsUnknown: true)));
    }

    #[Test]
    public function the_header_gives_no_age_and_no_countdown_for_a_deceased_contact(): void
    {
        CarbonImmutable::setTestNow('2026-11-20');
        $jim = $this->contactWithBirthday('1978-11-26');
        $jim->update(['is_deceased' => true]);

        $this->assertNull($this->birthdayLineOf($jim));
    }

    #[Test]
    public function the_header_opens_with_the_date_of_death_of_a_deceased_contact(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, ['Health' => ['Ongoing' => ['Knee']]]);
        $contact = $this->contact($user, $version, ['is_deceased' => true]);

        $facts = new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact)->headerFacts();

        $this->assertSame(['Date of birth', 'Date unknown'], [$facts[0]['label'], $facts[0]['value']]);
        $this->assertSame(['Died', 'Date unknown'], [$facts[1]['label'], $facts[1]['value']]);
    }

    #[Test]
    public function the_header_counts_the_days_to_a_birthday_inside_the_window(): void
    {
        CarbonImmutable::setTestNow('2026-11-20');

        $this->assertSame(
            ['age' => '47 years old', 'upcoming' => 'Turns 48 in 6 days, on Thursday 26 November'],
            $this->birthdayLineOf($this->contactWithBirthday('1978-11-26')),
        );
    }

    #[Test]
    public function the_header_counts_a_birthday_in_another_calendar_in_its_own_years(): void
    {
        CarbonImmutable::setTestNow('2026-11-20');

        $jim = $this->contactWithBirthday('1993-11-30');
        FieldValue::query()->where('valuable_id', $jim->id)->update([
            'calendar_system' => CalendarSystemEnum::IslamicCivil->value,
            'calendar_year' => 1414,
            'calendar_month' => 6,
            'calendar_day' => 15,
        ]);

        $this->assertSame(
            ['age' => '32 years old', 'upcoming' => 'Turns 34 in Hijri years, in 6 days, on Thursday 26 November'],
            $this->birthdayLineOf($jim),
        );
    }

    #[Test]
    public function the_header_says_tomorrow_when_the_birthday_is_the_next_day(): void
    {
        CarbonImmutable::setTestNow('2026-11-20');

        $this->assertSame(
            ['age' => '47 years old', 'upcoming' => 'Turns 48 tomorrow'],
            $this->birthdayLineOf($this->contactWithBirthday('1978-11-21')),
        );
    }

    #[Test]
    public function the_header_says_today_without_the_age_on_the_day_of_the_birthday(): void
    {
        CarbonImmutable::setTestNow('2026-11-20');

        $this->assertSame(
            ['age' => null, 'upcoming' => 'Turns 48 today'],
            $this->birthdayLineOf($this->contactWithBirthday('1978-11-20')),
        );
    }

    #[Test]
    public function the_header_gives_the_age_alone_when_the_birthday_is_eight_days_away(): void
    {
        CarbonImmutable::setTestNow('2026-11-20');

        $this->assertSame(
            ['age' => '47 years old', 'upcoming' => null],
            $this->birthdayLineOf($this->contactWithBirthday('1978-11-28')),
        );
    }

    #[Test]
    public function the_header_gives_the_countdown_without_an_age_when_the_year_is_unknown(): void
    {
        CarbonImmutable::setTestNow('2026-11-20');

        $this->assertSame(['age' => null, 'upcoming' => 'Birthday today'], $this->birthdayLineOf($this->contactWithBirthday('1900-11-20', yearIsUnknown: true)));
        $this->assertSame(['age' => null, 'upcoming' => 'Birthday tomorrow'], $this->birthdayLineOf($this->contactWithBirthday('1900-11-21', yearIsUnknown: true)));
        $this->assertSame(
            ['age' => null, 'upcoming' => 'Birthday in 6 days, on Thursday 26 November'],
            $this->birthdayLineOf($this->contactWithBirthday('1900-11-26', yearIsUnknown: true)),
        );
    }

    #[Test]
    public function the_header_writes_the_month_first_when_the_reader_prefers_it(): void
    {
        CarbonImmutable::setTestNow('2026-11-20');
        $jim = $this->contactWithBirthday('1978-11-26');
        $reader = $jim->account->user;
        $reader->update(['date_format' => DateFormatEnum::MonthFirst]);

        $this->assertSame(
            'Turns 48 in 6 days, on Thursday November 26',
            $this->birthdayLineOf($jim, $reader)['upcoming'] ?? null,
        );
    }

    #[Test]
    public function a_highlighted_field_reaches_the_header_from_a_page_that_is_not_open(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, [
            'Health' => ['Ongoing' => ['Knee']],
            'Work' => ['Job' => ['Employer']],
        ]);
        $employer = $this->fieldCalled($version, 'Employer');
        $employer->update(['is_highlighted' => true]);
        $contact = $this->contact($user, $version->refresh());
        $this->write($contact, $employer, 'Dunder Mifflin');

        $facts = new ContactViewModel(
            user: $user,
            vault: $contact->vault,
            contact: $contact,
            selectedPageKey: 'health',
        )->headerFacts();

        $this->assertSame('Employer', $facts[0]['label']);
        $this->assertSame('Dunder Mifflin', $facts[0]['value']);
    }

    #[Test]
    public function the_facts_panel_asks_what_the_template_asks_and_nothing_else(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, ['Health' => ['Ongoing' => ['Knee']]]);
        $contact = $this->contact($user, $version, ['nickname' => 'Prison Mike']);

        $facts = new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact)->facts();

        $this->assertCount(1, $facts);
        $this->assertSame('Prison Mike', $facts[0]['value']);
    }

    #[Test]
    public function it_offers_the_newer_version_of_the_template(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, ['Health' => ['Ongoing' => ['Knee']]], 'Friend');
        $contact = $this->contact($user, $version);
        $this->publish($version, 2, 'Ways to connect is its own section now.');

        $update = new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact)->templateUpdate();

        $this->assertStringStartsWith('Ways to connect is its own section now.', $update['body']);
        $this->assertStringContainsString('Michael', $update['body']);
        $this->assertSame(
            route('contacts.templateVersion.update', ['vault' => $contact->vault, 'contact' => $contact]),
            $update['applyUrl'],
        );
    }

    #[Test]
    public function nothing_is_offered_when_the_contact_is_on_the_published_version(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, ['Health' => ['Ongoing' => ['Knee']]]);
        $contact = $this->contact($user, $version);
        $version->structure->update(['published_version_id' => $version->id]);

        $this->assertNull(new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact)->templateUpdate());
    }

    #[Test]
    public function nothing_is_offered_when_the_published_version_is_not_newer(): void
    {
        $user = User::factory()->create();
        $template = Template::factory()->create(['account_id' => $user->account_id]);
        $current = StructureVersion::factory()->published()->create([
            'structure_id' => $template->structure->id,
            'version_number' => 2,
        ]);
        $contact = $this->contact($user, $current);

        $this->assertNull(new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact)->templateUpdate());

        $older = StructureVersion::factory()->published()->create([
            'structure_id' => $template->structure->id,
            'version_number' => 1,
        ]);
        $template->structure->update(['published_version_id' => $older->id]);

        $this->assertNull(new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact->refresh())->templateUpdate());
    }

    #[Test]
    public function the_history_of_a_contact_nobody_has_moved_is_one_line(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, ['Health' => ['Ongoing' => ['Knee']]], 'Friend');
        $contact = $this->contact($user, $version);

        $history = new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact)->versionHistory();

        $this->assertCount(1, $history);
        $this->assertTrue($history[0]['isCurrent']);
        $this->assertNull($history[0]['revert']);
        $this->assertNull($history[0]['refusal']);
        $this->assertSame(0, $history[0]['spaceBelow']);
    }

    #[Test]
    public function an_older_version_of_the_same_template_offers_a_revert_that_warns_first(): void
    {
        $user = User::factory()->create();
        $first = $this->version($user, ['Health' => ['Ongoing' => ['Knee']]], 'Friend');
        $contact = $this->contact($user, $first);
        $second = $this->publish($first, 2);

        $this->moved($contact, $first, $second, $user, now()->subDays(3));

        $history = new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact)->versionHistory();

        $this->assertCount(2, $history);
        $this->assertTrue($history[0]['isCurrent']);
        $this->assertNull($history[0]['revert']);

        $revert = $history[1]['revert'];

        $this->assertSame($first->id, $revert['versionId']);
        $this->assertSame(route('contacts.templateVersion.update', ['vault' => $contact->vault, 'contact' => $contact]), $revert['url']);
        $this->assertNull($revert['template']);
        $this->assertNull($history[1]['refusal']);
    }

    #[Test]
    public function a_snapshot_that_moved_nothing_is_not_a_line(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, ['Health' => ['Ongoing' => ['Knee']]]);
        $contact = $this->contact($user, $version);

        RecordSnapshot::factory()->create([
            'snapshotable_type' => Contact::class,
            'snapshotable_id' => $contact->id,
            'structure_version_id' => $version->id,
            'created_at' => now()->subDay(),
        ]);

        $history = new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact)->versionHistory();

        $this->assertCount(1, $history);
        $this->assertTrue($history[0]['isCurrent']);
    }

    #[Test]
    public function a_retired_version_says_why_it_cannot_be_reverted_to(): void
    {
        $user = User::factory()->create();
        $first = $this->version($user, ['Health' => ['Ongoing' => ['Knee']]]);
        $contact = $this->contact($user, $first);
        $second = $this->publish($first, 2);

        $this->moved($contact, $first, $second, $user, now()->subDay());
        $first->update(['status' => VersionStatusEnum::Retired]);

        $history = new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact->refresh())->versionHistory();

        $this->assertNull($history[1]['revert']);
    }

    #[Test]
    public function a_version_of_another_template_offers_a_revert_onto_that_template(): void
    {
        $user = User::factory()->create();
        $first = $this->version($user, ['Health' => ['Ongoing' => ['Knee']]], 'Acquaintance');
        $contact = $this->contact($user, $first);
        $elsewhere = $this->version($user, ['Health' => ['Ongoing' => ['Knee']]], 'Friend');
        $first->structure->update(['published_version_id' => $first->id]);

        $this->moved($contact, $first, $elsewhere, $user, now()->subDay());

        $history = new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact->refresh())->versionHistory();
        $revert = $history[1]['revert'];

        $this->assertSame($first->id, $revert['versionId']);
        $this->assertSame($first->structure->owner->uuid, $revert['template']);
        $this->assertSame(route('contacts.template.update', ['vault' => $contact->vault, 'contact' => $contact]), $revert['url']);
        $this->assertNull($history[1]['refusal']);
    }

    #[Test]
    public function a_version_of_a_template_turned_off_says_why_it_cannot_be_reverted_to(): void
    {
        $user = User::factory()->create();
        $first = $this->version($user, ['Health' => ['Ongoing' => ['Knee']]], 'Acquaintance');
        $contact = $this->contact($user, $first);
        $elsewhere = $this->version($user, ['Health' => ['Ongoing' => ['Knee']]], 'Friend');
        $first->structure->update(['published_version_id' => $first->id]);

        $this->moved($contact, $first, $elsewhere, $user, now()->subDay());
        $first->structure->owner->update(['is_active' => false]);

        $history = new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact->refresh())->versionHistory();

        $this->assertNull($history[1]['revert']);
        $this->assertNotNull($history[1]['refusal']);
    }

    #[Test]
    public function going_back_to_a_version_is_a_line_of_its_own(): void
    {
        $user = User::factory()->create();
        $first = $this->version($user, ['Health' => ['Ongoing' => ['Knee']]], 'Friend');
        $contact = $this->contact($user, $first);
        $second = $this->publish($first, 2);

        $this->moved($contact, $first, $second, $user, now()->subDays(4));
        $this->moved($contact, $second, $first, $user, now()->subDays(2));

        $history = new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact)->versionHistory();

        $this->assertCount(3, $history);
        $this->assertTrue($history[0]['isCurrent']);
    }

    #[Test]
    public function it_says_how_much_is_being_kept_out_of_sight_only_when_something_is(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, ['Health' => ['Ongoing' => ['Knee']]]);
        $contact = $this->contact($user, $version);

        $this->assertNull(new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact)->setAsideLine());

        $knee = $this->fieldCalled($version, 'Knee');
        $this->write($contact, $knee, 'Sore')->update(['is_detached' => true, 'detached_at' => now()]);

        $viewModel = new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact->refresh());

        $this->assertSame(1, $viewModel->setAsideCount());
    }

    #[Test]
    public function version_history_is_reached_from_the_actions_menu_rather_than_a_tab(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, ['Health' => ['Ongoing' => ['Knee']]]);
        $contact = $this->contact($user, $version);

        $viewModel = new ContactViewModel(
            user: $user,
            vault: $contact->vault,
            contact: $contact,
            selectedPageKey: ContactViewModel::PAGE_VERSION_HISTORY,
        );

        $tabs = $viewModel->pages();

        $this->assertNotContains(ContactViewModel::PAGE_VERSION_HISTORY, array_column($tabs, 'key'));
        $this->assertNotContains(true, array_column($tabs, 'isSelected'));
        $this->assertSame(
            route('contacts.show', ['vault' => $contact->vault, 'contact' => $contact, 'page' => 'version-history']),
            $viewModel->versionHistoryUrl(),
        );

        $this->assertTrue($viewModel->onVersionHistory());
        $this->assertFalse($viewModel->onOverview());
        $this->assertSame([], $viewModel->sections());
    }

    private function moved(Contact $contact, StructureVersion $from, StructureVersion $to, User $by, CarbonImmutable $when): void
    {
        RecordSnapshot::factory()->beforeAStructureChange($from)->create([
            'snapshotable_type' => Contact::class,
            'snapshotable_id' => $contact->id,
            'created_by_user_id' => $by->id,
            'created_at' => $when,
        ]);

        $contact->update(['structure_version_id' => $to->id]);
    }

    private function publish(StructureVersion $version, int $number, ?string $note = null): StructureVersion
    {
        $published = StructureVersion::factory()->published()->create([
            'structure_id' => $version->structure_id,
            'version_number' => $number,
            'change_note' => $note,
            'previous_version_id' => $version->id,
        ]);

        $version->structure->update(['published_version_id' => $published->id]);

        return $published;
    }

    #[Test]
    public function it_gives_every_date_field_what_the_reminder_panel_needs(): void
    {
        $user = User::factory()->create(['timezone' => 'Europe/Paris']);
        $version = $this->version($user, ['Health' => ['Ongoing' => ['Knee', 'Birthday']]]);
        $contact = $this->contact($user, $version, ['first_name' => 'Michael', 'last_name' => 'Scott']);
        $birthday = $this->fieldCalled($version, 'Birthday');
        $birthday->update(['type' => FieldTypeEnum::RecurringDate, 'account_id' => $user->account_id]);

        $fields = new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact, selectedPageKey: 'health')->sections()[0]['fields'];

        $knee = collect($fields)->firstWhere('label', 'Knee');
        $date = collect($fields)->firstWhere('label', 'Birthday');

        $this->assertNull($knee['reminder']);
        $this->assertFalse($date['reminder']->isOn());
        $this->assertEquals('Birthday — Michael Scott', $date['reminder']->placeholder());
        $this->assertEquals('Europe/Paris', $date['reminder']->timezone());
        $this->assertEquals('09:00', $date['reminder']->time());
        $this->assertEquals('yearly:1', $date['reminder']->repeat());
        $this->assertNull($date['reminder']->nextLine());
        $this->assertNull($date['reminder']->quietBecause());
    }

    #[Test]
    public function it_shows_the_live_rule_when_a_quiet_one_sits_on_the_same_date(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, ['Health' => ['Ongoing' => ['Birthday']]]);
        $contact = $this->contact($user, $version, ['first_name' => 'Michael', 'last_name' => 'Scott']);
        $field = $this->fieldCalled($version, 'Birthday');
        $field->update(['type' => FieldTypeEnum::RecurringDate, 'account_id' => $user->account_id]);
        $value = FieldValue::factory()->create([
            'account_id' => $contact->account_id,
            'vault_id' => $contact->vault_id,
            'valuable_type' => Contact::class,
            'valuable_id' => $contact->id,
            'field_id' => $field->id,
            'field_key' => $field->key,
            'value_string' => null,
            'value_date' => '1984-02-03',
        ]);
        $rule = [
            'account_id' => $contact->account_id,
            'vault_id' => $contact->vault_id,
            'remindable_type' => Contact::class,
            'remindable_id' => $contact->id,
            'field_id' => $field->id,
        ];
        Reminder::factory()->for($value, 'fieldValue')->create([...$rule, 'name' => 'Ring Michael']);
        Reminder::factory()->for($value, 'fieldValue')->create([...$rule, 'name' => 'Absorbed from Michael Klump', 'is_active' => false, 'inactive_reason' => ReminderInactiveReasonEnum::ValueCleared]);

        $panel = collect(
            new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact, selectedPageKey: 'health')->sections()[0]['fields'],
        )->firstWhere('label', 'Birthday')['reminder'];

        $this->assertEquals('Ring Michael', $panel->name());
    }

    #[Test]
    public function it_finds_a_rule_whose_date_has_been_cleared(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, ['Health' => ['Ongoing' => ['Birthday']]]);
        $contact = $this->contact($user, $version);
        $field = $this->fieldCalled($version, 'Birthday');
        $field->update(['type' => FieldTypeEnum::RecurringDate, 'account_id' => $user->account_id]);

        Reminder::factory()->create([
            'account_id' => $contact->account_id,
            'vault_id' => $contact->vault_id,
            'remindable_type' => Contact::class,
            'remindable_id' => $contact->id,
            'field_id' => $field->id,
            'field_value_id' => null,
            'is_active' => false,
            'inactive_reason' => ReminderInactiveReasonEnum::ValueCleared,
        ]);

        $panel = collect(
            new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact, selectedPageKey: 'health')->sections()[0]['fields'],
        )->firstWhere('label', 'Birthday')['reminder'];

        $this->assertTrue($panel->isOn());
    }

    #[Test]
    public function a_date_nobody_asked_to_be_told_about_reads_with_no_mark(): void
    {
        $user = User::factory()->create();

        $this->assertNull($this->panelFor($user, null)['reminderMark']);
    }

    #[Test]
    public function a_rule_that_has_gone_quiet_marks_its_date_with_nothing(): void
    {
        $user = User::factory()->create();

        $field = $this->panelFor($user, [
            'is_active' => false,
            'inactive_reason' => ReminderInactiveReasonEnum::RecordArchived,
        ]);

        $this->assertNull($field['reminderMark']);
    }

    #[Test]
    public function a_watched_date_drawn_beside_the_photograph_carries_the_mark_there_too(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, ['Health' => ['Ongoing' => ['Birthday']]]);
        $field = $this->fieldCalled($version, 'Birthday');
        $field->update([
            'type' => FieldTypeEnum::RecurringDate,
            'account_id' => $user->account_id,
            'is_highlighted' => true,
        ]);
        $contact = $this->contact($user, $version->refresh());

        $value = FieldValue::factory()->create([
            'account_id' => $contact->account_id,
            'vault_id' => $contact->vault_id,
            'valuable_type' => Contact::class,
            'valuable_id' => $contact->id,
            'field_id' => $field->id,
            'field_key' => $field->key,
            'value_string' => null,
            'value_date' => '1984-02-03',
        ]);

        Reminder::factory()->for($value, 'fieldValue')->create([
            'account_id' => $contact->account_id,
            'vault_id' => $contact->vault_id,
            'remindable_type' => Contact::class,
            'remindable_id' => $contact->id,
            'field_id' => $field->id,
        ]);

        $facts = new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact)->headerFacts();

        $this->assertSame('Birthday', $facts[0]['label']);
        $this->assertNull(end($facts)['reminder']);
    }

    #[Test]
    public function the_header_says_no_meeting_is_recorded_rather_than_never_met(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, ['Health' => ['Ongoing' => ['Knee']]]);
        $contact = $this->contact($user, $version);

        $fact = collect(new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact)->headerFacts())->firstWhere('label', 'Last seen');

        $this->assertSame('No recorded meeting', $fact['value']);
        $this->assertArrayNotHasKey('url', $fact);
    }

    #[Test]
    public function the_header_words_last_seen_no_more_precisely_than_it_is_known_without_a_link(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, ['Health' => ['Ongoing' => ['Knee']]]);
        $contact = $this->contact($user, $version);
        $lifeEvent = LifeEvent::factory()->create(['vault_id' => $contact->vault_id, 'account_id' => $contact->account_id]);
        $contact->forceFill(['last_seen_from' => '2025-04-01', 'last_seen_to' => '2025-04-30', 'last_seen_life_event_id' => $lifeEvent->id])->save();

        $fact = collect(new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact->refresh())->headerFacts())->firstWhere('label', 'Last seen');

        $this->assertStringContainsString('2025', $fact['value']);
        $this->assertStringNotContainsString('ago', $fact['value']);
        $this->assertArrayNotHasKey('url', $fact);
    }

    #[Test]
    public function the_header_says_today_rather_than_a_number_of_hours_for_a_meeting_of_this_day(): void
    {
        CarbonImmutable::setTestNow('2026-12-14 15:00:00');

        $user = User::factory()->create();
        $version = $this->version($user, ['Health' => ['Ongoing' => ['Knee']]]);
        $contact = $this->contact($user, $version);
        $lifeEvent = LifeEvent::factory()->create(['vault_id' => $contact->vault_id, 'account_id' => $contact->account_id]);
        $contact->forceFill(['last_seen_from' => '2026-12-14', 'last_seen_to' => '2026-12-14', 'last_seen_life_event_id' => $lifeEvent->id])->save();

        $fact = collect(new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact->refresh())->headerFacts())->firstWhere('label', 'Last seen');

        $this->assertSame('today', $fact['value']);
    }

    #[Test]
    public function the_header_writes_a_decade_as_its_first_and_last_year(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, ['Health' => ['Ongoing' => ['Knee']]]);
        $contact = $this->contact($user, $version);
        $lifeEvent = LifeEvent::factory()->create(['vault_id' => $contact->vault_id, 'account_id' => $contact->account_id]);
        $contact->forceFill(['last_seen_from' => '1990-01-01', 'last_seen_to' => '1999-12-31', 'last_seen_life_event_id' => $lifeEvent->id])->save();

        $fact = collect(new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact->refresh())->headerFacts())->firstWhere('label', 'Last seen');

        $this->assertSame('1990–1999', $fact['value']);
    }

    #[Test]
    public function the_header_says_a_meeting_is_recorded_when_it_has_no_date(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, ['Health' => ['Ongoing' => ['Knee']]]);
        $contact = $this->contact($user, $version);
        $lifeEvent = LifeEvent::factory()->create(['vault_id' => $contact->vault_id, 'account_id' => $contact->account_id]);
        $contact->forceFill(['last_seen_life_event_id' => $lifeEvent->id])->save();

        $fact = collect(new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact->refresh())->headerFacts())->firstWhere('label', 'Last seen');

        $this->assertSame('Meeting recorded, date unknown', $fact['value']);
    }

    #[Test]
    public function the_header_shows_no_last_seen_on_the_users_own_contact(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, ['Health' => ['Ongoing' => ['Knee']]]);
        $contact = $this->contact($user, $version, ['is_me' => true]);

        $labels = array_column(new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact)->headerFacts(), 'label');

        $this->assertNotContains('Last seen', $labels);
    }

    #[Test]
    public function the_header_leads_to_the_reminders_with_what_is_waiting_for_an_answer(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, ['Health' => ['Ongoing' => ['Knee']]]);
        $contact = $this->contact($user, $version);
        $rule = Reminder::factory()->manual($contact, now()->toDateString())->create();

        ReminderOccurrence::factory()->for($rule)->today()->create();
        ReminderOccurrence::factory()->for($rule)->daysFromNow(-10)->create();
        ReminderOccurrence::factory()->for($rule)->daysFromNow(-40)->remembered()->create();
        ReminderOccurrence::factory()->for($rule)->daysFromNow(5)->create();

        $fact = collect(new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact)->headerFacts())
            ->firstWhere('label', 'Reminders');

        $this->assertSame(route('contacts.reminders.index', ['vault' => $contact->vault, 'contact' => $contact]), $fact['url']);
    }

    #[Test]
    public function the_header_ends_with_the_template_the_page_is_built_from(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, ['Health' => ['Ongoing' => ['Knee']]], templateName: 'Basic contact');
        $contact = $this->contact($user, $version);
        $template = $version->structure->owner;

        $facts = new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact)->headerFacts();

        $this->assertSame([
            'icon' => 'layers',
            'label' => 'Template',
            'value' => 'Basic contact',
            'reminder' => null,
            'url' => route('settings.templateBuilder.index', $template),
        ], end($facts));

        $template->update(['name' => 'Dunder Mifflin staff']);

        $facts = new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact->fresh())->headerFacts();

        $this->assertSame('Dunder Mifflin staff', end($facts)['value']);
    }

    private function contactWithBirthday(string $date, bool $yearIsUnknown = false, bool $monthIsUnknown = false): Contact
    {
        $user = User::factory()->create();
        $jim = Contact::factory()->create(['account_id' => $user->account_id, 'first_name' => 'Jim', 'last_name' => 'Halpert']);
        $field = Field::factory()->recurringDate()->create(['key' => DefaultFieldEnum::Birthday->value]);

        FieldValue::factory()->create([
            'valuable_id' => $jim->id,
            'field_id' => $field->id,
            'value_string' => null,
            'value_date' => $date,
            'year_is_unknown' => $yearIsUnknown,
            'month_is_unknown' => $monthIsUnknown,
        ]);

        return $jim;
    }

    /** @return array{age: string|null, upcoming: string|null}|null */
    private function birthdayLineOf(Contact $contact, ?User $user = null): ?array
    {
        $user ??= $contact->account->user;

        return new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact)->birthdayLine();
    }

    /**
     * @param  array<string, mixed>|null  $rule
     * @return array<string, mixed>
     */
    private function panelFor(User $user, ?array $rule): array
    {
        $version = $this->version($user, ['Health' => ['Ongoing' => ['Birthday']]]);
        $contact = $this->contact($user, $version, ['first_name' => 'Michael', 'last_name' => 'Scott']);
        $field = $this->fieldCalled($version, 'Birthday');
        $field->update(['type' => FieldTypeEnum::RecurringDate, 'account_id' => $user->account_id]);

        $value = FieldValue::factory()->create([
            'account_id' => $contact->account_id,
            'vault_id' => $contact->vault_id,
            'valuable_type' => Contact::class,
            'valuable_id' => $contact->id,
            'field_id' => $field->id,
            'field_key' => $field->key,
            'value_string' => null,
            'value_date' => '1984-02-03',
        ]);

        if ($rule !== null) {
            Reminder::factory()->for($value, 'fieldValue')->create(array_merge([
                'account_id' => $contact->account_id,
                'vault_id' => $contact->vault_id,
                'remindable_type' => Contact::class,
                'remindable_id' => $contact->id,
                'field_id' => $field->id,
            ], $rule));
        }

        return collect(
            new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact, selectedPageKey: 'health')->sections()[0]['fields'],
        )->firstWhere('label', 'Birthday');
    }

    private function fieldCalled(StructureVersion $version, string $label): Field
    {
        return Field::query()->where('label', $label)->firstOrFail();
    }

    private function write(Contact $contact, Field $field, string $value): FieldValue
    {
        return FieldValue::factory()->create([
            'account_id' => $contact->account_id,
            'vault_id' => $contact->vault_id,
            'valuable_type' => Contact::class,
            'valuable_id' => $contact->id,
            'field_id' => $field->id,
            'field_key' => $field->key,
            'value_string' => $value,
        ]);
    }

    /** @param  array<string, array<string, array<int, string>>>  $shape */
    private function version(User $user, array $shape, string $templateName = 'Basic contact'): StructureVersion
    {
        $template = Template::factory()->create(['account_id' => $user->account_id, 'name' => $templateName]);
        $version = StructureVersion::factory()->create(['structure_id' => $template->structure->id]);

        $version->pages()->delete();

        foreach ($shape as $pageLabel => $sections) {
            $page = StructureVersionPage::factory()->create([
                'structure_version_id' => $version->id,
                'account_id' => $version->account_id,
                'key' => Str::slug($pageLabel),
                'label' => $pageLabel,
            ]);

            foreach ($sections as $sectionName => $fields) {
                $section = Section::factory()->create(['account_id' => $user->account_id, 'name' => $sectionName]);
                $sectionVersion = SectionVersion::factory()->create(['section_id' => $section->id]);

                foreach ($fields as $label) {
                    Field::factory()->create(['section_version_id' => $sectionVersion->id, 'label' => $label]);
                }

                StructureVersionSection::factory()->create([
                    'structure_version_id' => $version->id,
                    'structure_version_page_id' => $page->id,
                    'section_version_id' => $sectionVersion->id,
                ]);
            }
        }

        $version->update(['status' => VersionStatusEnum::Published]);

        return $version->refresh();
    }

    #[Test]
    public function the_relationships_tab_stands_among_the_others_and_carries_its_count(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, []);
        $contact = $this->contact($user, $version);
        $other = Contact::factory()->create([
            'account_id' => $user->account_id,
            'vault_id' => $contact->vault_id,
        ]);

        Relationship::factory()->create([
            'account_id' => $user->account_id,
            'vault_id' => $contact->vault_id,
            'contact_a_id' => $contact->id,
            'contact_b_id' => $other->id,
        ]);

        $tabs = collect((new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact))->pages())
            ->keyBy('key');

        $this->assertArrayHasKey(ContactViewModel::PAGE_RELATIONSHIPS, $tabs);
        $this->assertSame(1, $tabs[ContactViewModel::PAGE_RELATIONSHIPS]['count']);
        $this->assertFalse($tabs[ContactViewModel::PAGE_RELATIONSHIPS]['isSelected']);
    }

    #[Test]
    public function the_relationships_tab_counts_nothing_when_nobody_is_connected(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, []);
        $contact = $this->contact($user, $version);

        $tabs = collect((new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact))->pages())
            ->keyBy('key');

        $this->assertNull($tabs[ContactViewModel::PAGE_RELATIONSHIPS]['count']);
    }

    #[Test]
    public function the_relationships_key_selects_its_own_page_and_not_the_overview(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, []);
        $contact = $this->contact($user, $version);

        $viewModel = new ContactViewModel(
            user: $user,
            vault: $contact->vault,
            contact: $contact,
            selectedPageKey: ContactViewModel::PAGE_RELATIONSHIPS,
        );

        $this->assertTrue($viewModel->onRelationships());
        $this->assertFalse($viewModel->onOverview());
        $this->assertNull($viewModel->selectedPage());
    }

    #[Test]
    public function it_counts_a_relatives_age_on_the_day_it_already_is_for_a_reader_east_of_utc(): void
    {
        CarbonImmutable::setTestNow('2026-12-18 21:30:00');
        $user = User::factory()->create(['timezone' => 'Asia/Kolkata']);
        $contact = $this->contact($user, $this->version($user, []));
        $partner = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $contact->vault_id]);
        Relationship::factory()->romantic()->create([
            'account_id' => $user->account_id,
            'vault_id' => $contact->vault_id,
            'contact_a_id' => $contact->id,
            'contact_b_id' => $partner->id,
        ]);
        FieldValue::factory()->recurringDate('1990-12-19')->create([
            'valuable_type' => Contact::class,
            'valuable_id' => $partner->id,
            'field_key' => DefaultFieldEnum::Birthday->value,
        ]);

        $view = new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact);

        $this->assertSame(
            ['relationships' => 36, 'immediateFamily' => 36],
            [
                'relationships' => $view->relationships()->groups()[0]['rows'][0]['age'],
                'immediateFamily' => $view->immediateFamily()->currentPartners()[0]['age'],
            ],
        );
    }

    #[Test]
    public function it_counts_a_relatives_age_on_the_day_it_still_is_for_a_reader_west_of_utc(): void
    {
        CarbonImmutable::setTestNow('2026-12-19 02:00:00');
        $user = User::factory()->create(['timezone' => 'America/New_York']);
        $contact = $this->contact($user, $this->version($user, []));
        $partner = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $contact->vault_id]);
        Relationship::factory()->romantic()->create([
            'account_id' => $user->account_id,
            'vault_id' => $contact->vault_id,
            'contact_a_id' => $contact->id,
            'contact_b_id' => $partner->id,
        ]);
        FieldValue::factory()->recurringDate('1990-12-19')->create([
            'valuable_type' => Contact::class,
            'valuable_id' => $partner->id,
            'field_key' => DefaultFieldEnum::Birthday->value,
        ]);

        $view = new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact);

        $this->assertSame(
            ['relationships' => 35, 'immediateFamily' => 35],
            [
                'relationships' => $view->relationships()->groups()[0]['rows'][0]['age'],
                'immediateFamily' => $view->immediateFamily()->currentPartners()[0]['age'],
            ],
        );
    }

    #[Test]
    public function it_hands_the_family_tree_block_the_contact_of_the_page(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, []);
        $contact = $this->contact($user, $version);

        $viewModel = new ContactViewModel(
            user: $user,
            vault: $contact->vault,
            contact: $contact,
            selectedPageKey: ContactViewModel::PAGE_RELATIONSHIPS,
        );

        $tree = $viewModel->familyTree();

        $this->assertInstanceOf(FamilyTreeBlock::class, $tree);
        $this->assertSame('Michael Scott', $tree->subject()['name']);
        $this->assertSame($tree, $viewModel->familyTree());
    }

    #[Test]
    public function it_reads_a_repeater_of_one_long_text_as_notes(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, ['General' => ['Notes' => ['Notes']]]);
        $contact = $this->contact($user, $version);
        $notes = $this->noteRepeater($version, 'Notes');
        $row = $this->writeNote($contact, $notes, 'Allergic to strawberries.');

        $field = $this->sectionsOn($user, $contact, 'general')[0]['fields'][0];

        $this->assertFalse($field['notes']['showsLabel']);
        $this->assertCount(1, $field['notes']['entries']);
        $this->assertSame($row->id, $field['notes']['entries'][0]['id']);
        $this->assertSame('<p>Allergic to strawberries.</p>', $field['notes']['entries'][0]['shownHtml']);
        $this->assertSame('', $field['notes']['entries'][0]['hiddenHtml']);
    }

    #[Test]
    public function it_hands_the_edit_form_every_row_of_a_repeater(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, ['General' => ['Notes' => ['Notes']]]);
        $contact = $this->contact($user, $version);
        $notes = $this->noteRepeater($version, 'Notes');

        foreach (range(1, 12) as $number) {
            $this->writeNote($contact, $notes, "Note {$number}");
        }

        $field = new ContactViewModel(
            user: $user,
            vault: $contact->vault,
            contact: $contact,
            selectedPageKey: 'general',
            editingSection: $version->assembly->first(),
        )->sections()[0]['fields'][0];

        $this->assertCount(12, $field['rows']);
        $this->assertNull($field['rowsMore']);
    }

    #[Test]
    public function it_offers_more_rows_of_a_repeater_once_the_first_page_is_full(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, ['General' => ['Notes' => ['Notes']]]);
        $contact = $this->contact($user, $version);
        $other = $this->contact($user, $version);
        $notes = $this->noteRepeater($version, 'Notes');

        foreach (range(1, 11) as $number) {
            $this->writeNote($contact, $notes, "Note {$number}");
        }

        $this->writeNote($other, $notes, 'Not about this contact.');

        $read = fn (Contact $person): array => new ContactViewModel(
            user: $user,
            vault: $person->vault,
            contact: $person,
            selectedPageKey: 'general',
        )->sections()[0]['fields'][0]['rowsMore'];

        $this->assertSame(10, $read($contact)['count']);
        $this->assertNotNull($read($contact)['nextPageUrl']);
        $this->assertSame(1, $read($other)['count']);
        $this->assertNull($read($other)['nextPageUrl']);
    }

    #[Test]
    public function it_reads_the_rows_of_every_repeater_on_a_page_in_the_same_number_of_queries(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, [
            'General' => ['Notes' => ['Notes']],
            'Family' => ['Children' => ['Children'], 'Pets' => ['Pets'], 'Gifts' => ['Gift ideas']],
        ]);
        $contact = $this->contact($user, $version);

        foreach (['Notes', 'Children', 'Pets', 'Gift ideas'] as $label) {
            $repeater = $this->noteRepeater($version, $label);

            foreach (range(1, 3) as $number) {
                $this->writeNote($contact, $repeater, "{$label} {$number}");
            }
        }

        $this->sectionsOn($user, $contact, 'general');

        $queriesOn = function (string $pageKey) use ($user, $contact): int {
            DB::flushQueryLog();
            DB::enableQueryLog();
            $this->sectionsOn($user, $contact, $pageKey);
            DB::disableQueryLog();

            return count(DB::getQueryLog());
        };

        $this->assertSame($queriesOn('general'), $queriesOn('family'));
    }

    #[Test]
    public function it_keeps_the_way_to_more_notes_on_a_section_read_beside_the_one_being_edited(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, ['General' => ['Identity' => ['Nickname'], 'Notes' => ['Notes']]]);
        $contact = $this->contact($user, $version);
        $notes = $this->noteRepeater($version, 'Notes');
        $this->writeNote($contact, $notes, 'Dwight brought beets.');

        $sections = new ContactViewModel(
            user: $user,
            vault: $contact->vault,
            contact: $contact,
            selectedPageKey: 'general',
            editingSection: $version->assembly->first(),
        )->sections();

        $this->assertSame("field-{$notes->id}-rows", $sections[1]['fields'][0]['rowsMore']['rowsId']);
    }

    #[Test]
    public function it_names_a_note_repeater_whose_label_is_not_the_section_name(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, ['General' => ['Health' => ['Medical history']]]);
        $contact = $this->contact($user, $version);
        $this->noteRepeater($version, 'Medical history');

        $field = $this->sectionsOn($user, $contact, 'general')[0]['fields'][0];

        $this->assertTrue($field['notes']['showsLabel']);
        $this->assertSame([], $field['notes']['entries']);
    }

    #[Test]
    public function it_keeps_the_first_two_paragraphs_of_a_note_in_sight(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, ['General' => ['Notes' => ['Notes']]]);
        $contact = $this->contact($user, $version);
        $notes = $this->noteRepeater($version, 'Notes');
        $this->writeNote($contact, $notes, "Regional manager.\n\nWorld’s best boss mug.\nBought it himself.\n\nImprov class.\n\n\nDinner party.\r\n\r\nScott’s Tots.");

        $entry = $this->sectionsOn($user, $contact, 'general')[0]['fields'][0]['notes']['entries'][0];

        $this->assertSame("<p>Regional manager.</p>\n<p>World’s best boss mug.<br />\nBought it himself.</p>", $entry['shownHtml']);
        $this->assertSame("<p>Improv class.</p>\n<p>Dinner party.</p>\n<p>Scott’s Tots.</p>", $entry['hiddenHtml']);
    }

    #[Test]
    public function it_leaves_out_a_note_row_with_nothing_written(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, ['General' => ['Notes' => ['Notes']]]);
        $contact = $this->contact($user, $version);
        $notes = $this->noteRepeater($version, 'Notes');
        $this->writeNote($contact, $notes, "  \n ");
        $kept = $this->writeNote($contact, $notes, 'Hates Toby.');

        $entries = $this->sectionsOn($user, $contact, 'general')[0]['fields'][0]['notes']['entries'];

        $this->assertCount(1, $entries);
        $this->assertSame($kept->id, $entries[0]['id']);
    }

    #[Test]
    public function it_dates_a_note_in_the_date_format_of_the_reader(): void
    {
        $user = User::factory()->create(['date_format' => DateFormatEnum::YearFirst, 'timezone' => 'Pacific/Auckland']);
        $version = $this->version($user, ['General' => ['Notes' => ['Notes']]]);
        $contact = $this->contact($user, $version);
        $notes = $this->noteRepeater($version, 'Notes');
        $this->writeNote($contact, $notes, 'Dundie night.', CarbonImmutable::parse('2026-09-24 20:00:00', 'UTC'));

        $entry = $this->sectionsOn($user, $contact, 'general')[0]['fields'][0]['notes']['entries'][0];

        $this->assertStringContainsString('2026-09-25', $entry['addedLine']);
    }

    #[Test]
    public function it_does_not_read_a_standalone_long_text_or_a_mixed_repeater_as_notes(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, ['General' => ['Notes' => ['Remarks', 'Visits']]]);
        $contact = $this->contact($user, $version);
        $this->fieldCalled($version, 'Remarks')->update(['type' => FieldTypeEnum::Textarea]);
        $this->noteRepeater($version, 'Visits', [FieldTypeEnum::Textarea, FieldTypeEnum::Date]);

        $fields = $this->sectionsOn($user, $contact, 'general')[0]['fields'];

        $this->assertNull($fields[0]['notes']);
        $this->assertNull($fields[1]['notes']);
    }

    /** @return array<int, array<string, mixed>> */
    #[Test]
    public function it_draws_the_overview_panels_alone_and_nothing_it_does_not_know(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, ['General' => ['Notes' => ['Notes']]]);
        $contact = $this->contact($user, $version);

        $viewModel = new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact);

        $this->assertTrue($viewModel->drawsTargetsAlone(['contact-timeline', 'notifications']));
        $this->assertTrue($viewModel->drawsTargetsAlone(['contact-timeline-rows', 'contact-timeline-pagination', 'notifications']));
        $this->assertTrue($viewModel->drawsTargetsAlone(['contact-reminder-panel', 'notifications']));
        $this->assertFalse($viewModel->drawsTargetsAlone(['contacts', 'notifications']));
        $this->assertFalse($viewModel->drawsTargetsAlone([]));
    }

    #[Test]
    public function it_draws_the_sections_of_a_page_alone_but_not_the_timeline(): void
    {
        $user = User::factory()->create();
        $version = $this->version($user, ['General' => ['Notes' => ['Notes']]]);
        $contact = $this->contact($user, $version);

        $viewModel = new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact, selectedPageKey: 'general');
        $regionId = $viewModel->sections()[0]['regionId'];

        $this->assertTrue($viewModel->drawsTargetsAlone([$regionId, 'contact-facts', 'notifications']));
        $this->assertFalse($viewModel->drawsTargetsAlone(['contact-timeline', 'notifications']));
    }

    private function sectionsOn(User $user, Contact $contact, string $pageKey): array
    {
        return (new ContactViewModel(
            user: $user,
            vault: $contact->vault,
            contact: $contact,
            selectedPageKey: $pageKey,
        ))->sections();
    }

    /** @param  array<int, FieldTypeEnum>  $childTypes */
    private function noteRepeater(StructureVersion $version, string $label, array $childTypes = [FieldTypeEnum::Textarea]): Field
    {
        $repeater = $this->fieldCalled($version, $label);
        $repeater->update(['type' => FieldTypeEnum::Repeater, 'is_repeatable' => true]);

        foreach ($childTypes as $index => $type) {
            Field::factory()->create([
                'section_version_id' => $repeater->section_version_id,
                'parent_field_id' => $repeater->id,
                'type' => $type,
                'label' => "{$label} {$index}",
                'position' => $index + 1,
            ]);
        }

        return $repeater->refresh();
    }

    private function writeNote(Contact $contact, Field $repeater, string $text, ?CarbonImmutable $at = null): FieldValueRow
    {
        $row = FieldValueRow::factory()->create([
            'valuable_id' => $contact->id,
            'field_id' => $repeater->id,
            'position' => FieldValueRow::query()->where('field_id', $repeater->id)->count() + 1,
        ]);

        if ($at instanceof CarbonImmutable) {
            $row->forceFill(['created_at' => $at])->save();
        }

        $child = $repeater->children->first();

        FieldValue::factory()->create([
            'valuable_id' => $contact->id,
            'field_id' => $child->id,
            'field_value_row_id' => $row->id,
            'value_string' => null,
            'value_text' => $text,
        ]);

        return $row;
    }

    #[Test]
    public function the_contact_page_shows_no_block_when_no_profile_names_the_contact(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $toby = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);

        $this->assertNull(new ContactViewModel(user: $user, vault: $vault, contact: $toby)->profiles());
    }

    #[Test]
    public function a_full_contact_is_offered_no_promotion(): void
    {
        $user = User::factory()->create();
        $contact = $this->contact($user, $this->version($user, []), ['is_partial' => false]);

        $this->assertNull((new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact))->promotion());
    }

    #[Test]
    public function a_partial_contact_is_offered_the_promotion(): void
    {
        config(['monica.self_hosted' => true]);

        $user = User::factory()->create();
        $contact = $this->contact($user, $this->version($user, []), ['is_partial' => true]);

        $promotion = (new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact))->promotion();

        $this->assertSame('Michael Scott is a partial contact', $promotion['title']);
        $this->assertSame('Michael Scott stays off the list of people. Make Michael Scott a full contact to list them with everybody else.', $promotion['body']);
        $this->assertSame(route('contacts.partial.update', ['vault' => $contact->vault, 'contact' => $contact]), $promotion['url']);
        $this->assertSame('Michael Scott will appear on the list of people, and everything written about them stays where it is.', $promotion['confirmBody']);
        $this->assertNull($promotion['refusal']);
    }

    #[Test]
    public function the_promotion_names_the_ceiling_of_the_free_plan_and_the_refusal_once_it_is_reached(): void
    {
        config(['monica.self_hosted' => false, 'monica.free_contact_limit' => 1]);

        $user = User::factory()->create();
        $contact = $this->contact($user, $this->version($user, []), ['is_partial' => true]);
        Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $contact->vault_id]);

        $promotion = (new ContactViewModel(user: $user, vault: $contact->vault, contact: $contact))->promotion();

        $this->assertSame('Michael Scott will appear on the list of people and count towards the free plan, which holds 1 contact.', $promotion['confirmBody']);
        $this->assertNotNull($promotion['refusal']);
    }

    private function contact(User $user, StructureVersion $version, array $attributes = []): Contact
    {
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        return Contact::factory()->create([
            'vault_id' => $vault->id,
            'account_id' => $user->account_id,
            'structure_version_id' => $version->id,
            'first_name' => 'Michael',
            'last_name' => 'Scott',
            ...$attributes,
        ]);
    }

    #[Test]
    public function it_offers_every_rhythm_with_the_moment_it_would_suggest_from_last_in_touch(): void
    {
        CarbonImmutable::setTestNow('2026-12-07 10:00:00');

        $user = User::factory()->create(['date_format' => DateFormatEnum::YearFirst]);
        $angela = Contact::factory()->create([
            'vault_id' => Vault::factory()->create(['account_id' => $user->account_id])->id,
            'last_interaction_at' => '2026-12-06 18:00:00',
        ]);

        $choices = new ContactViewModel(user: $user, vault: $angela->vault, contact: $angela)->rhythmChoices();

        $this->assertSame(
            ['weekly', 'fortnightly', 'monthly', 'quarterly', 'half_yearly', 'yearly', 'days'],
            array_column($choices, 'value'),
        );
        $this->assertSame(['monthly'], array_column(array_filter($choices, fn (array $choice): bool => $choice['checked']), 'value'));
        $this->assertSame('2027-01-06', $choices[2]['next']);
        $this->assertSame('2026-12-13', $choices[0]['next']);
        $this->assertNull($choices[6]['next']);
    }

    #[Test]
    public function it_counts_the_previews_from_the_day_the_rhythm_started_while_there_is_no_last_in_touch(): void
    {
        CarbonImmutable::setTestNow('2026-12-07 10:00:00');

        $user = User::factory()->create(['date_format' => DateFormatEnum::YearFirst]);
        $angela = Contact::factory()->create([
            'vault_id' => Vault::factory()->create(['account_id' => $user->account_id])->id,
            'last_interaction_at' => null,
        ]);
        ContactRhythm::factory()->create(['contact_id' => $angela->id, 'started_on' => '2026-11-20']);

        $viewModel = new ContactViewModel(user: $user, vault: $angela->vault, contact: $angela->refresh());

        $this->assertSame('2026-12-20', $viewModel->rhythmChoices()[2]['next']);
        $this->assertSame('2026-11-20', $viewModel->rhythmFrom());
    }

    #[Test]
    public function it_checks_the_rhythm_already_chosen_and_keeps_its_number_of_days(): void
    {
        $user = User::factory()->create();
        $angela = Contact::factory()->create(['vault_id' => Vault::factory()->create(['account_id' => $user->account_id])->id]);
        ContactRhythm::factory()->everyDays(10)->create(['contact_id' => $angela->id]);

        $viewModel = new ContactViewModel(user: $user, vault: $angela->vault, contact: $angela->refresh());

        $this->assertSame(['days'], array_column(array_filter($viewModel->rhythmChoices(), fn (array $choice): bool => $choice['checked']), 'value'));
        $this->assertSame(10, $viewModel->rhythmDays());
        $this->assertInstanceOf(KeepInTouchRow::class, $viewModel->keepInTouch());
    }

    #[Test]
    public function it_draws_no_strip_for_somebody_keep_in_touch_does_not_apply_to(): void
    {
        $user = User::factory()->create();
        $angela = Contact::factory()->create([
            'vault_id' => Vault::factory()->create(['account_id' => $user->account_id])->id,
            'first_name' => 'Angela',
            'last_name' => 'Martin',
            'is_archived' => true,
        ]);
        ContactRhythm::factory()->create(['contact_id' => $angela->id]);

        $viewModel = new ContactViewModel(user: $user, vault: $angela->vault, contact: $angela->refresh());

        $this->assertNull($viewModel->keepInTouch());
        $this->assertSame('Angela Martin is archived, so Monica does not suggest reconnecting with them.', $viewModel->keepInTouchRefusal());
    }

    #[Test]
    public function it_says_the_email_includes_the_contact_only_while_the_account_receives_it(): void
    {
        $user = User::factory()->create();
        $angela = Contact::factory()->create(['vault_id' => Vault::factory()->create(['account_id' => $user->account_id])->id]);

        $this->assertFalse(new ContactViewModel(user: $user, vault: $angela->vault, contact: $angela)->digestIncludesContact());

        NotificationPreference::factory()->create(['account_id' => $user->account_id, 'keep_in_touch_digest' => 'weekly']);

        $this->assertTrue(new ContactViewModel(user: $user, vault: $angela->vault, contact: $angela)->digestIncludesContact());
    }
}
