<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // Each batch commits independently on databases that support transactional migrations.
    public $withinTransaction = false;

    public function up(): void
    {
        $lastId = 0;

        do {
            $lastId = DB::transaction(function () use ($lastId): ?int {
                $values = DB::table('field_values')
                    ->where('id', '>', $lastId)
                    ->where(function ($query): void {
                        $query->whereNotNull('value_string')
                            ->orWhereNotNull('value_text')
                            ->orWhereNotNull('value_json');
                    })
                    ->orderBy('id')
                    ->limit(150)
                    ->lockForUpdate()
                    ->get(['id', 'value_string', 'value_text', 'value_json']);

                if ($values->isEmpty()) {
                    return null;
                }

                $ids = [];
                $text = [];
                $parts = [];

                foreach ($values as $value) {
                    $ids[] = $value->id;
                    array_push($text, $value->id, $this->folded($value->value_string ?? $value->value_text));
                    array_push($parts, $value->id, $this->foldedParts($value->value_json));
                }

                $cases = 'case id'.str_repeat(' when ? then ?', count($ids)).' end';
                $jsonCases = DB::connection()->getDriverName() === 'pgsql' ? "cast(($cases) as json)" : $cases;
                $placeholders = implode(', ', array_fill(0, count($ids), '?'));

                DB::update(
                    "update field_values set value_folded = $cases, value_parts_folded = $jsonCases where id in ($placeholders)",
                    [...$text, ...$parts, ...$ids],
                );

                return (int) $values->last()->id;
            });
        } while ($lastId !== null);
    }

    private function folded(?string $text): ?string
    {
        return $text === null ? null : mb_strtolower($text);
    }

    private function foldedParts(?string $json): ?string
    {
        if ($json === null) {
            return null;
        }

        $parts = json_decode($json, true);

        if (! is_array($parts)) {
            return null;
        }

        $folded = [];

        foreach ($parts as $part => $text) {
            if (is_string($text)) {
                $folded[$part] = mb_strtolower($text);
            }
        }

        return $folded === [] ? null : json_encode($folded, JSON_UNESCAPED_UNICODE);
    }
};
