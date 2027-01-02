<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Resources;

use App\Enums\DashboardSectionEnum;
use App\Enums\GettingStartedStepEnum;
use App\Helpers\FlagState;
use App\Models\GettingStartedCompletion;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Override;

/** @mixin User */
class UserResource extends JsonResource
{
    /** @return array<string, mixed> */
    #[Override]
    public function toArray(Request $request): array
    {
        return [
            'type' => 'user',
            'id' => (string) $this->id,
            'attributes' => [
                'first_name' => $this->first_name,
                'last_name' => $this->last_name,
                'email' => $this->email,
                'email_verified' => $this->email_verified_at !== null,
                'locale' => $this->locale,
                'timezone' => $this->timezone,
                'time_format' => $this->time_format->value,
                'date_format' => $this->date_format?->value,
                'name_order' => $this->name_order->value,
                'number_format' => $this->number_format?->value,
                'contact_list_grouping' => $this->contact_list_grouping,
                'contact_list_sort' => $this->contact_list_sort,
                'contact_list_direction' => $this->contact_list_direction,
                'dashboard_expanded_sections' => array_map(fn (DashboardSectionEnum $section): string => $section->value, $this->expandedDashboardSections()),
                'uses_readable_addresses' => $this->uses_readable_addresses,
                'uses_gravatar' => $this->uses_gravatar,
                'shows_vault_list' => $this->shows_vault_list,
                'shows_getting_started_guide' => $this->shows_getting_started_guide,
                'is_getting_started_guide_minimized' => $this->is_getting_started_guide_minimized,
                'getting_started_steps' => $this->gettingStartedSteps(),
                'welcomed_at' => $this->welcomed_at?->timestamp,
                'full_access_offer_dismissed_at' => $this->full_access_offer_dismissed_at?->timestamp,
                'has_photo' => $this->hasPhoto(),
                'has_password' => $this->password !== null,
                'uploads_available' => FlagState::isOn('file-upload', $this->account),
                'has_subscription' => $this->account->subscription()?->valid() === true,
                'created_at' => $this->created_at->timestamp,
                'updated_at' => $this->updated_at?->timestamp,
            ],
            'links' => [
                'self' => route('api.v1.me'),
                'photo' => $this->hasPhoto() ? route('api.v1.me.photo.show', ['size' => User::PHOTO_SIZE]) : null,
            ],
        ];
    }

    /** @return array<string, int|null> */
    private function gettingStartedSteps(): array
    {
        $completedAt = $this->gettingStartedCompletions->mapWithKeys(fn (GettingStartedCompletion $completion): array => [
            $completion->step->value => $completion->completed_at->timestamp,
        ]);

        $steps = [];

        foreach (GettingStartedStepEnum::cases() as $step) {
            $steps[$step->value] = $completedAt->get($step->value);
        }

        return $steps;
    }
}
