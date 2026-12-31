<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\DestroyFieldValueRow;
use App\Enums\ReminderInactiveReasonEnum;
use App\Enums\UserActionEnum;
use App\Exceptions\NotEnoughRepetitions;
use App\Jobs\LogUserAction;
use App\Models\Contact;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\FieldValueRow;
use App\Models\File;
use App\Models\Reminder;
use App\Models\ReminderOccurrence;
use App\Models\User;
use App\Models\ValueList;
use App\Models\ValueListItem;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class DestroyFieldValueRowTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_removes_a_repetition_and_what_was_filled_in_on_it(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $contact = $this->contactOf($user);
        $field = Field::factory()->repeater()->create([
            'account_id' => $user->account_id,
            'label' => 'Phone numbers',
        ]);
        $row = $this->rowOn($user, $contact, $field);
        $value = FieldValue::factory()->create([
            'account_id' => $user->account_id,
            'vault_id' => $contact->vault_id,
            'valuable_type' => Contact::class,
            'valuable_id' => $contact->id,
            'field_value_row_id' => $row->id,
        ]);

        new DestroyFieldValueRow(user: $user, row: $row)->execute();

        $this->assertModelMissing($row);
        $this->assertModelMissing($value);

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::FieldValueRowDeletion
                && $job->parameters === ['label' => 'Phone numbers', 'name' => 'Pam Beesly'],
        );
    }

    #[Test]
    public function it_lets_go_of_the_files_the_repetition_held(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $contact = $this->contactOf($user);
        $row = $this->rowOn($user, $contact);
        $file = File::factory()->create([
            'account_id' => $user->account_id,
            'vault_id' => $contact->vault_id,
            'reference_count' => 1,
        ]);
        FieldValue::factory()->create([
            'account_id' => $user->account_id,
            'vault_id' => $contact->vault_id,
            'valuable_type' => Contact::class,
            'valuable_id' => $contact->id,
            'field_value_row_id' => $row->id,
            'value_string' => null,
            'value_file_id' => $file->id,
        ]);

        new DestroyFieldValueRow(user: $user, row: $row)->execute();

        $file->refresh();

        $this->assertSame(0, $file->reference_count);
        $this->assertInstanceOf(CarbonImmutable::class, $file->orphaned_at);
        $this->assertDatabaseHas('files', ['id' => $file->id, 'deleted_at' => null]);
    }

    #[Test]
    public function it_gives_back_the_count_the_repetition_was_holding_on_chosen_items(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $contact = $this->contactOf($user);
        $list = ValueList::factory()->create(['account_id' => $user->account_id]);
        $single = ValueListItem::factory()->create([
            'account_id' => $user->account_id,
            'value_list_id' => $list->id,
            'usage_count' => 1,
        ]);
        $multiple = ValueListItem::factory()->create([
            'account_id' => $user->account_id,
            'value_list_id' => $list->id,
            'usage_count' => 1,
        ]);
        $row = $this->rowOn($user, $contact);
        FieldValue::factory()->create([
            'account_id' => $user->account_id,
            'vault_id' => $contact->vault_id,
            'valuable_type' => Contact::class,
            'valuable_id' => $contact->id,
            'field_value_row_id' => $row->id,
            'value_string' => null,
            'value_list_item_id' => $single->id,
        ]);
        FieldValue::factory()->create([
            'account_id' => $user->account_id,
            'vault_id' => $contact->vault_id,
            'valuable_type' => Contact::class,
            'valuable_id' => $contact->id,
            'field_value_row_id' => $row->id,
            'value_string' => null,
            'value_list_item_ids' => [$multiple->id],
        ]);

        new DestroyFieldValueRow(user: $user, row: $row)->execute();

        $this->assertSame(0, $single->fresh()->usage_count);
        $this->assertSame(0, $multiple->fresh()->usage_count);
    }

    #[Test]
    public function it_silences_the_reminder_reading_a_date_of_the_repetition(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $contact = $this->contactOf($user);
        $row = $this->rowOn($user, $contact);
        $value = FieldValue::factory()->recurringDate()->create([
            'account_id' => $user->account_id,
            'vault_id' => $contact->vault_id,
            'valuable_type' => Contact::class,
            'valuable_id' => $contact->id,
            'field_value_row_id' => $row->id,
        ]);
        $reminder = Reminder::factory()->for($value, 'fieldValue')->create();
        $ahead = ReminderOccurrence::factory()->for($reminder)->daysFromNow(3)->create();

        new DestroyFieldValueRow(user: $user, row: $row)->execute();

        $this->assertModelMissing($value);
        $this->assertDatabaseHas('reminders', [
            'id' => $reminder->id,
            'field_value_id' => null,
            'is_active' => false,
            'inactive_reason' => ReminderInactiveReasonEnum::ValueCleared->value,
        ]);
        $this->assertInstanceOf(CarbonImmutable::class, $ahead->refresh()->cancelled_at);
    }

    #[Test]
    public function it_numbers_the_repetitions_that_are_left_from_one_again(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $contact = $this->contactOf($user);
        $field = Field::factory()->repeater()->create(['account_id' => $user->account_id]);
        $first = $this->rowOn($user, $contact, $field, 1);
        $second = $this->rowOn($user, $contact, $field, 2);
        $third = $this->rowOn($user, $contact, $field, 3);

        new DestroyFieldValueRow(user: $user, row: $second)->execute();

        $this->assertSame(1, $first->fresh()->position);
        $this->assertSame(2, $third->fresh()->position);
    }

    #[Test]
    public function it_refuses_to_leave_fewer_repetitions_than_the_field_asks_for(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $contact = $this->contactOf($user);
        $field = Field::factory()->repeater()->create([
            'account_id' => $user->account_id,
            'repeat_min' => 1,
        ]);
        $row = $this->rowOn($user, $contact, $field);

        $this->expectException(NotEnoughRepetitions::class);

        new DestroyFieldValueRow(user: $user, row: $row)->execute();
    }

    #[Test]
    public function it_refuses_a_repetition_in_another_account(): void
    {
        Queue::fake();

        $user = User::factory()->create();

        $this->expectException(ModelNotFoundException::class);

        new DestroyFieldValueRow(user: $user, row: FieldValueRow::factory()->create())->execute();
    }

    private function contactOf(User $user): Contact
    {
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        return Contact::factory()->create([
            'account_id' => $user->account_id,
            'vault_id' => $vault->id,
            'first_name' => 'Pam',
            'last_name' => 'Beesly',
        ]);
    }

    private function rowOn(User $user, Contact $contact, ?Field $field = null, int $position = 1): FieldValueRow
    {
        return FieldValueRow::factory()->create([
            'account_id' => $user->account_id,
            'valuable_type' => Contact::class,
            'valuable_id' => $contact->id,
            'field_id' => $field->id ?? Field::factory()->repeater()->create(['account_id' => $user->account_id])->id,
            'position' => $position,
        ]);
    }

    #[Test]
    public function it_sends_the_record_to_search_again(): void
    {
        Queue::fake();
        $engine = $this->useRecordingSearchEngine();

        $user = User::factory()->create();
        $contact = $this->contactOf($user);
        $row = $this->rowOn($user, $contact);
        $engine->forget();

        new DestroyFieldValueRow(user: $user, row: $row)->execute();

        $this->assertTrue($engine->wasSent($contact));
    }
}
