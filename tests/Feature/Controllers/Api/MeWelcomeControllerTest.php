<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class MeWelcomeControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @var array<string, mixed> */
    private array $jsonStructure = [
        'data' => [
            'type',
            'id',
            'attributes' => [
                'first_name',
                'welcomed_at',
            ],
            'links' => ['self'],
        ],
    ];

    #[Test]
    public function it_marks_the_user_as_welcomed(): void
    {
        $user = User::factory()->notWelcomed()->create(['first_name' => 'Pam']);
        Sanctum::actingAs($user);

        $response = $this->json('PUT', route('api.v1.me.welcome.update'));

        $response->assertOk();
        $response->assertJsonStructure($this->jsonStructure);
        $response->assertJsonPath('data.attributes.welcomed_at', $user->refresh()->welcomed_at->timestamp);
    }
}
