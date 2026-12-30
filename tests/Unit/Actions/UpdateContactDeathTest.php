<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\MarkContactAsDeceased;
use App\Actions\UpdateContactDeath;
use App\Enums\ReminderInactiveReasonEnum;
use App\Enums\UserActionEnum;
use App\Exceptions\ContactDeathIsNotValid;
use App\Helpers\DeathDate;
use App\Jobs\LogUserAction;
use App\Models\Contact;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class UpdateContactDeathTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        CarbonImmutable::setTestNow('2026-12-11 08:00:00');
        Queue::fake();
    }

    #[Test]
    public function it_changes_the_date_and_moves_the_yearly_reminder_with_it(): void
    {
        [$user, $david] = $this->deceasedDavid(remembrance: true);

        $updated = new UpdateContactDeath(user: $user, contact: $david, date: new DeathDate(day: 5, month: 4, year: 2024))->execute();

        $this->assertSame('2024-04-05', $updated->deceased_on->toDateString());
        $this->assertSame('2027-04-05', $updated->remembranceReminder->starts_on->toDateString());
        $this->assertTrue($updated->remembranceReminder->is_active);

        Queue::assertPushedOn('low', LogUserAction::class, fn (LogUserAction $job): bool => $job->action === UserActionEnum::ContactDeathUpdate
            && $job->isAbout($david)
            && $job->parameters === ['name' => 'David Wallace']);
    }

    #[Test]
    public function it_suspends_the_yearly_reminder_once_the_day_is_no_longer_known(): void
    {
        [$user, $david] = $this->deceasedDavid(remembrance: true);

        $updated = new UpdateContactDeath(user: $user, contact: $david, date: new DeathDate(day: null, month: null, year: 2024))->execute();

        $this->assertSame(ReminderInactiveReasonEnum::ContactDeceased, $updated->remembranceReminder->inactive_reason);
        $this->assertSame('year', $updated->deceased_date_precision->value);
    }

    #[Test]
    public function it_clears_the_date(): void
    {
        [$user, $david] = $this->deceasedDavid();

        $updated = new UpdateContactDeath(user: $user, contact: $david, date: new DeathDate(day: null, month: null, year: null))->execute();

        $this->assertTrue($updated->is_deceased);
        $this->assertNull($updated->deceased_on);
    }

    #[Test]
    public function it_refuses_a_contact_who_is_not_marked_as_deceased(): void
    {
        $user = User::factory()->create();
        $david = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => Vault::factory()->create(['account_id' => $user->account_id])->id]);

        $this->expectException(ContactDeathIsNotValid::class);

        new UpdateContactDeath(user: $user, contact: $david, date: new DeathDate(day: null, month: null, year: 2024))->execute();
    }

    #[Test]
    public function it_refuses_a_date_in_the_future(): void
    {
        [$user, $david] = $this->deceasedDavid();

        $this->expectException(ContactDeathIsNotValid::class);

        new UpdateContactDeath(user: $user, contact: $david, date: new DeathDate(day: null, month: null, year: 2030))->execute();
    }

    #[Test]
    public function it_refuses_a_contact_of_another_account(): void
    {
        $user = User::factory()->create();
        $david = Contact::factory()->deceased()->create();

        $this->expectException(ModelNotFoundException::class);

        new UpdateContactDeath(user: $user, contact: $david, date: new DeathDate(day: null, month: null, year: 2024))->execute();
    }

    /** @return array{0: User, 1: Contact} */
    private function deceasedDavid(bool $remembrance = false): array
    {
        $user = User::factory()->create(['timezone' => 'UTC']);
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $david = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'David', 'last_name' => 'Wallace']);

        $david = new MarkContactAsDeceased(user: $user, contact: $david, date: new DeathDate(day: 4, month: 3, year: 2024), remembrance: $remembrance)->execute();

        return [$user, $david];
    }
}
