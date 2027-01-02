<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\UserActionEnum;
use App\Exceptions\ProofCodeIsNotValid;
use App\Jobs\LogUserAction;
use App\Models\NotificationChannel;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Hash;

/**
 * Take the code back and, if it is the one that was sent, mark the destination
 * as the account's own.
 *
 * Each of the three ways a code can fail is said separately, because "wrong",
 * "too late" and "too many tries" ask for three different things from whoever
 * is reading. Wrong guesses are counted, and past the limit the code is spent
 * whether or not the next guess would have been right.
 */
class ConfirmChannelProofCode
{
    public function __construct(
        private readonly User $user,
        private readonly NotificationChannel $channel,
        private readonly string $code,
    ) {}

    public function execute(): NotificationChannel
    {
        if ($this->channel->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This channel is in another account.');
        }

        if ($this->channel->proof_code_hash === null) {
            throw new ProofCodeIsNotValid('No code has been sent to this destination.');
        }

        if ($this->channel->proof_attempts >= (int) config('monica.notification_proof_maximum_attempts')) {
            throw new ProofCodeIsNotValid('This code has been tried too many times. Ask for another one.');
        }

        if ($this->channel->proof_expires_at !== null && $this->channel->proof_expires_at->isPast()) {
            throw new ProofCodeIsNotValid('This code has expired. Ask for another one.');
        }

        if (! Hash::check($this->code, $this->channel->proof_code_hash)) {
            $this->channel->proof_attempts++;
            $this->channel->save();

            throw new ProofCodeIsNotValid('That is not the code we sent.');
        }

        $this->prove();
        $this->log();

        return $this->channel;
    }

    private function prove(): void
    {
        // The number may have changed since the channel was read, and this code says nothing about the new one.
        $proven = NotificationChannel::query()
            ->whereKey($this->channel->id)
            ->where('proof_code_hash', $this->channel->proof_code_hash)
            ->where('destination', $this->channel->destination)
            ->update([
                'proven_at' => now(),
                'proof_code_hash' => null,
                'proof_expires_at' => null,
                'proof_attempts' => 0,
            ]);

        if ($proven === 0) {
            throw new ProofCodeIsNotValid('That is not the code we sent.');
        }

        $this->channel->refresh();
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::NotificationChannelProven,
            parameters: ['name' => __($this->channel->channel->label())],
            loggable: $this->channel,
        );
    }
}
