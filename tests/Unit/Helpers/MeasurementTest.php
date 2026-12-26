<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Enums\EmailType;
use App\Enums\MeasurementEnum;
use App\Helpers\Measurement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;
use RuntimeException;
use Sentry\SentrySdk;
use Sentry\State\HubInterface;
use Tests\TestCase;

final class MeasurementTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_counts_nothing_without_a_sentry_address(): void
    {
        config(['sentry.dsn' => null]);

        Measurement::count(MeasurementEnum::SignIn);

        $this->assertSame([], Measurement::counted());
    }

    #[Test]
    public function it_counts_nothing_when_the_transaction_rolls_back(): void
    {
        DB::beginTransaction();
        Measurement::count(MeasurementEnum::AccountDeleted);
        DB::rollBack();

        $this->assertSame([], Measurement::counted());
    }

    #[Test]
    public function it_counts_once_the_transaction_commits(): void
    {
        DB::transaction(fn () => Measurement::count(MeasurementEnum::AccountDeleted, ['requested_by' => 'owner']));

        $this->assertSame([
            ['measurement' => MeasurementEnum::AccountDeleted, 'attributes' => ['requested_by' => 'owner']],
        ], Measurement::counted());
    }

    #[Test]
    public function it_counts_an_enum_attribute_as_its_backing_value(): void
    {
        Measurement::count(MeasurementEnum::EmailSent, ['type' => EmailType::cases()[0]]);

        $this->assertSame(EmailType::cases()[0]->value, Measurement::counted(MeasurementEnum::EmailSent)[0]['attributes']['type']);
    }

    #[Test]
    public function it_does_not_throw_when_sentry_fails(): void
    {
        $hub = SentrySdk::getCurrentHub();
        $failingHub = $this->createStub(HubInterface::class);
        $failingHub->method('getClient')->willThrowException(new RuntimeException('Sentry is down'));
        SentrySdk::setCurrentHub($failingHub);
        Measurement::fake(false);

        try {
            Measurement::count(MeasurementEnum::SignIn, ['method' => 'password', 'outcome' => 'accepted']);
        } finally {
            SentrySdk::setCurrentHub($hub);
            Measurement::fake();
        }

        $this->assertSame([], Measurement::counted());
    }
}
