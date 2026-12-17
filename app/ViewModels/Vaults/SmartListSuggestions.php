<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Vaults;

use App\Helpers\FlagState;
use App\Models\Vault;

/**
 * The lists offered to start from when a vault holds none. A suggestion that reads a template field
 * leaves the field to choose, since no field name is assumed: it cannot be saved until one is chosen.
 */
class SmartListSuggestions
{
    public function __construct(
        private readonly Vault $vault,
    ) {}

    /** @return list<array{id: string, name: string, description: string, url: string}> */
    public function all(): array
    {
        return array_map(fn (string $id): array => [
            'id' => $id,
            'name' => $this->definitions()[$id]['name'],
            'description' => $this->definitions()[$id]['description'],
            'url' => route('smartLists.new', ['vault' => $this->vault, 'suggestion' => $id]),
        ], array_keys($this->definitions()));
    }

    /** @return array{name: string, description: string, icon: string, tree: array<string, mixed>}|null */
    public function find(string $id): ?array
    {
        return $this->definitions()[$id] ?? null;
    }

    /** @return array<string, array{name: string, description: string, icon: string, tree: array<string, mixed>}> */
    private function definitions(): array
    {
        $suggestions = [
            'upcoming-birthdays' => [
                'name' => __('Upcoming birthdays'),
                'description' => __('Everybody whose birthday comes round in the next 30 days. Choose the date field that holds it.'),
                'icon' => 'gift',
                'tree' => $this->one(['criterion' => 'field', 'operator' => 'occurs_within_the_next', 'value' => ['amount' => 30, 'unit' => 'days'], 'fields' => []]),
            ],
            'reconnect' => [
                'name' => __('People to reconnect with'),
                'description' => __('Everybody you have not been in touch with for three months.'),
                'icon' => 'clock',
                'tree' => $this->one(['criterion' => 'last_in_touch', 'operator' => 'more_than_ago', 'value' => ['amount' => 3, 'unit' => 'months']]),
            ],
            'recently-added' => [
                'name' => __('Recently added'),
                'description' => __('Everybody added in the last 30 days.'),
                'icon' => 'star',
                'tree' => $this->one(['criterion' => 'created', 'operator' => 'within_the_last', 'value' => ['amount' => 30, 'unit' => 'days']]),
            ],
            'never-in-touch' => [
                'name' => __('Never in touch'),
                'description' => __('Everybody no life event has brought you together with yet.'),
                'icon' => 'people',
                'tree' => $this->one(['criterion' => 'last_in_touch', 'operator' => 'never']),
            ],
            'incomplete' => [
                'name' => __('Only a name'),
                'description' => __('Everybody mentioned in a relationship and never filled in.'),
                'icon' => 'info',
                'tree' => $this->one(['criterion' => 'partial', 'operator' => 'is_true']),
            ],
            'without-group' => [
                'name' => __('In no group'),
                'description' => __('Everybody who belongs to no group.'),
                'icon' => 'organization',
                'tree' => $this->one(['criterion' => 'group', 'operator' => 'has_none']),
            ],
            'without-category' => [
                'name' => __('Without a category'),
                'description' => __('Everybody who holds no contact category.'),
                'icon' => 'tag',
                'tree' => $this->one(['criterion' => 'category', 'operator' => 'has_none']),
            ],
        ];

        if (! FlagState::isOn('groups', $this->vault->account)) {
            unset($suggestions['without-group']);
        }

        return $suggestions;
    }

    /**
     * @param  array<string, mixed>  $condition
     * @return array<string, mixed>
     */
    private function one(array $condition): array
    {
        return ['match' => 'all', 'conditions' => [$condition]];
    }
}
