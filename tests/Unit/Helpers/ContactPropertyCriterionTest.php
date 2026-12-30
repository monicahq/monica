<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Models\File;
use App\Models\StructureVersion;
use App\Models\Template;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\Fixtures\Helpers\BuildsVersionedTemplates;
use Tests\TestCase;

final class ContactPropertyCriterionTest extends TestCase
{
    use BuildsVersionedTemplates;
    use RefreshDatabase;

    private User $user;

    private Vault $vault;

    private Template $template;

    private StructureVersion $version;

    #[Test]
    public function it_reads_the_name_word_by_word_without_regard_to_case(): void
    {
        $this->build();
        $this->contactOn($this->vault, $this->version, 'Michael', ['last_name' => 'Scott']);
        $this->contactOn($this->vault, $this->version, 'Dwight', ['last_name' => 'Schrute']);
        $this->contactOn($this->vault, $this->version, 'Michaela', ['last_name' => 'Ébert']);

        $this->assertSame(['Michael'], $this->matching('name', 'is', 'MICHAEL'));
        $this->assertSame(['Dwight', 'Michael'], $this->matching('name', 'starts_with', 'sc'));
        $this->assertSame(['Dwight', 'Michael'], $this->matching('name', 'does_not_contain', 'ébert'));
    }

    #[Test]
    public function it_reads_a_name_of_several_words_in_the_order_it_is_displayed(): void
    {
        $this->build();
        $this->contactOn($this->vault, $this->version, 'Michael', ['last_name' => 'Scott', 'middle_name' => 'Gary']);
        $this->contactOn($this->vault, $this->version, 'Dwight', ['last_name' => 'Schrute']);

        $this->assertSame(['Michael'], $this->matching('name', 'is', 'Michael Gary Scott'));
        $this->assertSame(['Michael'], $this->matching('name', 'contains', 'chael scot'));
        $this->assertSame(['Michael'], $this->matching('name', 'starts_with', 'Mich Sc'));
        $this->assertSame(['Michael'], $this->matching('name', 'ends_with', 'el ott'));
        $this->assertSame(['Dwight'], $this->matching('name', 'is_not', 'Michael Scott'));
    }

    #[Test]
    public function it_reads_the_template_through_every_version_of_it(): void
    {
        $this->build();
        $retired = $this->versionOf($this->template, [], number: 2);
        $other = $this->versionOf($this->templateFor($this->user, 'Client'), []);
        $this->contactOn($this->vault, $this->version, 'Jim');
        $this->contactOn($this->vault, $retired, 'Pam');
        $this->contactOn($this->vault, $other, 'Jan');

        $this->assertSame(['Jim', 'Pam'], $this->matching('template', 'is', $this->template->uuid));
        $this->assertSame(['Jan'], $this->matching('template', 'is_none_of', [$this->template->uuid]));
    }

    #[Test]
    public function it_reads_favourites_partial_contacts_and_profile_pictures(): void
    {
        $this->build();
        $file = File::factory()->create(['account_id' => $this->user->account_id, 'vault_id' => $this->vault->id]);
        $this->contactOn($this->vault, $this->version, 'Pam', ['is_favourite' => true, 'avatar_file_id' => $file->id]);
        $this->contactOn($this->vault, $this->version, 'Bob', ['is_partial' => true]);

        $this->assertSame(['Pam'], $this->matching('favourite', 'is_true'));
        $this->assertSame(['Bob'], $this->matching('partial', 'is_true'));
        $this->assertSame(['Bob'], $this->matching('profile_picture', 'has_no_file'));
    }

    #[Test]
    public function it_reads_last_in_touch_as_monica_records_it(): void
    {
        $this->build();
        $this->contactOn($this->vault, $this->version, 'Holly', ['last_interaction_at' => CarbonImmutable::parse('2026-06-01')]);
        $this->contactOn($this->vault, $this->version, 'Jan', ['last_interaction_at' => CarbonImmutable::parse('2026-12-09')]);
        $this->contactOn($this->vault, $this->version, 'Toby', ['last_interaction_at' => null]);

        $this->assertSame(['Holly'], $this->matching('last_in_touch', 'more_than_ago', ['amount' => 90, 'unit' => 'days']));
        $this->assertSame(['Toby'], $this->matching('last_in_touch', 'never'));
        $this->assertSame(['Jan'], $this->matching('last_in_touch', 'within_the_last', ['amount' => 1, 'unit' => 'weeks']));
    }

    #[Test]
    public function it_reads_last_in_touch_and_the_last_life_event_as_days_west_of_utc(): void
    {
        $this->build('America/New_York');
        $this->contactOn($this->vault, $this->version, 'Maya', [
            'last_interaction_at' => CarbonImmutable::parse('2026-12-09', 'UTC'),
            'last_life_event_at' => CarbonImmutable::parse('2026-12-09', 'UTC'),
        ]);

        $this->assertSame(['Maya'], $this->matching('last_in_touch', 'is_on', '2026-12-09'));
        $this->assertSame([], $this->matching('last_in_touch', 'is_on', '2026-12-08'));
        $this->assertSame(['Maya'], $this->matching('last_life_event', 'is_on', '2026-12-09'));
        $this->assertSame([], $this->matching('last_life_event', 'is_on', '2026-12-08'));
    }

    #[Test]
    public function it_reads_when_a_contact_was_added_in_the_reader_timezone(): void
    {
        $this->build('Asia/Tokyo');
        $this->contactOn($this->vault, $this->version, 'Erin', ['created_at' => CarbonImmutable::parse('2026-12-09 16:00', 'UTC')]);
        $this->contactOn($this->vault, $this->version, 'Gabe', ['created_at' => CarbonImmutable::parse('2026-12-09 14:00', 'UTC')]);

        $this->assertSame(['Erin'], $this->matching('created', 'is_on', '2026-12-10'));
    }

    /** @return list<string> */
    private function matching(string $criterion, string $operator, mixed $value = null): array
    {
        return $this->namesMatching($this->user, $this->vault, [
            'match' => 'all',
            'conditions' => [['criterion' => $criterion, 'operator' => $operator, 'value' => $value]],
        ]);
    }

    private function build(string $timezone = 'UTC'): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-10 12:00', 'UTC'));
        $this->user = User::factory()->create(['timezone' => $timezone]);
        $this->vault = Vault::factory()->create(['account_id' => $this->user->account_id]);
        $this->template = $this->templateFor($this->user, 'Friend');
        $this->version = $this->versionOf($this->template, []);
    }
}
