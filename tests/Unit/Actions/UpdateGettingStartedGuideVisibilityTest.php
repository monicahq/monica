<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\UpdateGettingStartedGuideVisibility;
use App\Enums\GettingStartedStepEnum;
use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\Contact;
use App\Models\GettingStartedCompletion;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class UpdateGettingStartedGuideVisibilityTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_hides_the_guide_and_completes_nothing(): void
    {
        Queue::fake();

        $user = User::factory()->create(['shows_getting_started_guide' => true]);
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        Contact::factory()->create(['vault_id' => $vault->id]);

        $user = new UpdateGettingStartedGuideVisibility(user: $user, showsGuide: false)->execute();

        $this->assertInstanceOf(User::class, $user);
        $this->assertDatabaseHas('users', ['id' => $user->id, 'shows_getting_started_guide' => false]);
        $this->assertDatabaseCount('getting_started_completions', 0);

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::GettingStartedGuideVisibilityUpdate
                && $job->user->id === $user->id,
        );
    }

    #[Test]
    public function showing_the_guide_completes_what_the_account_proves_and_keeps_earlier_moments(): void
    {
        Queue::fake();
        $this->travelTo('2027-03-01 08:00:00');

        $user = User::factory()->create(['shows_getting_started_guide' => false]);
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        Contact::factory()->create(['vault_id' => $vault->id]);
        GettingStartedCompletion::factory()->create([
            'user_id' => $user->id,
            'step' => GettingStartedStepEnum::FirstLifeEvent,
            'completed_at' => '2027-01-05 08:00:00',
        ]);

        new UpdateGettingStartedGuideVisibility(user: $user, showsGuide: true)->execute();

        $this->assertDatabaseHas('users', ['id' => $user->id, 'shows_getting_started_guide' => true]);
        $this->assertEquals([
            'first_contact' => '2027-03-01 08:00:00',
            'first_life_event' => '2027-01-05 08:00:00',
        ], $user->gettingStartedCompletions()->get()->mapWithKeys(fn (GettingStartedCompletion $completion): array => [
            $completion->step->value => $completion->completed_at->toDateTimeString(),
        ])->all());
    }
}
