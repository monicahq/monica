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
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class MeDashboardSectionControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @var array<string, mixed> */
    private array $jsonStructure = [
        'data' => [
            'type',
            'id',
            'attributes' => [
                'dashboard_expanded_sections',
            ],
            'links' => ['self'],
        ],
    ];

    #[Test]
    public function it_sets_the_dashboard_sections_kept_open(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->json('PUT', route('api.v1.me.dashboardSections.update'), [
            'expanded' => ['attention', 'recently_viewed'],
        ]);

        $response->assertOk();
        $response->assertJsonStructure($this->jsonStructure);
        $response->assertJsonPath('data.attributes.dashboard_expanded_sections', ['attention', 'recently_viewed']);

        $this->assertSame(['attention', 'recently_viewed'], $user->refresh()->dashboard_expanded_sections);
    }

    #[Test]
    public function it_closes_every_section_with_an_empty_list(): void
    {
        $user = User::factory()->create(['dashboard_expanded_sections' => ['favourites']]);
        Sanctum::actingAs($user);

        $this->json('PUT', route('api.v1.me.dashboardSections.update'), ['expanded' => []])
            ->assertOk()
            ->assertJsonPath('data.attributes.dashboard_expanded_sections', []);
    }

    /** @return array<string, array{0: array<string, mixed>, 1: string}> */
    public static function invalidPayloads(): array
    {
        return [
            'no list' => [[], 'expanded'],
            'not a list' => [['expanded' => 'attention'], 'expanded'],
            'unknown section' => [['expanded' => ['dundies']], 'expanded.0'],
            'twice the same' => [['expanded' => ['attention', 'attention']], 'expanded.1'],
        ];
    }

    /** @param array<string, mixed> $payload */
    #[Test]
    #[DataProvider('invalidPayloads')]
    public function it_refuses_what_is_not_a_list_of_distinct_sections(array $payload, string $field): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->json('PUT', route('api.v1.me.dashboardSections.update'), $payload)
            ->assertUnprocessable()
            ->assertJsonValidationErrors($field);
    }
}
