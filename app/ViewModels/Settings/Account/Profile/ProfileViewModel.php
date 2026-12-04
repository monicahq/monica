<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Settings\Account\Profile;

use App\Helpers\FlagState;
use App\Models\User;
use App\ViewModels\Auth\ConfirmPasswordViewModel;

class ProfileViewModel
{
    public function __construct(
        private readonly User $user,
    ) {}

    /** @return array{first_name: string|null, last_name: string|null, email: string|null} */
    public function details(): array
    {
        return [
            'first_name' => old('first_name', $this->user->first_name),
            'last_name' => old('last_name', $this->user->last_name),
            'email' => old('email', $this->user->email),
        ];
    }

    public function user(): User
    {
        return $this->user;
    }

    /**
     * Whether a subscription is running, which is what the deletion warning has to say will stop.
     */
    public function isSubscribed(): bool
    {
        return $this->user->account->subscription()?->valid() === true;
    }

    public function name(): string
    {
        return $this->user->name;
    }

    public function hasPhoto(): bool
    {
        return $this->user->hasPhoto();
    }

    public function uploadsAreOn(): bool
    {
        return FlagState::isOn('file-upload', $this->user->account);
    }

    public function email(): string
    {
        return $this->user->email;
    }

    public function lastSavedAt(): ?string
    {
        return $this->user->last_saved_at?->diffForHumans();
    }

    public function credentials(): ConfirmPasswordViewModel
    {
        return new ConfirmPasswordViewModel(user: $this->user);
    }
}
