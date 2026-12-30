<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\UpdatePossessionMaintenanceRecord;
use App\Enums\PossessionMaintenanceTypeEnum;
use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\Possession;
use App\Models\PossessionCondition;
use App\Models\PossessionMaintenanceRecord;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class UpdatePossessionMaintenanceRecordTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_changes_a_job(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $possession = Possession::factory()->create(['vault_id' => Vault::factory()->create(['account_id' => $user->account_id])->id, 'name' => 'Watercolour of the office']);
        $worn = PossessionCondition::factory()->create(['account_id' => $user->account_id]);
        $record = PossessionMaintenanceRecord::factory()->create(['possession_id' => $possession->id, 'condition_before_id' => $worn->id, 'cost' => '30.00', 'currency' => 'usd']);

        new UpdatePossessionMaintenanceRecord(
            user: $user,
            record: $record,
            type: PossessionMaintenanceTypeEnum::Conservation,
            title: 'Reframing',
            performedOn: CarbonImmutable::parse('2026-04-02'),
            cost: '45',
            currency: 'usd',
        )->execute();

        $this->assertDatabaseHas('possession_maintenance_records', [
            'id' => $record->id,
            'type' => 'conservation',
            'title' => 'Reframing',
            'cost' => '45.00',
            'condition_before_id' => null,
        ]);

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::PossessionMaintenanceRecordUpdate
                && $job->parameters === ['name' => 'Watercolour of the office'],
        );
    }

    #[Test]
    public function it_refuses_a_record_of_another_account(): void
    {
        $user = User::factory()->create();
        $record = PossessionMaintenanceRecord::factory()->create();

        $this->expectException(ModelNotFoundException::class);

        new UpdatePossessionMaintenanceRecord(
            user: $user,
            record: $record,
            type: PossessionMaintenanceTypeEnum::Repair,
            title: 'New gasket',
            performedOn: CarbonImmutable::parse('2026-03-12'),
        )->execute();
    }

    #[Test]
    public function it_refuses_a_currency_the_account_does_not_offer(): void
    {
        $user = User::factory()->create();
        $this->offerSuppliedCurrencies($user);
        $possession = Possession::factory()->create(['vault_id' => Vault::factory()->create(['account_id' => $user->account_id])->id]);
        $record = PossessionMaintenanceRecord::factory()->create(['possession_id' => $possession->id, 'cost' => '30.00', 'currency' => 'usd']);

        try {
            new UpdatePossessionMaintenanceRecord(
                user: $user,
                record: $record,
                type: PossessionMaintenanceTypeEnum::Conservation,
                title: 'Reframing',
                performedOn: CarbonImmutable::parse('2026-04-02'),
                cost: '45',
                currency: 'idr',
            )->execute();

            $this->fail('A currency the account does not offer was taken.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('currency', $e->errors());
        }
    }
}
