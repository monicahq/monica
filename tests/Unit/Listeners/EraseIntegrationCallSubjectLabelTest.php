<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Listeners;

use App\Models\Contact;
use App\Models\IntegrationCall;
use App\Models\Location;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class EraseIntegrationCallSubjectLabelTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_erases_the_label_of_a_record_deleted_for_good(): void
    {
        $jim = User::factory()->create();
        $location = Location::factory()->create(['account_id' => $jim->account_id]);
        $call = $this->callAbout($jim, $location->getMorphClass(), $location->id, 'Schrute Farms barn');

        $location->delete();

        $this->assertDatabaseHas('integration_calls', ['id' => $call->id, 'subject_id' => $location->id, 'subject_label' => null]);
    }

    #[Test]
    public function it_keeps_the_label_of_a_record_in_the_trash_until_it_is_gone_for_good(): void
    {
        $jim = User::factory()->create();
        $contact = Contact::factory()->create(['account_id' => $jim->account_id]);
        $call = $this->callAbout($jim, $contact->getMorphClass(), $contact->id, 'Mose Schrute');

        $contact->delete();

        $this->assertDatabaseHas('integration_calls', ['id' => $call->id, 'subject_label' => 'Mose Schrute']);

        $contact->forceDelete();

        $this->assertDatabaseHas('integration_calls', ['id' => $call->id, 'subject_label' => null]);
    }

    private function callAbout(User $user, string $type, int $id, string $label): IntegrationCall
    {
        return IntegrationCall::factory()->create([
            'account_id' => $user->account_id,
            'user_id' => $user->id,
            'subject_type' => $type,
            'subject_id' => $id,
            'subject_label' => $label,
        ]);
    }
}
