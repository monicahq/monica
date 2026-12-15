<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Models\LifeEventType;
use App\Models\StructureVersion;
use App\Models\StructureVersionSection;
use App\Models\Template;
use Illuminate\Support\Str;

class StructureFile
{
    public const int FORMAT_VERSION = 1;

    /** @return array<string, mixed> */
    public static function ofTemplateVersion(Template $template, StructureVersion $version): array
    {
        $payload = MarketplacePayload::ofTemplateVersion($template, $version);

        return [
            'monica' => ['format' => 'template', 'format_version' => self::FORMAT_VERSION],
            'exported_at' => now()->toIso8601ZuluString(),
            'template' => $payload['template'],
            'value_lists' => $payload['value_lists'],
        ];
    }

    /** @return array<string, mixed> */
    public static function ofTemplate(Template $template): array
    {
        $payload = MarketplacePayload::of($template);

        return [
            'monica' => ['format' => 'template', 'format_version' => self::FORMAT_VERSION],
            'exported_at' => now()->toIso8601ZuluString(),
            'template' => $payload['template'],
            'value_lists' => $payload['value_lists'],
        ];
    }

    /** @return array<string, mixed> */
    public static function ofSection(StructureVersionSection $row): array
    {
        $payload = MarketplacePayload::ofSectionVersion($row->sectionVersion);

        return [
            'monica' => ['format' => 'section', 'format_version' => self::FORMAT_VERSION],
            'exported_at' => now()->toIso8601ZuluString(),
            'from_template' => [
                'name' => $row->structureVersion->structure->owner->name,
                'version' => $row->structureVersion->version_number,
            ],
            'section' => $payload['section'],
            'value_lists' => $payload['value_lists'],
        ];
    }

    /** @return array<string, mixed> */
    public static function ofLifeEventType(LifeEventType $lifeEventType): array
    {
        $payload = MarketplacePayload::of($lifeEventType);

        return [
            'monica' => ['format' => 'life_event_type', 'format_version' => self::FORMAT_VERSION],
            'exported_at' => now()->toIso8601ZuluString(),
            'life_event_type' => $payload['life_event_type'],
            'value_lists' => $payload['value_lists'],
        ];
    }

    /** @return array<string, mixed> */
    public static function ofLifeEventTypeVersion(LifeEventType $lifeEventType, StructureVersion $version): array
    {
        $payload = MarketplacePayload::ofLifeEventTypeVersion($lifeEventType, $version);

        return [
            'monica' => ['format' => 'life_event_type', 'format_version' => self::FORMAT_VERSION],
            'exported_at' => now()->toIso8601ZuluString(),
            'life_event_type' => $payload['life_event_type'],
            'value_lists' => $payload['value_lists'],
        ];
    }

    public static function nameOfLifeEventType(LifeEventType $lifeEventType): string
    {
        $version = $lifeEventType->structure->publishedVersion?->version_number;

        return Str::slug($lifeEventType->name)."-v{$version}.json";
    }

    public static function nameOfTemplate(Template $template): string
    {
        return "{$template->slug}-v{$template->structure->publishedVersion?->version_number}.json";
    }

    public static function nameOfSection(StructureVersionSection $row): string
    {
        return "{$row->sectionVersion->section->slug}.json";
    }

    /** @param  array<string, mixed>  $file */
    public static function encode(array $file): string
    {
        return json_encode($file, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}
