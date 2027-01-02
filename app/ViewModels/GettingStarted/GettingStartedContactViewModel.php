<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\GettingStarted;

use App\Enums\GettingStartedStepEnum;
use App\Models\Contact;
use App\Models\User;
use App\Models\Vault;

class GettingStartedContactViewModel
{
    public const int CONTACT_LIMIT = 10;

    public function __construct(
        private readonly User $user,
        private readonly Vault $vault,
        private readonly GettingStartedStepEnum $step,
        private readonly string $query = '',
    ) {}

    public function user(): User
    {
        return $this->user;
    }

    public function vault(): Vault
    {
        return $this->vault;
    }

    public function title(): string
    {
        return $this->step === GettingStartedStepEnum::FirstRelationship
            ? __('Whose relationship do you want to add?')
            : __('Who is this reminder about?');
    }

    public function query(): string
    {
        return $this->query;
    }

    public function searchUrl(): string
    {
        return route('gettingStarted.steps.show', ['step' => $this->step, 'vault' => $this->vault]);
    }

    public function newContactUrl(): string
    {
        return route('contacts.new', ['vault' => $this->vault, 'getting_started_step' => $this->step->value]);
    }

    /**
     * The contacts the step can be about, the one standing for the user first. An archived contact
     * is left out, since nothing about them would be reminded.
     *
     * @return list<array{name: string, isMe: bool, url: string}>
     */
    public function contacts(): array
    {
        $route = $this->step === GettingStartedStepEnum::FirstRelationship
            ? 'contacts.relationships.new'
            : 'contacts.reminders.new';

        return Contact::query()
            ->where('vault_id', $this->vault->id)
            ->where('is_archived', false)
            ->matchingSearch($this->query, $this->user->locale)
            ->orderByDesc('is_me')
            ->orderBy('sort_key')
            ->limit(self::CONTACT_LIMIT)
            ->get()
            ->map(fn (Contact $contact): array => [
                'name' => $contact->name,
                'isMe' => $contact->is_me,
                'url' => route($route, ['vault' => $this->vault, 'contact' => $contact]),
            ])
            ->values()
            ->all();
    }

    public function noContactsLine(): string
    {
        return __('Nobody in this vault matches “:query”.', ['query' => $this->query]);
    }
}
