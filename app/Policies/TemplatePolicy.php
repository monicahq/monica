<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Policies;

use App\Enums\StructureAppliesToEnum;
use App\Models\Contact;
use App\Models\Entity;
use App\Models\Template;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TemplatePolicy
{
    /**
     * Whether the template may be deleted.
     *
     * One a record still renders with stays, since that record is drawn with it.
     * So does one a record in the trash of a vault would come back to.
     * The last contact template stays too: a new vault starts its owner's contact
     * from one, so without it no vault could be created again.
     */
    public function delete(User $user, Template $template): Response
    {
        if ((int) $template->versions()->sum('record_count') > 0) {
            return Response::deny(__('The template still renders records and stays.'));
        }

        if ($this->isUsedInATrash($template)) {
            return Response::deny(__('The template still renders records and stays.'));
        }

        if ($template->structure?->applies_to !== StructureAppliesToEnum::Contact) {
            return Response::allow();
        }

        if (Template::startingPointFor(accountId: $template->account_id, appliesTo: StructureAppliesToEnum::Contact, exceptTemplateId: $template->id) === null) {
            return Response::deny(__('This is the last template for contacts, and a new vault needs one, so it stays.'));
        }

        return Response::allow();
    }

    private function isUsedInATrash(Template $template): bool
    {
        $versions = $template->versions()->select('structure_versions.id');

        return Contact::onlyTrashed()->where('deleted_with_vault', false)->whereIn('structure_version_id', $versions)->exists()
            || Entity::onlyTrashed()->where('deleted_with_vault', false)->whereIn('structure_version_id', $versions)->exists();
    }
}
