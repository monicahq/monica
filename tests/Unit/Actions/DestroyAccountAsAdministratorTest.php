<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\DestroyAccountAsAdministrator;
use App\Enums\AdministratorActionEnum;
use App\Enums\MeasurementEnum;
use App\Exceptions\AccountDeletionFailed;
use App\Exceptions\AdministratorCannotLockThemselvesOut;
use App\Exceptions\ProviderUnreachable;
use App\Helpers\Measurement;
use App\Jobs\LogAdministratorAction;
use App\Models\Account;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use RuntimeException;
use Tests\TestCase;

final class DestroyAccountAsAdministratorTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_deletes_the_account_and_records_only_its_number(): void
    {
        Queue::fake();

        $michael = User::factory()->create();
        $dwight = User::factory()->create(['first_name' => 'Dwight', 'last_name' => 'Schrute']);
        $farm = Vault::factory()->create(['account_id' => $dwight->account_id]);
        $accountId = $dwight->account_id;

        new DestroyAccountAsAdministrator(account: $dwight->account, administrator: $michael)->execute();

        $this->assertModelMissing($dwight);
        $this->assertModelMissing($farm);
        $this->assertDatabaseMissing('accounts', ['id' => $accountId]);
        $this->assertSame(['requested_by' => 'administrator'], Measurement::counted(MeasurementEnum::AccountDeleted)[0]['attributes']);

        Queue::assertPushedOn('low', LogAdministratorAction::class, fn (LogAdministratorAction $job): bool => $job->action === AdministratorActionEnum::AccountDestroyed
            && $job->administrator->is($michael)
            && ! $job->account instanceof Account
            && $job->parameters === ['account' => $accountId]);
    }

    #[Test]
    public function it_refuses_to_let_an_administrator_delete_their_own_account(): void
    {
        Queue::fake();

        $michael = User::factory()->create();

        $refused = false;

        try {
            new DestroyAccountAsAdministrator(account: $michael->account, administrator: $michael)->execute();
        } catch (AdministratorCannotLockThemselvesOut) {
            $refused = true;
        }

        $this->assertTrue($refused);
        $this->assertModelExists($michael->account);
        Queue::assertNothingPushed();
    }

    #[Test]
    public function it_deletes_nothing_and_records_nothing_when_stripe_will_not_stop_the_subscription(): void
    {
        Queue::fake();

        $client = $this->fakeStripe();
        $client->failOn('subscriptions*');

        $michael = User::factory()->create();
        $dwight = User::factory()->create();
        $this->subscribeAccount($dwight->account);

        $refused = false;

        try {
            new DestroyAccountAsAdministrator(account: $dwight->account, administrator: $michael)->execute();
        } catch (ProviderUnreachable) {
            $refused = true;
        }

        $this->assertTrue($refused);
        $this->assertModelExists($dwight->account);
        Queue::assertNothingPushed();
    }

    #[Test]
    public function it_deletes_nothing_and_records_nothing_when_the_database_refuses(): void
    {
        Queue::fake();
        Exceptions::fake();

        $michael = User::factory()->create();
        $dwight = User::factory()->create();
        Event::listen('eloquent.deleting: '.Account::class, fn (): never => throw new RuntimeException('The database went away.'));

        $failure = null;

        try {
            new DestroyAccountAsAdministrator(account: $dwight->account, administrator: $michael)->execute();
        } catch (AccountDeletionFailed $exception) {
            $failure = $exception;
        }

        $this->assertInstanceOf(AccountDeletionFailed::class, $failure);
        $this->assertSame('Something went wrong, so nothing was deleted. Please try again in a moment.', $failure->getMessage());
        $this->assertModelExists($dwight->account);
        Queue::assertNothingPushed();
    }
}
