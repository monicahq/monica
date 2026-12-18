<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Vaults;

use App\Helpers\AccountUsage;
use App\Helpers\ContactAvatar;
use App\Models\Contact;
use App\Models\User;
use App\Models\Vault;

class VaultsViewModel
{
    public function __construct(
        private readonly User $user,
    ) {}

    public function title(): string
    {
        return __('Your vaults');
    }

    public function createUrl(): string
    {
        return route('vaults.new');
    }

    /**
     * What the free offer allows, said only when the account is at it. The control stays on the
     * screen and says why, rather than disappearing and leaving nothing to understand.
     */
    public function ceilingMessage(): ?string
    {
        $response = $this->user->inspect('create', Vault::class);

        return $response->denied() ? (string) $response->message() : null;
    }

    /**
     * @return array<int, array{name: string, initial: string, colour: string, tint: string, visitLine: string, faces: array<int, array{name: string, avatarUrl: string|null}>, moreFaces: string|null, openTaskCount: int, dateCount: int, isDefault: bool, url: string}>
     */
    public function vaults(): array
    {
        $vaults = Vault::query()
            ->where('account_id', $this->user->account_id)
            ->withCardValues($this->user)
            ->orderedByRecentVisit()
            ->get();

        AccountUsage::for($this->user->account)->setVaultCount($vaults->count());

        return $vaults
            ->each(fn (Vault $vault) => $vault->setRelation('account', $this->user->account))
            ->map(fn (Vault $vault): array => [
                'name' => $vault->name,
                'initial' => mb_strtoupper((string) grapheme_substr($vault->name, 0, 1)),
                'colour' => $vault->colour,
                'tint' => "color-mix(in srgb, {$vault->colour} 12%, var(--canvas))",
                'visitLine' => $this->visitLine($vault),
                'faces' => $this->faces($vault),
                'moreFaces' => $this->moreFaces($vault),
                'openTaskCount' => $this->openTaskCount(),
                'dateCount' => $this->dateCount($vault),
                'isDefault' => $vault->is_default,
                'url' => route('vaults.show', $vault),
            ])
            ->all();
    }

    private function visitLine(Vault $vault): string
    {
        if ($vault->last_visited_at === null) {
            return __('Not opened yet');
        }

        return __('Opened :when', [
            'when' => $vault->last_visited_at->setTimezone($this->user->timezone)->diffForHumans(),
        ]);
    }

    /** @return array<int, array{name: string, avatarUrl: string|null}> */
    private function faces(Vault $vault): array
    {
        return $vault->faces
            ->map(fn (Contact $contact): array => [
                'name' => $contact->name,
                'avatarUrl' => ContactAvatar::webUrl($contact, $vault),
            ])
            ->all();
    }

    private function moreFaces(Vault $vault): ?string
    {
        $remaining = $vault->contact_count - Vault::FACES_SHOWN;

        if ($remaining <= 0) {
            return null;
        }

        return trans_choice('[0,*]and :count more', $remaining);
    }

    /**
     * Always none, because nothing in the application writes a task down yet. The cell stays on the
     * card so the two counts read as a pair, and it tells the truth the day tasks arrive.
     */
    private function openTaskCount(): int
    {
        return 0;
    }

    /**
     * What the vault has to be told about before the month is out. Anything actionable and still
     * undealt with counts, overdue included, which is the set the reminders screen calls upcoming.
     */
    private function dateCount(Vault $vault): int
    {
        return (int) $vault->upcoming_reminder_count;
    }

    public function user(): User
    {
        return $this->user;
    }
}
