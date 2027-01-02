<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\MarkContactAsDeceased;
use App\Enums\DefaultFieldEnum;
use App\Enums\LifeEventCategoryEnum;
use App\Enums\ReminderInactiveReasonEnum;
use App\Enums\UserActionEnum;
use App\Exceptions\ContactDeathIsNotValid;
use App\Exceptions\ReminderIsNotValid;
use App\Helpers\DeathDate;
use App\Jobs\LogUserAction;
use App\Models\Contact;
use App\Models\ContactRhythm;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\LifeEvent;
use App\Models\LifeEventCategory;
use App\Models\LifeEventType;
use App\Models\Reminder;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class MarkContactAsDeceasedTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        CarbonImmutable::setTestNow('2026-12-11 08:00:00');
        Queue::fake();
    }

    #[Test]
    public function it_marks_the_contact_and_suspends_the_birthday_but_keeps_every_other_reminder(): void
    {
        [$user, $david] = $this->davidWallace();
        $birthday = $this->birthdayReminderOf($david);
        $call = Reminder::factory()->manual($david, '2027-01-09')->create(['name' => 'Ask David about Suck It']);

        $marked = new MarkContactAsDeceased(
            user: $user,
            contact: $david,
            date: new DeathDate(day: 4, month: 3, year: 2024),
        )->execute();

        $this->assertTrue($marked->is_deceased);
        $this->assertFalse($marked->is_archived);
        $this->assertDatabaseHas('contacts', ['id' => $david->id, 'is_deceased' => true, 'deceased_date_precision' => 'day', 'deceased_year_is_unknown' => false]);
        $this->assertSame('2024-03-04', $marked->deceased_on->toDateString());
        $this->assertDatabaseHas('reminders', ['id' => $birthday->id, 'is_active' => false, 'inactive_reason' => ReminderInactiveReasonEnum::ContactDeceased->value]);
        $this->assertDatabaseHas('reminders', ['id' => $call->id, 'is_active' => true]);

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::ContactMarkedAsDeceased
                && $job->user->id === $user->id
                && $job->isAbout($david)
                && $job->parameters === ['name' => 'David Wallace'],
        );
    }

    #[Test]
    public function it_follows_the_choice_made_for_each_reminder(): void
    {
        [$user, $david] = $this->davidWallace();
        $birthday = $this->birthdayReminderOf($david);
        $call = Reminder::factory()->manual($david, '2027-01-09')->create();

        new MarkContactAsDeceased(
            user: $user,
            contact: $david,
            date: new DeathDate(day: null, month: null, year: null),
            reminderChoices: [$birthday->uuid => 'keep', $call->uuid => 'suspend'],
        )->execute();

        $this->assertTrue($birthday->fresh()->is_active);
        $this->assertSame(ReminderInactiveReasonEnum::ContactDeceased, $call->fresh()->inactive_reason);
    }

    #[Test]
    public function it_leaves_a_reminder_already_stopped_for_another_reason_with_its_reason(): void
    {
        [$user, $david] = $this->davidWallace();
        $stopped = Reminder::factory()->manual($david, '2027-01-09')->inactive(ReminderInactiveReasonEnum::ValueCleared)->create();

        new MarkContactAsDeceased(user: $user, contact: $david, date: new DeathDate(day: null, month: null, year: 2024))->execute();

        $this->assertSame(ReminderInactiveReasonEnum::ValueCleared, $stopped->fresh()->inactive_reason);
    }

    #[Test]
    public function it_keeps_the_rhythm_and_every_other_attribute_of_a_partial_contact(): void
    {
        [$user, $david] = $this->davidWallace(['is_partial' => true, 'is_favourite' => true]);
        $rhythm = ContactRhythm::factory()->create(['contact_id' => $david->id]);

        new MarkContactAsDeceased(user: $user, contact: $david, date: new DeathDate(day: 4, month: 3, year: null))->execute();

        $this->assertModelExists($rhythm);
        $this->assertDatabaseHas('contacts', ['id' => $david->id, 'is_deceased' => true, 'is_partial' => true, 'is_favourite' => true, 'deceased_year_is_unknown' => true]);
    }

    #[Test]
    public function it_records_the_death_as_a_life_event_without_moving_last_in_touch(): void
    {
        [$user, $david] = $this->davidWallace(['last_interaction_at' => '2026-11-01 10:00:00']);
        $type = LifeEventType::factory()->create(['account_id' => $user->account_id, 'name' => 'Death']);

        new MarkContactAsDeceased(
            user: $user,
            contact: $david,
            date: new DeathDate(day: null, month: 3, year: 2024),
            lifeEventTypeId: $type->uuid,
        )->execute();

        $lifeEvent = LifeEvent::query()->where('life_event_type_id', $type->id)->firstOrFail();

        $this->assertSame('2024-03-01', $lifeEvent->happened_on->toDateString());
        $this->assertSame('month', $lifeEvent->date_precision->value);
        $this->assertSame('2026-11-01', $david->fresh()->last_interaction_at->toDateString());
    }

    #[Test]
    public function it_creates_the_life_event_type_it_is_given_a_name_for(): void
    {
        [$user, $david] = $this->davidWallace();
        $category = LifeEventCategory::factory()->system(LifeEventCategoryEnum::RelationshipsAndFamily)->create(['account_id' => $user->account_id]);

        new MarkContactAsDeceased(
            user: $user,
            contact: $david,
            date: new DeathDate(day: null, month: null, year: 2024),
            newLifeEventTypeName: 'Passing',
        )->execute();

        $type = LifeEventType::query()->where('account_id', $user->account_id)->where('name', 'Passing')->firstOrFail();

        $this->assertSame($category->id, $type->life_event_category_id);
        $this->assertFalse($type->updates_last_in_touch);
        $this->assertSame(1, LifeEvent::query()->where('life_event_type_id', $type->id)->count());
    }

    #[Test]
    public function it_refuses_a_life_event_without_the_year_of_death(): void
    {
        [$user, $david] = $this->davidWallace();
        $type = LifeEventType::factory()->create(['account_id' => $user->account_id]);

        $this->expectException(ContactDeathIsNotValid::class);
        $this->expectExceptionMessage('A life event needs at least the year of death.');

        new MarkContactAsDeceased(user: $user, contact: $david, date: new DeathDate(day: 4, month: 3, year: null), lifeEventTypeId: $type->uuid)->execute();
    }

    #[Test]
    public function it_adds_a_yearly_reminder_on_the_next_anniversary(): void
    {
        [$user, $david] = $this->davidWallace();

        $marked = new MarkContactAsDeceased(
            user: $user,
            contact: $david,
            date: new DeathDate(day: 4, month: 3, year: null),
            remembrance: true,
        )->execute();

        $this->assertNotNull($marked->remembrance_reminder_id);
        $this->assertDatabaseHas('reminders', [
            'id' => $marked->remembrance_reminder_id,
            'name' => 'Anniversary of David Wallace’s death',
            'cadence' => 'yearly',
            'is_active' => true,
        ]);
        $this->assertSame('2027-03-04', $marked->remembranceReminder->starts_on->toDateString());
    }

    #[Test]
    public function it_refuses_a_yearly_reminder_without_the_day_and_month(): void
    {
        [$user, $david] = $this->davidWallace();

        $this->expectException(ContactDeathIsNotValid::class);

        new MarkContactAsDeceased(user: $user, contact: $david, date: new DeathDate(day: null, month: 3, year: 2024), remembrance: true)->execute();
    }

    #[Test]
    public function it_refuses_a_date_in_the_future_and_changes_nothing(): void
    {
        [$user, $david] = $this->davidWallace();

        try {
            new MarkContactAsDeceased(user: $user, contact: $david, date: new DeathDate(day: null, month: null, year: 2027))->execute();
            $this->fail('A date in the future was accepted.');
        } catch (ContactDeathIsNotValid $e) {
            $this->assertSame('date', $e->field);
        }

        $this->assertFalse($david->fresh()->is_deceased);
    }

    #[Test]
    public function it_changes_nothing_when_one_step_fails(): void
    {
        [$user, $david] = $this->davidWallace(['is_archived' => true]);
        $birthday = $this->birthdayReminderOf($david);
        $birthday->update(['is_active' => true, 'inactive_reason' => null]);

        try {
            new MarkContactAsDeceased(user: $user, contact: $david, date: new DeathDate(day: 4, month: 3, year: 2024), remembrance: true)->execute();
            $this->fail('A reminder was made on an archived contact.');
        } catch (ReminderIsNotValid) {
        }

        $this->assertFalse($david->fresh()->is_deceased);
        $this->assertTrue($birthday->fresh()->is_active);
    }

    #[Test]
    public function it_refuses_a_contact_already_marked_as_deceased(): void
    {
        [$user, $david] = $this->davidWallace(['is_deceased' => true]);

        $this->expectException(AuthorizationException::class);

        new MarkContactAsDeceased(user: $user, contact: $david, date: new DeathDate(day: null, month: null, year: null))->execute();
    }

    #[Test]
    public function it_refuses_a_reminder_of_another_contact(): void
    {
        [$user, $david] = $this->davidWallace();
        $jan = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $david->vault_id]);
        $other = Reminder::factory()->manual($jan, '2027-01-09')->create();

        $this->expectException(ModelNotFoundException::class);

        new MarkContactAsDeceased(user: $user, contact: $david, date: new DeathDate(day: null, month: null, year: null), reminderChoices: [$other->uuid => 'suspend'])->execute();
    }

    #[Test]
    public function it_refuses_a_contact_of_another_account(): void
    {
        $user = User::factory()->create();
        $david = Contact::factory()->create();

        $this->expectException(ModelNotFoundException::class);

        new MarkContactAsDeceased(user: $user, contact: $david, date: new DeathDate(day: null, month: null, year: null))->execute();
    }

    /**
     * @param  array<string, mixed>  $attributes
     * @return array{0: User, 1: Contact}
     */
    private function davidWallace(array $attributes = []): array
    {
        $user = User::factory()->create(['timezone' => 'UTC']);
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $david = Contact::factory()->create([
            'account_id' => $user->account_id,
            'vault_id' => $vault->id,
            'first_name' => 'David',
            'last_name' => 'Wallace',
            ...$attributes,
        ]);

        return [$user, $david];
    }

    private function birthdayReminderOf(Contact $contact): Reminder
    {
        $field = Field::factory()->recurringDate()->create(['account_id' => $contact->account_id, 'key' => DefaultFieldEnum::Birthday->value]);
        $value = FieldValue::factory()->create([
            'valuable_id' => $contact->id,
            'field_id' => $field->id,
            'value_string' => null,
            'value_date' => '1958-06-12',
        ]);

        return Reminder::factory()->create(['field_value_id' => $value->id]);
    }
}
