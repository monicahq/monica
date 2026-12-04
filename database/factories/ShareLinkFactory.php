<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Database\Factories;

use App\Models\Contact;
use App\Models\ShareLink;
use App\Models\Vault;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Override;

/** @extends Factory<ShareLink> */
class ShareLinkFactory extends Factory
{
    protected $model = ShareLink::class;

    /** @return array<string, mixed> */
    #[Override]
    public function definition(): array
    {
        return [
            'shareable_type' => Contact::class,
            'shareable_id' => Contact::factory(),
            'account_id' => fn (array $attributes): int => Contact::query()->findOrFail($attributes['shareable_id'])->account_id,
            'vault_id' => fn (array $attributes): int => Contact::query()->findOrFail($attributes['shareable_id'])->vault_id,
            'token' => hash('sha256', Str::random(ShareLink::TOKEN_LENGTH)),
            'label' => 'For the family',
            'recipient_hint' => 'Pam Beesly',
            'password_hash' => null,
            'expires_at' => null,
            'revoked_at' => null,
            'includes_files' => false,
            'includes_life_events' => false,
            'includes_life_event_narrative' => false,
            'includes_day_narrative' => false,
            'includes_relationships' => false,
            'includes_groups' => false,
            'includes_sensitive_fields' => false,
            'included_section_ids' => fn (array $attributes): array => $attributes['shareable_type'] === Contact::class
                ? Contact::query()->findOrFail($attributes['shareable_id'])->structureVersion?->assembly->pluck('sectionVersion.section_id')->unique()->values()->all() ?? []
                : [],
            'excluded_life_event_ids' => [],
            'view_count' => 0,
            'last_viewed_at' => null,
            'created_by_user_id' => null,
        ];
    }

    public function forVault(?Vault $vault = null): static
    {
        return $this->state(function (array $attributes) use ($vault): array {
            $vault ??= Vault::factory()->create();

            return [
                'shareable_type' => Vault::class,
                'shareable_id' => $vault->id,
                'account_id' => $vault->account_id,
                'vault_id' => $vault->id,
            ];
        });
    }

    public function withPassword(string $password = 'bears beets battlestar'): static
    {
        return $this->state(fn (array $attributes): array => [
            'password_hash' => Hash::make($password),
        ]);
    }

    public function expired(): static
    {
        return $this->state(fn (array $attributes): array => [
            'expires_at' => now()->subDay(),
        ]);
    }

    public function revoked(): static
    {
        return $this->state(fn (array $attributes): array => [
            'revoked_at' => now()->subHour(),
        ]);
    }
}
