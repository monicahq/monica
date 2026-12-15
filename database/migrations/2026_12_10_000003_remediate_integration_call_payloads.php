<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/*
 * The MCP history kept every argument and every answer, masked by key name. An audit trail keeps
 * identifiers only, so the history written before is brought to the rule new entries follow:
 * arguments reduced to the allowlist, answers and free text error messages erased. The allowlist is
 * copied here rather than read from IntegrationPayload, which will change after this has run.
 */
return new class extends Migration
{
    private const array KEPT_KEYS = [
        'page', 'per_page', 'vault', 'contact', 'contact_id', 'other_contact', 'possession', 'possession_type',
        'possession_condition', 'possession_tag', 'group', 'group_id', 'template', 'template_change', 'version',
        'support_request', 'life_event', 'life_event_type', 'life_event_category', 'life_event_category_id',
        'location', 'location_id', 'list', 'item', 'column', 'folder', 'folder_id', 'section', 'section_id',
        'page_id', 'value_list', 'value_list_id', 'value_list_item', 'relationship', 'relationship_type',
        'relationship_category', 'relationship_category_id', 'entity', 'entity_type', 'entity_type_id',
        'reminder', 'occurrence', 'field', 'structure_version_id', 'transaction', 'transaction_id', 'stay',
        'valuation', 'loan', 'insurance_record', 'maintenance_record', 'log', 'email_sent', 'report', 'type_id',
    ];

    public function up(): void
    {
        DB::table('integration_calls')
            ->where(fn ($query) => $query->whereNotNull('parameters')->orWhereNotNull('response')->orWhereNotNull('error_message'))
            ->orderBy('id')
            ->chunkById(500, function ($calls): void {
                foreach ($calls as $call) {
                    DB::table('integration_calls')->where('id', $call->id)->update([
                        'parameters' => $this->keptParameters($call->parameters),
                        'parameters_truncated' => false,
                        'response' => null,
                        'response_truncated' => false,
                        'error_message' => null,
                    ]);
                }
            });
    }

    private function keptParameters(?string $parameters): ?string
    {
        $decoded = $parameters === null ? null : json_decode($parameters, true);

        if (! is_array($decoded)) {
            return null;
        }

        $kept = [];

        foreach (self::KEPT_KEYS as $key) {
            $value = $decoded[$key] ?? null;

            if (is_int($value) || is_bool($value) || (is_string($value) && preg_match('/^(\d{1,20}|[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}|[0-7][0-9A-HJKMNP-TV-Za-hjkmnp-tv-z]{25})$/', $value) === 1)) {
                $kept[$key] = $value;
            }
        }

        return $kept === [] ? null : (string) json_encode($kept, JSON_UNESCAPED_SLASHES);
    }
};
