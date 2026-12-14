<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\AdministratorActionEnum;
use App\Exceptions\TestimonialIsRefused;
use App\Jobs\LogAdministratorAction;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * Confirm that a withdrawn testimonial is off the website, and delete its text, its history and its
 * photo for good. The record keeps the reference and nothing about who wrote it.
 */
class ConfirmTestimonialRemoval
{
    public function __construct(
        private readonly User $administrator,
        private readonly Testimonial $testimonial,
    ) {}

    public function execute(): void
    {
        $this->validate();

        $reference = $this->testimonial->reference;

        $this->testimonial->removePhoto();
        $this->testimonial->delete();

        $this->log($reference);
    }

    private function validate(): void
    {
        if (! $this->administrator->isAdministrator()) {
            throw new ModelNotFoundException;
        }

        if (! $this->testimonial->isInTheRemovalQueue()) {
            throw new TestimonialIsRefused(__('Only a testimonial waiting to be removed from the website can be deleted here.'));
        }
    }

    private function log(string $reference): void
    {
        LogAdministratorAction::dispatch(
            administrator: $this->administrator,
            action: AdministratorActionEnum::TestimonialRemovalConfirmed,
            parameters: ['reference' => $reference],
        );
    }
}
