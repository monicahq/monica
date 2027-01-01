<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\CompleteGettingStartedStep;
use App\Enums\GettingStartedStepEnum;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;
use RuntimeException;
use Tests\TestCase;

final class CompleteGettingStartedStepTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_records_the_step_for_the_user(): void
    {
        $this->travelTo('2027-01-04 09:00:00');

        $user = User::factory()->create();
        $other = User::factory()->create();

        new CompleteGettingStartedStep(user: $user, step: GettingStartedStepEnum::FirstLifeEvent)->execute();

        $this->assertDatabaseHas('getting_started_completions', [
            'user_id' => $user->id,
            'step' => 'first_life_event',
            'completed_at' => '2027-01-04 09:00:00',
        ]);
        $this->assertDatabaseMissing('getting_started_completions', ['user_id' => $other->id]);
    }

    #[Test]
    public function it_keeps_the_first_moment_when_the_step_is_completed_again(): void
    {
        $user = User::factory()->create();

        $this->travelTo('2027-01-04 09:00:00');
        new CompleteGettingStartedStep(user: $user, step: GettingStartedStepEnum::FirstContact)->execute();

        $this->travelTo('2027-02-14 09:00:00');
        new CompleteGettingStartedStep(user: $user, step: GettingStartedStepEnum::FirstContact)->execute();

        $this->assertSame(['2027-01-04 09:00:00'], $user->gettingStartedCompletions()->pluck('completed_at')->map->toDateTimeString()->all());
    }

    #[Test]
    public function it_keeps_the_first_moment_when_another_request_completed_the_step_meanwhile(): void
    {
        $user = User::factory()->create();
        $sameUser = User::query()->findOrFail($user->id);
        $user->load('gettingStartedCompletions');

        new CompleteGettingStartedStep(user: $sameUser, step: GettingStartedStepEnum::FirstContact)->execute();
        new CompleteGettingStartedStep(user: $user, step: GettingStartedStepEnum::FirstContact)->execute();

        $this->assertDatabaseCount('getting_started_completions', 1);
    }

    #[Test]
    public function it_records_nothing_when_the_surrounding_work_is_rolled_back(): void
    {
        $user = User::factory()->create();

        try {
            DB::transaction(function () use ($user): void {
                new CompleteGettingStartedStep(user: $user, step: GettingStartedStepEnum::FirstContact)->execute();

                throw new RuntimeException('The contact could not be saved.');
            });
        } catch (RuntimeException) {
        }

        $this->assertDatabaseCount('getting_started_completions', 0);
    }
}
