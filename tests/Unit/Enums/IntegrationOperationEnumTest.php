<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Enums;

use App\Enums\IntegrationOperationEnum;
use Illuminate\Routing\Route as RoutingRoute;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class IntegrationOperationEnumTest extends TestCase
{
    #[Test]
    public function it_reads_the_operation_from_the_method_of_the_route(): void
    {
        $this->assertSame(IntegrationOperationEnum::Read, IntegrationOperationEnum::forRoute($this->route('api.v1.contacts')));
        $this->assertSame(IntegrationOperationEnum::Read, IntegrationOperationEnum::forRoute($this->route('api.v1.integrationCalls')));
        $this->assertSame(IntegrationOperationEnum::Update, IntegrationOperationEnum::forRoute($this->route('api.v1.contacts.categories.update')));
        $this->assertSame(IntegrationOperationEnum::Delete, IntegrationOperationEnum::forRoute($this->route('api.v1.contacts.destroy')));
    }

    #[Test]
    public function it_reads_a_post_from_the_name_of_the_route_rather_than_assuming_a_creation(): void
    {
        $this->assertSame(IntegrationOperationEnum::Create, IntegrationOperationEnum::forRoute($this->route('api.v1.contacts.create')));
        $this->assertSame(IntegrationOperationEnum::Update, IntegrationOperationEnum::forRoute($this->route('api.v1.me.photo.update')));
        $this->assertSame(IntegrationOperationEnum::Create, IntegrationOperationEnum::forRoute($this->route('api.v1.possessionTypes.import')));
        $this->assertNull(IntegrationOperationEnum::forRoute($this->route('api.v1.notificationChannels.test.store')));
    }

    #[Test]
    public function it_decides_every_recorded_post_route_of_the_api(): void
    {
        $undecided = collect(Route::getRoutes()->getRoutes())
            ->filter(fn (RoutingRoute $route): bool => in_array('api.record', $route->gatherMiddleware(), true) && in_array('POST', $route->methods(), true))
            ->reject(fn (RoutingRoute $route): bool => IntegrationOperationEnum::decides($route))
            ->map(fn (RoutingRoute $route): string => (string) $route->getName())
            ->values()
            ->all();

        $this->assertSame([], $undecided);
    }

    private function route(string $name): RoutingRoute
    {
        $route = Route::getRoutes()->getByName($name);
        $this->assertInstanceOf(RoutingRoute::class, $route, $name);

        return $route;
    }
}
