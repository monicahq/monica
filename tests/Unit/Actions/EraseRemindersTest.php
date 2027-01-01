<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\EraseReminders;
use App\Models\Contact;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\Reminder;
use App\Models\TaskGeneration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class EraseRemindersTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function the_tasks_of_a_sensitive_date_stay_marked_once_their_reminder_is_gone(): void
    {
        $kevin = Contact::factory()->create();
        $field = Field::factory()->recurringDate()->create(['account_id' => $kevin->account_id]);
        $value = FieldValue::factory()->recurringDate('2010-04-17')->create(['valuable_id' => $kevin->id, 'field_id' => $field->id]);
        $sensitive = TaskGeneration::factory()->create(['reminder_id' => Reminder::factory()->create(['field_value_id' => $value->id])->id]);
        $ordinary = TaskGeneration::factory()->create(['reminder_id' => Reminder::factory()->manual($kevin, '2027-02-10')->create()->id]);
        $field->update(['is_sensitive' => true]);

        new EraseReminders(Reminder::withTrashed()->where('vault_id', $kevin->vault_id))->execute();

        $this->assertSame(0, Reminder::withTrashed()->count());
        $this->assertTrue($sensitive->task->refresh()->is_sensitive);
        $this->assertFalse($ordinary->task->refresh()->is_sensitive);
    }
}
