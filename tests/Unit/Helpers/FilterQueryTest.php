<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Enums\FieldTypeEnum;
use App\Helpers\FilterDefinition;
use App\Helpers\FilterQuery;
use App\Helpers\FilterScope;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\Fixtures\Helpers\BuildsVersionedTemplates;
use Tests\TestCase;

final class FilterQueryTest extends TestCase
{
    use BuildsVersionedTemplates;
    use RefreshDatabase;

    #[Test]
    public function it_keeps_the_boundaries_of_nested_groups(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $friend = $this->templateFor($user, 'Friend');
        $family = $this->templateFor($user, 'Family');
        $client = $this->templateFor($user, 'Client');
        $this->contactOn($vault, $this->versionOf($friend, []), 'Jim', ['is_favourite' => true]);
        $this->contactOn($vault, $this->versionOf($family, []), 'Pam', ['is_favourite' => true]);
        $this->contactOn($vault, $this->versionOf($client, []), 'Jan', ['is_favourite' => true]);
        $this->contactOn($vault, $friend->structure->publishedVersion, 'Toby');

        $names = $this->namesMatching($user, $vault, ['match' => 'all', 'conditions' => [
            ['match' => 'any', 'conditions' => [
                ['criterion' => 'template', 'operator' => 'is', 'value' => $friend->uuid],
                ['criterion' => 'template', 'operator' => 'is', 'value' => $family->uuid],
            ]],
            ['criterion' => 'favourite', 'operator' => 'is_true'],
        ]]);

        $this->assertSame(['Jim', 'Pam'], $names);
    }

    #[Test]
    public function it_lists_a_contact_once_however_many_values_match(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $sectionVersion = $this->sectionVersionOf($this->sectionFor($user, 'Career'), [['key' => 'company', 'type' => FieldTypeEnum::Text]]);
        $version = $this->versionOf($this->templateFor($user, 'Friend'), [$sectionVersion]);
        $field = $sectionVersion->fields->first();
        $michael = $this->contactOn($vault, $version, 'Michael');
        $this->valueOf($michael, $field, ['value_string' => 'Dunder Mifflin Scranton']);
        $this->valueOf($michael, $field, ['value_string' => 'Dunder Mifflin Nashua']);

        $names = $this->namesMatching($user, $vault, ['match' => 'any', 'conditions' => [
            $this->fieldCondition($field, 'contains', 'dunder'),
            $this->fieldCondition($field, 'contains', 'mifflin'),
        ]]);

        $this->assertSame(['Michael'], $names);
    }

    #[Test]
    public function it_leaves_out_archived_and_deleted_contacts_and_other_vaults(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $elsewhere = Vault::factory()->create(['account_id' => $user->account_id]);
        $version = $this->versionOf($this->templateFor($user, 'Friend'), []);
        $this->contactOn($vault, $version, 'Jim');
        $this->contactOn($vault, $version, 'Roy', ['is_archived' => true]);
        $this->contactOn($vault, $version, 'Danny')->delete();
        $this->contactOn($elsewhere, $version, 'Karen');

        $this->assertSame(['Jim'], $this->namesMatching($user, $vault, ['match' => 'all', 'conditions' => [
            ['criterion' => 'partial', 'operator' => 'is_false'],
        ]]));
    }

    #[Test]
    public function it_reads_a_group_without_its_incomplete_conditions(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $version = $this->versionOf($this->templateFor($user, 'Friend'), []);
        $this->contactOn($vault, $version, 'Jim', ['is_favourite' => true]);
        $this->contactOn($vault, $version, 'Toby');
        $definition = new FilterDefinition(tree: ['match' => 'any', 'conditions' => [
            ['criterion' => 'favourite', 'operator' => 'is_true'],
            ['criterion' => 'name', 'operator' => null],
        ]], scope: new FilterScope(user: $user, vault: $vault));

        $names = new FilterQuery(definition: $definition)->contacts()->pluck('first_name')->all();

        $this->assertSame(1, $definition->incompleteCount());
        $this->assertSame(['Jim'], $names);
    }

    #[Test]
    public function it_reads_only_the_templates_the_scope_names(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $friend = $this->templateFor($user, 'Friend');
        $this->contactOn($vault, $this->versionOf($friend, []), 'Jim', ['is_favourite' => true]);
        $this->contactOn($vault, $this->versionOf($this->templateFor($user, 'Client'), []), 'Jan', ['is_favourite' => true]);
        $definition = new FilterDefinition(
            tree: ['conditions' => [['criterion' => 'favourite', 'operator' => 'is_true']]],
            scope: new FilterScope(user: $user, vault: $vault, templateUuids: [$friend->uuid]),
        );

        $this->assertSame(['Jim'], new FilterQuery(definition: $definition)->contacts()->pluck('first_name')->all());
    }
}
