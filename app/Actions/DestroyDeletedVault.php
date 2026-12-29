<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Models\Contact;
use App\Models\ContactMerge;
use App\Models\Entity;
use App\Models\FieldValue;
use App\Models\FieldValueRow;
use App\Models\File;
use App\Models\LifeEvent;
use App\Models\Notification;
use App\Models\ReminderOccurrence;
use App\Models\StructureVersion;
use App\Models\Vault;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * Remove a vault the user already deleted, for good, with everything it held. Its files are let go of
 * rather than removed here, and are swept up once their own grace period is over.
 */
class DestroyDeletedVault
{
    use ReleasesValueListItems;

    private const int CHUNK = 500;

    public function __construct(
        private readonly Vault $vault,
    ) {}

    public function execute(): void
    {
        $this->destroy();
    }

    private function destroy(): void
    {
        DB::transaction(function (): void {
            $isStillDeleted = Vault::onlyTrashed()
                ->whereKey($this->vault->id)
                ->lockForUpdate()
                ->value('id') !== null;

            if (! $isStillDeleted) {
                throw new InvalidArgumentException('This vault is not deleted.');
            }

            $this->letGoOfTheFiles();
            $this->removeTheValues();
            $this->removeTheNotifications();
            $this->giveTheRecordCountsBack();

            $this->vault->forceDelete();
        });
    }

    private function letGoOfTheFiles(): void
    {
        File::query()
            ->where('vault_id', $this->vault->id)
            ->where('reference_count', '>', 0)
            ->update(['reference_count' => 0, 'orphaned_at' => now()]);

        // Removing the vault removes the files still attached to it, before their storage is given back.
        File::query()
            ->where('vault_id', $this->vault->id)
            ->update(['vault_id' => null]);
    }

    private function removeTheValues(): void
    {
        FieldValue::query()
            ->where('vault_id', $this->vault->id)
            ->select('id')
            ->chunkById(self::CHUNK, function (Collection $values): void {
                $this->releaseTheChoicesOf(FieldValue::query()->whereKey($values->modelKeys()));

                FieldValue::query()->whereKey($values->modelKeys())->delete();
            });

        foreach ([Contact::class, Entity::class, LifeEvent::class] as $class) {
            FieldValueRow::query()
                ->where('valuable_type', new $class()->getMorphClass())
                ->whereIn('valuable_id', $class::withTrashed()->where('vault_id', $this->vault->id)->select('id'))
                ->delete();
        }
    }

    private function removeTheNotifications(): void
    {
        Notification::query()
            ->where('notifiable_type', ReminderOccurrence::class)
            ->whereIn('notifiable_id', ReminderOccurrence::query()->where('vault_id', $this->vault->id)->select('id'))
            ->delete();
    }

    private function giveTheRecordCountsBack(): void
    {
        // DestroyVault gave back the contacts and the entities, but not these two.
        $absorbed = ContactMerge::query()
            ->where('vault_id', $this->vault->id)
            ->whereNull('undone_at')
            ->select('merged_contact_id');

        $this->giveBackTheCountOf(LifeEvent::query()->where('vault_id', $this->vault->id));
        $this->giveBackTheCountOf(Contact::onlyTrashed()->whereIn('id', $absorbed));
    }

    /** @param Builder<LifeEvent>|Builder<Contact> $records */
    private function giveBackTheCountOf(Builder $records): void
    {
        $counts = $records
            ->groupBy('structure_version_id')
            ->selectRaw('structure_version_id, count(*) as total')
            ->pluck('total', 'structure_version_id');

        foreach ($counts as $versionId => $total) {
            StructureVersion::query()
                ->whereKey($versionId)
                ->where('record_count', '>=', $total)
                ->decrement('record_count', $total);
        }
    }
}
