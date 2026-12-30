<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class MeContactListViewControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @var array<string, mixed> */
    private array $jsonStructure = [
        'data' => [
            'type',
            'id',
            'attributes' => [
                'contact_list_grouping',
                'contact_list_sort',
                'contact_list_direction',
            ],
            'links' => ['self'],
        ],
    ];

    #[Test]
    public function it_sets_the_view_the_contact_list_opens_on(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->json('PUT', route('api.v1.me.contactListView.update'), [
            'grouping' => 'favourites',
            'sort' => 'last-spoke',
            'direction' => 'desc',
        ]);

        $response->assertOk();
        $response->assertJsonStructure($this->jsonStructure);
        $response->assertJsonPath('data.attributes.contact_list_grouping', 'favourites');
        $response->assertJsonPath('data.attributes.contact_list_sort', 'last-spoke');
        $response->assertJsonPath('data.attributes.contact_list_direction', 'desc');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'contact_list_grouping' => 'favourites',
            'contact_list_sort' => 'last-spoke',
            'contact_list_direction' => 'desc',
        ]);
    }

    #[Test]
    #[DataProvider('choicesTheProductDoesNotKnow')]
    public function it_refuses_a_choice_the_product_does_not_know(string $field, string $value): void
    {
        $user = User::factory()->create(['contact_list_grouping' => 'names-only']);
        Sanctum::actingAs($user);

        $response = $this->json('PUT', route('api.v1.me.contactListView.update'), [
            'grouping' => 'favourites',
            'sort' => 'name',
            'direction' => 'asc',
            $field => $value,
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors($field);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'contact_list_grouping' => 'names-only',
        ]);
    }

    /** @return array<string, array{string, string}> */
    public static function choicesTheProductDoesNotKnow(): array
    {
        return [
            'a grouping nobody offers' => ['grouping', 'beets'],
            'a grouping no longer offered' => ['grouping', 'archived'],
            'a column nobody sorts on' => ['sort', 'shoe-size'],
            'an order the web list has no heading for' => ['sort', 'last-viewed'],
            'a direction nothing runs in' => ['direction', 'sideways'],
        ];
    }

    #[Test]
    public function it_keeps_what_is_left_out_of_an_update(): void
    {
        Queue::fake();
        $user = User::factory()->create([
            'contact_list_grouping' => 'everyone',
            'contact_list_sort' => 'nickname',
            'contact_list_direction' => 'desc',
        ]);

        Sanctum::actingAs($user);

        $response = $this->json('PUT', route('api.v1.me.contactListView.update'), [
            'grouping' => 'favourites',
        ]);

        $response->assertOk();
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'contact_list_grouping' => 'favourites',
            'contact_list_sort' => 'nickname',
            'contact_list_direction' => 'desc',
        ]);
    }

    #[Test]
    public function it_refuses_a_choice_sent_as_null(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $response = $this->json('PUT', route('api.v1.me.contactListView.update'), [
            'grouping' => null,
            'sort' => null,
            'direction' => null,
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['grouping', 'sort', 'direction']);
    }
}
