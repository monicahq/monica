<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Mcp\Tools;

use App\Mcp\Servers\MonicaServer;
use App\Mcp\Tools\ListGroupFiles;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Pennant\Feature;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ListGroupFilesTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_is_withdrawn_when_file_upload_is_not_offered(): void
    {
        $user = User::factory()->create();
        $user->account->features()->deactivate('file-upload');
        Feature::flushCache();

        MonicaServer::actingAs($user)->tool(ListGroupFiles::class, ['vault' => 'x', 'group' => 'y'])
            ->assertHasErrors();
    }
}
