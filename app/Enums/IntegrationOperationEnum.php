<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

use App\Contracts\Translatable;
use Illuminate\Routing\Route;
use Override;

enum IntegrationOperationEnum: string implements Translatable
{
    case Read = 'read';
    case Create = 'create';
    case Update = 'update';
    case Delete = 'delete';

    public function label(): string
    {
        return match ($this) {
            self::Read => 'Read',
            self::Create => 'Create',
            self::Update => 'Update',
            self::Delete => 'Delete',
        };
    }

    // A POST route whose name does not say what it does: a proof or a test sent to a channel changes no record,
    // and a smart list preview only reads, sent as POST because it carries a definition in its body.
    /** @var array<string, self|null> */
    private const array POST_ROUTES = [
        'api.v1.contacts.resolve' => self::Read,
        'api.contacts.resolve' => self::Read,
        'api.v1.possessionTypes.import' => self::Create,
        'api.v1.smartLists.preview' => self::Read,
        'api.v1.contacts.avatar.update' => self::Update,
        'api.v1.me.photo.update' => self::Update,
        'api.v1.notificationChannels.proof.store' => null,
        'api.v1.notificationChannels.test.store' => null,
    ];

    public static function forRoute(Route $route): ?self
    {
        $methods = $route->methods();
        $name = (string) $route->getName();

        return match (true) {
            in_array('GET', $methods, true), in_array('QUERY', $methods, true), in_array('HEAD', $methods, true) => self::Read,
            in_array('PUT', $methods, true), in_array('PATCH', $methods, true) => self::Update,
            in_array('DELETE', $methods, true) => self::Delete,
            array_key_exists($name, self::POST_ROUTES) => self::POST_ROUTES[$name],
            str_ends_with($name, '.create') => self::Create,
            str_ends_with($name, '.update') => self::Update,
            default => null,
        };
    }

    public static function decides(Route $route): bool
    {
        $name = (string) $route->getName();

        return ! in_array('POST', $route->methods(), true)
            || array_key_exists($name, self::POST_ROUTES)
            || str_ends_with($name, '.create')
            || str_ends_with($name, '.update');
    }

    /** @return list<string> */
    #[Override]
    public function translationKeys(): array
    {
        return [$this->label()];
    }
}
