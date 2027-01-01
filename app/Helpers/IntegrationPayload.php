<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Illuminate\Validation\ValidationException;
use Throwable;

/**
 * What of a request the integration activity may keep. It is an audit trail, not a copy of the
 * data, so nothing is kept unless it is named here: the identifiers of the records a request
 * addressed and its paging, and the names of the fields a validation refused. Every other key is
 * left out rather than masked, because a secret or a sensitive value can hide under any name and in
 * any free text. Even an allowed key keeps its value only when it is shaped like an identifier.
 */
class IntegrationPayload
{
    public const int MAXIMUM_BYTES = 16384;

    /** @var list<string> */
    public const array KEPT_KEYS = [
        'page', 'per_page', 'vault', 'contact', 'contact_id', 'other_contact', 'possession', 'possession_type',
        'possession_condition', 'possession_tag', 'group', 'group_id', 'template', 'template_change', 'version',
        'support_request', 'life_event', 'life_event_type', 'life_event_category', 'life_event_category_id',
        'location', 'location_id', 'list', 'item', 'column', 'folder', 'folder_id', 'section', 'section_id',
        'page_id', 'value_list', 'value_list_id', 'value_list_item', 'relationship', 'relationship_type',
        'relationship_category', 'relationship_category_id', 'entity', 'entity_type', 'entity_type_id',
        'reminder', 'occurrence', 'field', 'structure_version_id', 'transaction', 'transaction_id', 'stay',
        'valuation', 'loan', 'insurance_record', 'maintenance_record', 'log', 'email_sent', 'report', 'type_id',
        'task', 'link', 'related_task',
    ];

    private const string IDENTIFIER_PATTERN = '/^(\d{1,20}|[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}|[0-7][0-9A-HJKMNP-TV-Za-hjkmnp-tv-z]{25})$/';

    /**
     * @param  array<array-key, mixed>  $arguments
     * @return array{text: ?string, truncated: bool}
     */
    public static function fromArguments(array $arguments): array
    {
        $kept = [];

        foreach (self::KEPT_KEYS as $key) {
            if (array_key_exists($key, $arguments) && self::isIdentifier($arguments[$key])) {
                $kept[$key] = $arguments[$key];
            }
        }

        return self::encode($kept);
    }

    /**
     * The parameters of a route are named by the application, not by the client, so each is kept when
     * its value is shaped like an identifier. Paging is read from the query string, or from the body
     * of a `QUERY` request, which carries it there. Nothing else of a body is read.
     *
     * @return array{text: ?string, truncated: bool}
     */
    public static function fromRoute(Route $route, Request $request): array
    {
        $kept = [];

        foreach ($route->parametersWithoutNulls() as $name => $value) {
            if (self::isIdentifier($value)) {
                $kept[$name] = $value;
            }
        }

        foreach (['page', 'per_page'] as $key) {
            $value = $request->isMethod('QUERY') ? $request->input($key) : $request->query($key);

            if (self::isIdentifier($value)) {
                $kept[$key] = $value;
            }
        }

        return self::encode($kept);
    }

    /** The names of the fields a validation refused, never their values nor the sentences about them. */
    public static function refusedFields(?Throwable $failure): ?string
    {
        if (! $failure instanceof ValidationException) {
            return null;
        }

        $fields = array_keys($failure->errors());

        return $fields === [] ? null : mb_strcut(implode(', ', $fields), 0, 2000, 'UTF-8');
    }

    private static function isIdentifier(mixed $value): bool
    {
        return is_int($value) || is_bool($value) || (is_string($value) && preg_match(self::IDENTIFIER_PATTERN, $value) === 1);
    }

    /**
     * @param  array<array-key, mixed>  $kept
     * @return array{text: ?string, truncated: bool}
     */
    private static function encode(array $kept): array
    {
        if ($kept === []) {
            return ['text' => null, 'truncated' => false];
        }

        $text = (string) json_encode($kept, JSON_UNESCAPED_SLASHES);

        if (strlen($text) <= self::MAXIMUM_BYTES) {
            return ['text' => $text, 'truncated' => false];
        }

        return ['text' => mb_strcut($text, 0, self::MAXIMUM_BYTES, 'UTF-8'), 'truncated' => true];
    }
}
