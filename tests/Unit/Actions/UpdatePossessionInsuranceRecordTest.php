<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\UpdatePossessionInsuranceRecord;
use App\Enums\PossessionInsuranceStatusEnum;
use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\Possession;
use App\Models\PossessionInsuranceRecord;
use App\Models\User;
use App\Models\ValueListItem;
use App\Models\Vault;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class UpdatePossessionInsuranceRecordTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_changes_the_record_and_leaves_the_others_alone(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $this->offerSuppliedCurrencies($user);
        $possession = Possession::factory()->create(['vault_id' => Vault::factory()->create(['account_id' => $user->account_id])->id, 'name' => 'Watercolour of the office']);
        $record = PossessionInsuranceRecord::factory()->create(['possession_id' => $possession->id, 'policy_number' => 'SAB-0001']);
        $earlier = PossessionInsuranceRecord::factory()->create(['possession_id' => $possession->id, 'status' => PossessionInsuranceStatusEnum::Expired, 'policy_number' => 'UTI-1999']);

        new UpdatePossessionInsuranceRecord(
            user: $user,
            record: $record,
            insurer: 'Sabre Insurance',
            status: PossessionInsuranceStatusEnum::Pending,
            insuredValue: '750.5',
            currency: 'eur',
            policyNumber: 'SAB-2026-0042',
        )->execute();

        $this->assertDatabaseHas('possession_insurance_records', [
            'id' => $record->id,
            'status' => 'pending',
            'policy_number' => 'SAB-2026-0042',
            'insured_value' => '750.50',
            'currency' => 'eur',
            'excess' => null,
        ]);
        $this->assertDatabaseHas('possession_insurance_records', ['id' => $earlier->id, 'policy_number' => 'UTI-1999']);

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::PossessionInsuranceRecordUpdate
                && $job->parameters === ['name' => 'Watercolour of the office'],
        );
    }

    #[Test]
    public function it_refuses_a_record_of_another_account(): void
    {
        $this->expectException(ModelNotFoundException::class);

        new UpdatePossessionInsuranceRecord(
            user: User::factory()->create(),
            record: PossessionInsuranceRecord::factory()->create(),
            insurer: 'Sabre Insurance',
            status: PossessionInsuranceStatusEnum::Active,
            insuredValue: '500',
            currency: 'usd',
        )->execute();
    }

    #[Test]
    public function it_refuses_a_currency_the_account_does_not_offer(): void
    {
        $user = User::factory()->create();
        $this->offerSuppliedCurrencies($user);
        $possession = Possession::factory()->create(['vault_id' => Vault::factory()->create(['account_id' => $user->account_id])->id]);
        $record = PossessionInsuranceRecord::factory()->create(['possession_id' => $possession->id]);

        try {
            new UpdatePossessionInsuranceRecord(
                user: $user,
                record: $record,
                insurer: 'Sabre Insurance',
                status: PossessionInsuranceStatusEnum::Active,
                insuredValue: '500',
                currency: 'idr',
            )->execute();

            $this->fail('A currency the account does not offer was taken.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('currency', $e->errors());
        }
    }

    #[Test]
    public function it_keeps_a_currency_the_account_stopped_offering_on_a_record_that_holds_it(): void
    {
        $user = User::factory()->create();
        $this->offerSuppliedCurrencies($user);
        ValueListItem::query()->where('account_id', $user->account_id)->where('key', 'eur')->update(['is_active' => false]);
        $possession = Possession::factory()->create(['vault_id' => Vault::factory()->create(['account_id' => $user->account_id])->id]);
        $record = PossessionInsuranceRecord::factory()->create(['possession_id' => $possession->id, 'currency' => 'eur']);

        new UpdatePossessionInsuranceRecord(
            user: $user,
            record: $record,
            insurer: 'Sabre Insurance',
            status: PossessionInsuranceStatusEnum::Active,
            insuredValue: '800',
            currency: 'eur',
        )->execute();

        $this->assertDatabaseHas('possession_insurance_records', ['id' => $record->id, 'insured_value' => '800.00', 'currency' => 'eur']);
    }
}
