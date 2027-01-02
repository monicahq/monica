<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Enums\FieldTypeEnum;
use App\Helpers\FieldIdentity;
use App\Helpers\FilterDefinition;
use App\Helpers\FilterScope;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\Fixtures\Helpers\BuildsVersionedTemplates;
use Tests\TestCase;

final class FilterDefinitionTest extends TestCase
{
    use BuildsVersionedTemplates;
    use RefreshDatabase;

    #[Test]
    public function it_accepts_a_complete_definition(): void
    {
        $definition = $this->read(['match' => 'all', 'conditions' => [
            ['criterion' => 'favourite', 'operator' => 'is_true'],
            ['match' => 'any', 'conditions' => [['criterion' => 'name', 'operator' => 'contains', 'value' => 'Scott']]],
        ]]);

        $this->assertSame([], $definition->issues());
        $this->assertTrue($definition->isSavable());
        $this->assertSame(2, $definition->conditionCount());
    }

    #[Test]
    public function it_calls_a_condition_still_being_written_incomplete(): void
    {
        $definition = $this->read(['match' => 'all', 'conditions' => [
            ['criterion' => null],
            ['criterion' => 'name', 'operator' => null],
            ['criterion' => 'name', 'operator' => 'is', 'value' => '  '],
            ['criterion' => 'field', 'operator' => 'is', 'fields' => []],
            ['match' => 'any', 'conditions' => []],
        ]]);

        $this->assertSame([[0], [1], [2], [3], [4]], array_column($definition->issues(), 'path'));
        $this->assertSame(['incomplete'], array_values(array_unique(array_column($definition->issues(), 'kind'))));
        $this->assertFalse($definition->isOnHold());
        $this->assertSame(5, $definition->incompleteCount());
        $this->assertFalse($definition->isSavable());
    }

    #[Test]
    public function it_rejects_a_name_with_no_searchable_words(): void
    {
        foreach (['contains', 'does_not_contain', 'is'] as $operator) {
            $definition = $this->read(['conditions' => [['criterion' => 'name', 'operator' => $operator, 'value' => '-']]]);
            $this->assertTrue($definition->isOnHold());
            $this->assertFalse($definition->isSavable());
        }
    }

    #[Test]
    public function it_calls_what_cannot_be_evaluated_invalid(): void
    {
        $definition = $this->read(['match' => 'all', 'conditions' => [
            ['criterion' => 'beets'],
            ['criterion' => 'name', 'operator' => 'is_true'],
            ['criterion' => 'created', 'operator' => 'is_on', 'value' => '2026-02-30'],
            ['criterion' => 'last_in_touch', 'operator' => 'within_the_last', 'value' => ['amount' => 3, 'unit' => 'fortnights']],
            ['criterion' => 'template', 'operator' => 'is', 'value' => 'a-template-that-was-deleted'],
        ]]);

        $this->assertSame([[0], [1], [2], [3], [4]], array_column($definition->issues(), 'path'));
        $this->assertSame(['invalid'], array_values(array_unique(array_column($definition->issues(), 'kind'))));
        $this->assertTrue($definition->isOnHold());
    }

    #[Test]
    public function it_refuses_a_tree_deeper_than_five_levels(): void
    {
        $tree = ['criterion' => 'favourite', 'operator' => 'is_true'];

        foreach (range(1, 6) as $level) {
            $tree = ['match' => 'all', 'conditions' => [$tree]];
        }

        $definition = $this->read($tree);

        $this->assertSame([[0, 0, 0, 0, 0]], array_column($definition->issues(), 'path'));
        $this->assertTrue($definition->isOnHold());
    }

    #[Test]
    public function it_refuses_more_conditions_than_a_list_can_hold(): void
    {
        $conditions = array_fill(0, FilterDefinition::MAXIMUM_CONDITIONS + 1, ['criterion' => 'favourite', 'operator' => 'is_true']);

        $this->assertTrue($this->read(['match' => 'all', 'conditions' => $conditions])->isOnHold());
    }

    #[Test]
    public function it_refuses_a_sensitive_field_to_a_caller_who_may_not_reach_it(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $section = $this->sectionFor($user, 'Medical');
        $sectionVersion = $this->sectionVersionOf($section, [['key' => 'diagnosis', 'type' => FieldTypeEnum::Text, 'is_sensitive' => true]]);
        $this->versionOf($this->templateFor($user, 'Friend'), [$sectionVersion]);
        $tree = ['match' => 'all', 'conditions' => [$this->fieldCondition($sectionVersion->fields->first(), 'contains', 'flu')]];

        $this->assertTrue(new FilterDefinition(tree: $tree, scope: new FilterScope(user: $user, vault: $vault, reachesSensitiveFields: false))->isOnHold());
        $this->assertSame([], new FilterDefinition(tree: $tree, scope: new FilterScope(user: $user, vault: $vault))->issues());
    }

    #[Test]
    public function it_refuses_a_field_held_in_a_sensitive_repeater_to_a_caller_who_may_not_reach_it(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $sectionVersion = $this->sectionVersionOf($this->sectionFor($user, 'Medical'), [
            ['key' => 'visits', 'type' => FieldTypeEnum::Repeater, 'is_repeatable' => true, 'is_sensitive' => true],
            ['key' => 'diagnosis', 'type' => FieldTypeEnum::Text, 'parent' => 'visits'],
        ]);
        $tree = ['match' => 'all', 'conditions' => [$this->fieldCondition($sectionVersion->fields->firstWhere('key', 'diagnosis'), 'contains', 'flu')]];
        $scope = new FilterScope(user: $user, vault: $vault, reachesSensitiveFields: false);
        $refusal = 'This condition reads a sensitive field, which this connection may not reach.';

        $this->assertContains($refusal, array_column(new FilterDefinition(tree: $tree, scope: $scope)->issues(), 'reason'));

        $this->versionOf($this->templateFor($user, 'Friend'), [$sectionVersion]);
        $scope = new FilterScope(user: $user, vault: $vault, reachesSensitiveFields: false);

        $this->assertContains($refusal, array_column(new FilterDefinition(tree: $tree, scope: $scope)->issues(), 'reason'));
        $this->assertSame([], new FilterDefinition(tree: $tree, scope: new FilterScope(user: $user, vault: $vault))->issues());
    }

    #[Test]
    public function it_refuses_one_comparison_over_fields_holding_different_kinds_of_value(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $sectionVersion = $this->sectionVersionOf($this->sectionFor($user, 'Personal'), [
            ['key' => 'birthday', 'type' => FieldTypeEnum::Date],
            ['key' => 'nickname', 'type' => FieldTypeEnum::Text],
        ]);
        $this->versionOf($this->templateFor($user, 'Friend'), [$sectionVersion]);
        $fields = $sectionVersion->fields->map(fn ($field): array => FieldIdentity::of($field)->toArray())->all();
        $scope = new FilterScope(user: $user, vault: $vault);

        $comparing = new FilterDefinition(tree: ['conditions' => [['criterion' => 'field', 'operator' => 'contains', 'value' => 'x', 'fields' => $fields]]], scope: $scope);
        $presence = new FilterDefinition(tree: ['conditions' => [['criterion' => 'field', 'operator' => 'is_empty', 'fields' => $fields]]], scope: $scope);

        $this->assertTrue($comparing->isOnHold());
        $this->assertSame([], $presence->issues());
    }

    /** @param  array<string, mixed>  $tree */
    private function read(array $tree): FilterDefinition
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        return new FilterDefinition(tree: $tree, scope: new FilterScope(user: $user, vault: $vault));
    }
}
