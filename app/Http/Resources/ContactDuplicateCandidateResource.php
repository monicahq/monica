<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Resources;

use App\Models\ContactDuplicateCandidate;
use App\Models\Field;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Override;

/** @mixin ContactDuplicateCandidate */
class ContactDuplicateCandidateResource extends JsonResource
{
    /** @param list<string> $hiddenFieldKeys */
    public function __construct(
        ContactDuplicateCandidate $candidate,
        private readonly array $hiddenFieldKeys,
    ) {
        parent::__construct($candidate);
    }

    /** @return list<string> */
    public static function fieldKeysHiddenFrom(User $user): array
    {
        if ($user->reachesSensitiveFields()) {
            return [];
        }

        return Field::query()
            ->where('account_id', $user->account_id)
            ->withSensitiveValues()
            ->distinct()
            ->pluck('key')
            ->values()
            ->all();
    }

    /** @return array<string, mixed> */
    #[Override]
    public function toArray(Request $request): array
    {
        return [
            'type' => 'contact_duplicate_candidate',
            'id' => (string) $this->id,
            'attributes' => [
                'contact_id' => $this->contact->uuid,
                'other_contact_id' => $this->otherContact->uuid,
                'contact_name' => $this->contact->name,
                'other_contact_name' => $this->otherContact->name,
                'score' => $this->score,
                'reasons' => array_map($this->reason(...), $this->reasons),
                'dismissed_at' => $this->dismissed_at?->timestamp,
                'computed_at' => $this->computed_at->timestamp,
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $reason
     * @return array<string, mixed>
     */
    private function reason(array $reason): array
    {
        if (! in_array($reason['field_key'] ?? null, $this->hiddenFieldKeys, true)) {
            return $reason;
        }

        return [...$reason, 'value' => null];
    }
}
