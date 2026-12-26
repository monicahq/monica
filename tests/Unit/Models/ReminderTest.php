<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Models;

use App\Enums\ReminderInactiveReasonEnum;
use App\Models\Contact;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\Reminder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ReminderTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_keeps_only_the_rules_still_firing(): void
    {
        $firing = Reminder::factory()->create();
        Reminder::factory()->inactive(ReminderInactiveReasonEnum::FieldRemoved)->create();

        $this->assertEquals([$firing->id], Reminder::query()->active()->pluck('id')->all());
    }

    #[Test]
    public function it_keeps_only_the_rules_reading_no_sensitive_value(): void
    {
        $birthday = Reminder::factory()->create();
        $manual = Reminder::factory()->manual(Contact::factory()->create(), '2027-03-24')->create();

        $repeater = Field::factory()->repeater()->sensitive()->create();
        $inARepeater = Field::factory()->recurringDate()->create(['parent_field_id' => $repeater->id]);
        Reminder::factory()->create(['field_value_id' => FieldValue::factory()->recurringDate()->create(['field_id' => $inARepeater->id])->id]);

        $nowSensitive = FieldValue::factory()->recurringDate()->create();
        $leftOnTheOldField = Reminder::factory()->create(['field_value_id' => $nowSensitive->id]);
        $nowSensitive->update(['field_id' => Field::factory()->recurringDate()->sensitive()->create()->id]);

        $this->assertFalse($leftOnTheOldField->field->is_sensitive);
        $this->assertEqualsCanonicalizing([$birthday->id, $manual->id], Reminder::query()->withoutSensitiveValues()->pluck('id')->all());
    }
}
