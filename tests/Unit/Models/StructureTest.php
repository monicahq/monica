<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Models;

use App\Models\StructureVersion;
use App\Models\Template;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class StructureTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_lists_its_versions_newest_first(): void
    {
        $structure = Template::factory()->create()->structure;
        StructureVersion::factory()->create(['structure_id' => $structure->id, 'version_number' => 1]);
        StructureVersion::factory()->create(['structure_id' => $structure->id, 'version_number' => 2]);

        $this->assertEquals([2, 1], $structure->versions->pluck('version_number')->all());
    }
}
