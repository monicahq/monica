<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Policies;

use App\Helpers\AccountUsage;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ContactPolicy
{
    public function create(User $user): Response
    {
        $limit = $user->account->contactLimit();

        if ($limit === null) {
            return Response::allow();
        }

        if (AccountUsage::for($user->account)->contactCount() < $limit) {
            return Response::allow();
        }

        return Response::deny(trans_choice('The free plan holds :count contact across every vault, and this account already has it. Full access lifts the ceiling.|The free plan holds :count contacts across every vault, and this account already has them. Full access lifts the ceiling.', $limit));
    }

    public function delete(User $user, Contact $contact): Response
    {
        if ($contact->is_me) {
            return Response::deny(__('This is the contact that represents you, and it stays. Everything on the record is written from its point of view.'));
        }

        return Response::allow();
    }

    public function recordAbsence(User $user, Contact $contact): Response
    {
        if ($contact->is_me) {
            return Response::deny(__('This is the contact that represents you, so you were there.'));
        }

        return Response::allow();
    }

    public function markAsDeceased(User $user, Contact $contact): Response
    {
        if ($contact->is_me) {
            return Response::deny(__('This is the contact that represents you.'));
        }

        if ($contact->is_deceased) {
            return Response::deny(__(':name is already marked as deceased.', ['name' => $contact->name]));
        }

        return Response::allow();
    }

    public function keepInTouch(User $user, Contact $contact): Response
    {
        if ($contact->is_me) {
            return Response::deny(__('This is the contact that represents you, so there is nobody to reconnect with.'));
        }

        if ($contact->is_archived) {
            return Response::deny(__(':name is archived, so Monica does not suggest reconnecting with them.', ['name' => $contact->name]));
        }

        if ($contact->is_partial) {
            return Response::deny(__(':name is a partial contact. Fill them in first to keep in touch with them.', ['name' => $contact->name]));
        }

        if ($contact->is_deceased) {
            return Response::deny(__(':name is marked as deceased, so Keep in touch is paused. Their setting is kept.', ['name' => $contact->name]));
        }

        if ($contact->trashed()) {
            return Response::deny(__(':name is in the trash.', ['name' => $contact->name]));
        }

        return Response::allow();
    }

    public function demote(User $user, Contact $contact): Response
    {
        if ($contact->is_me) {
            return Response::deny(__('This is the contact that represents you, and it stays a full contact.'));
        }

        if ($contact->is_archived) {
            return Response::deny(__(':name is archived, so they cannot become a partial contact.', ['name' => $contact->name]));
        }

        return Response::allow();
    }
}
