<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Enums\FieldTypeEnum;
use App\Enums\VersionStatusEnum;
use App\Helpers\FilterCatalogue;
use App\Helpers\FilterScope;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\Fixtures\Helpers\BuildsVersionedTemplates;
use Tests\TestCase;

final class FilterCatalogueTest extends TestCase
{
    use BuildsVersionedTemplates;
    use RefreshDatabase;

    #[Test]
    public function it_lists_a_shared_field_once_with_every_template_using_it(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $sectionVersion = $this->sectionVersionOf($this->sectionFor($user, 'Personal information'), [['key' => 'birthday', 'label' => 'Birthday', 'type' => FieldTypeEnum::Date]]);
        $friend = $this->templateFor($user, 'Friend');
        $family = $this->templateFor($user, 'Family');
        $this->versionOf($friend, [$sectionVersion]);
        $this->versionOf($family, [$sectionVersion]);

        $fields = new FilterCatalogue(scope: new FilterScope(user: $user, vault: $vault))->fields();

        $this->assertCount(1, $fields);
        $this->assertSame('Birthday', $fields[0]['label']);
        $this->assertSame('Personal information', $fields[0]['section']);
        $this->assertEqualsCanonicalizing([$friend->uuid, $family->uuid], $fields[0]['templates']);
        $this->assertContains('occurs_within_the_next', array_column($fields[0]['operators'], 'id'));
    }

    #[Test]
    public function it_flags_a_field_only_an_older_version_holds_and_leaves_drafts_out(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $section = $this->sectionFor($user, 'Personal information');
        $template = $this->templateFor($user, 'Friend');
        $old = $this->versionOf($template, [$this->sectionVersionOf($section, [['key' => 'fax', 'label' => 'Fax', 'type' => FieldTypeEnum::Phone]])], VersionStatusEnum::Retired);
        $this->contactOn($vault, $old, 'Jim');
        $this->versionOf($template, [$this->sectionVersionOf($section, [['key' => 'email', 'label' => 'Email', 'type' => FieldTypeEnum::Email]], 2)], number: 2);
        $this->versionOf($template, [$this->sectionVersionOf($section, [['key' => 'pager', 'label' => 'Pager', 'type' => FieldTypeEnum::Phone]], 3)], VersionStatusEnum::Draft, 3);

        $fields = new FilterCatalogue(scope: new FilterScope(user: $user, vault: $vault))->fields()->keyBy('label');

        $this->assertSame(['Email', 'Fax'], $fields->keys()->sort()->values()->all());
        $this->assertTrue($fields['Fax']['historical_only']);
        $this->assertFalse($fields['Email']['historical_only']);
    }

    #[Test]
    public function it_leaves_out_layout_fields_and_sensitive_fields_the_caller_may_not_reach(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $this->versionOf($this->templateFor($user, 'Friend'), [$this->sectionVersionOf($this->sectionFor($user, 'Medical'), [
            ['key' => 'title', 'label' => 'Title', 'type' => FieldTypeEnum::Heading],
            ['key' => 'diagnosis', 'label' => 'Diagnosis', 'type' => FieldTypeEnum::Text, 'is_sensitive' => true],
        ])]);

        $reached = new FilterCatalogue(scope: new FilterScope(user: $user, vault: $vault))->fields();
        $withheld = new FilterCatalogue(scope: new FilterScope(user: $user, vault: $vault, reachesSensitiveFields: false))->fields();

        $this->assertSame(['Diagnosis'], $reached->pluck('label')->all());
        $this->assertCount(0, $withheld);
    }

    #[Test]
    public function it_leaves_out_a_field_held_in_a_sensitive_repeater_the_caller_may_not_reach(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $this->versionOf($this->templateFor($user, 'Friend'), [$this->sectionVersionOf($this->sectionFor($user, 'Medical'), [
            ['key' => 'visits', 'label' => 'Visits', 'type' => FieldTypeEnum::Repeater, 'is_repeatable' => true, 'is_sensitive' => true],
            ['key' => 'diagnosis', 'label' => 'Diagnosis', 'type' => FieldTypeEnum::Text, 'parent' => 'visits'],
        ])]);

        $reached = new FilterCatalogue(scope: new FilterScope(user: $user, vault: $vault))->fields();
        $withheld = new FilterCatalogue(scope: new FilterScope(user: $user, vault: $vault, reachesSensitiveFields: false))->fields();

        $this->assertSame(['Diagnosis'], $reached->pluck('label')->all());
        $this->assertCount(0, $withheld);
    }

    #[Test]
    public function it_lists_the_comparisons_of_each_criterion_with_the_value_each_takes(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $criteria = collect(new FilterCatalogue(scope: new FilterScope(user: $user, vault: $vault))->criteria())->keyBy('id');
        $lastInTouch = collect($criteria['last_in_touch']['operators'])->keyBy('id');

        $this->assertSame('duration', $lastInTouch['more_than_ago']['value']);
        $this->assertSame('none', $lastInTouch['never']['value']);
    }
}
