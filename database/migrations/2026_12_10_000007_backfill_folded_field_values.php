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
    public function up(): void
    {
        DB::table('field_values')
            ->select(['id', 'value_string', 'value_text', 'value_json'])
            ->where(function ($query): void {
                $query->whereNotNull('value_string')
                    ->orWhereNotNull('value_text')
                    ->orWhereNotNull('value_json');
            })
            ->chunkById(500, function ($values): void {
                foreach ($values as $value) {
                    DB::table('field_values')->where('id', $value->id)->update([
                        'value_folded' => $this->folded($value->value_string ?? $value->value_text),
                        'value_parts_folded' => $this->foldedParts($value->value_json),
                    ]);
                }
            });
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
