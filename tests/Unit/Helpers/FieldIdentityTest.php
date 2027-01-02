<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Enums\FieldTypeEnum;
use App\Enums\VersionStatusEnum;
use App\Helpers\FieldIdentity;
use App\Helpers\FilterScope;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\Fixtures\Helpers\BuildsVersionedTemplates;
use Tests\TestCase;

final class FieldIdentityTest extends TestCase
{
    use BuildsVersionedTemplates;
    use RefreshDatabase;

    #[Test]
    public function it_follows_a_renamed_field_into_every_version_of_its_section(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $template = $this->templateFor($user, 'Friend');
        $section = $this->sectionFor($user, 'Personal information');
        $first = $this->versionOf($template, [$this->sectionVersionOf($section, [['key' => 'birthday', 'label' => 'Birthday', 'type' => FieldTypeEnum::Date]])], VersionStatusEnum::Retired);
        $this->contactOn($vault, $first, 'Jim');
        $second = $this->versionOf($template, [$this->sectionVersionOf($section, [['key' => 'birthday', 'label' => 'Date of birth', 'type' => FieldTypeEnum::Date]], 2)], number: 2);

        $resolved = new FieldIdentity(section: $section->uuid, parent: null, key: 'birthday', type: FieldTypeEnum::Date)
            ->resolveIn(new FilterScope(user: $user, vault: $vault));

        $this->assertCount(2, $resolved['fields']);
        $this->assertEqualsCanonicalizing([$first->id, $second->id], $resolved['versionIds']);
    }

    #[Test]
    public function it_keeps_a_field_of_the_same_label_in_another_section_apart(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $friend = $this->sectionFor($user, 'Personal information');
        $professional = $this->sectionFor($user, 'Professional identity');
        $this->versionOf($this->templateFor($user, 'Friend'), [$this->sectionVersionOf($friend, [['key' => 'birthday', 'label' => 'Birthday', 'type' => FieldTypeEnum::Date]])]);
        $this->versionOf($this->templateFor($user, 'Professional'), [$this->sectionVersionOf($professional, [['key' => 'birthday', 'label' => 'Birthday', 'type' => FieldTypeEnum::Date]])]);

        $resolved = new FieldIdentity(section: $friend->uuid, parent: null, key: 'birthday', type: FieldTypeEnum::Date)
            ->resolveIn(new FilterScope(user: $user, vault: $vault));

        $this->assertCount(1, $resolved['fields']);
    }

    #[Test]
    public function it_treats_a_field_whose_type_changed_as_another_field(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $template = $this->templateFor($user, 'School');
        $section = $this->sectionFor($user, 'School years');
        $old = $this->versionOf($template, [$this->sectionVersionOf($section, [['key' => 'class', 'type' => FieldTypeEnum::Date]])], VersionStatusEnum::Retired);
        $this->contactOn($vault, $old, 'Jim');
        $this->versionOf($template, [$this->sectionVersionOf($section, [['key' => 'class', 'type' => FieldTypeEnum::Text]], 2)], number: 2);

        $resolved = new FieldIdentity(section: $section->uuid, parent: null, key: 'class', type: FieldTypeEnum::Date)
            ->resolveIn(new FilterScope(user: $user, vault: $vault));

        $this->assertSame([$old->id], $resolved['versionIds']);
    }

    #[Test]
    public function it_leaves_out_drafts_and_templates_outside_the_scope(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $section = $this->sectionFor($user, 'Contact information');
        $friend = $this->templateFor($user, 'Friend');
        $client = $this->templateFor($user, 'Client');
        $carried = $this->versionOf($friend, [$this->sectionVersionOf($section, [['key' => 'email', 'type' => FieldTypeEnum::Email]])]);
        $this->versionOf($friend, [$this->sectionVersionOf($section, [['key' => 'email', 'type' => FieldTypeEnum::Email]], 2)], VersionStatusEnum::Draft, 2);
        $this->versionOf($client, [$this->sectionVersionOf($section, [['key' => 'email', 'type' => FieldTypeEnum::Email]], 3)]);

        $resolved = new FieldIdentity(section: $section->uuid, parent: null, key: 'email', type: FieldTypeEnum::Email)
            ->resolveIn(new FilterScope(user: $user, vault: $vault, templateUuids: [$friend->uuid]));

        $this->assertSame([$carried->id], $resolved['versionIds']);
    }

    #[Test]
    public function it_names_a_field_inside_a_repeater_by_its_parent(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $section = $this->sectionFor($user, 'Career');
        $sectionVersion = $this->sectionVersionOf($section, [
            ['key' => 'jobs', 'type' => FieldTypeEnum::Repeater, 'is_repeatable' => true],
            ['key' => 'company', 'type' => FieldTypeEnum::Text, 'parent' => 'jobs'],
        ]);
        $company = $sectionVersion->fields->firstWhere('key', 'company');
        $this->versionOf($this->templateFor($user, 'Professional'), [$sectionVersion]);

        $identity = FieldIdentity::of($company);
        $resolved = $identity->resolveIn(new FilterScope(user: $user, vault: $vault));

        $this->assertSame(['section' => $section->uuid, 'parent' => 'jobs', 'key' => 'company', 'type' => 'text'], $identity->toArray());
        $this->assertTrue($company->is($resolved['fields']->first()));
        $this->assertNull(new FieldIdentity(section: $section->uuid, parent: null, key: 'company', type: FieldTypeEnum::Text)
            ->resolveIn(new FilterScope(user: $user, vault: $vault))['fields']->first());
    }

    #[Test]
    public function it_reads_an_identity_out_of_a_definition_and_refuses_what_is_not_one(): void
    {
        $identity = FieldIdentity::fromArray(['section' => 'abc', 'parent' => null, 'key' => 'birthday', 'type' => 'date']);

        $this->assertSame('abc::birthday:date', $identity?->name());
        $this->assertNull(FieldIdentity::fromArray(['section' => 'abc', 'key' => 'birthday', 'type' => 'beets']));
        $this->assertNull(FieldIdentity::fromArray('birthday'));
    }
}
