<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Vaults;

use App\Models\Contact;
use App\Models\Group;
use App\Models\GroupMember;
use App\Models\LifeEvent;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class GroupLifeEventControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_records_an_activity_on_the_group_with_who_was_there(): void
    {
        Queue::fake();
        [$user, $vault, $group] = $this->partyPlanningCommittee();
        $angela = $this->memberNamed($group, 'Angela');
        $phyllis = $this->memberNamed($group, 'Phyllis');

        $response = $this->actingAs($user)->post(route('groups.lifeEvents.create', ['vault' => $vault, 'group' => $group]), [
            'life_event_type_id' => $this->lifeEventTypeAsking($user, 'Party')->id,
            'happened_on' => '2026-10-31',
            'title' => 'Halloween party',
            'participants' => [$angela->id, $phyllis->id],
        ]);

        $lifeEvent = LifeEvent::query()->where('group_id', $group->id)->firstOrFail();

        $response->assertRedirect(route('groups.show', ['vault' => $vault, 'group' => $group]));
        $response->assertSessionHas('lifeEventJustAdded', $lifeEvent->id);
        $this->assertEquals(2, $lifeEvent->participant_count);
    }

    #[Test]
    public function it_records_a_period_and_refuses_one_that_ends_before_it_starts(): void
    {
        Queue::fake();
        [$user, $vault, $group] = $this->partyPlanningCommittee();
        $url = route('groups.lifeEvents.create', ['vault' => $vault, 'group' => $group]);
        $payload = [
            'life_event_type_id' => $this->lifeEventTypeAsking($user, 'Retreat')->id,
            'happened_on' => '2026-10-29',
            'participants' => [$this->memberNamed($group, 'Angela')->id],
        ];

        $this->actingAs($user)->post($url, [...$payload, 'ended_on' => '2026-10-28'])
            ->assertSessionHasErrors('ended_on')
            ->assertSessionHasInput('ended_on', '2026-10-28');

        $this->actingAs($user)->post($url, [...$payload, 'ended_on' => '2026-10-31'])->assertSessionHasNoErrors();

        $this->assertEquals('2026-10-31', LifeEvent::query()->sole()->ended_on?->toDateString());
    }

    #[Test]
    public function it_refuses_an_activity_nobody_was_at(): void
    {
        [$user, $vault, $group] = $this->partyPlanningCommittee();

        $this->actingAs($user)->post(route('groups.lifeEvents.create', ['vault' => $vault, 'group' => $group]), [
            'life_event_type_id' => $this->lifeEventTypeAsking($user, 'Party')->id,
            'happened_on' => '2026-10-31',
            'participants' => [],
        ])->assertSessionHasErrors('participants');
    }

    #[Test]
    public function it_moves_the_focus_to_the_first_person_when_nobody_was_ticked(): void
    {
        [$user, $vault, $group] = $this->partyPlanningCommittee();
        $angela = $this->memberNamed($group, 'Angela');
        $this->memberNamed($group, 'Phyllis');
        $lifeEventType = $this->lifeEventTypeAsking($user, 'Party');
        $show = route('groups.show', ['vault' => $vault, 'group' => $group]);

        $this->actingAs($user)->get($show)->assertDontSee('autofocus', escape: false);

        $response = $this->from($show)->followingRedirects()->post(route('groups.lifeEvents.create', ['vault' => $vault, 'group' => $group]), [
            'life_event_type_id' => $lifeEventType->id,
            'happened_on' => '2026-10-31',
        ]);

        $response->assertSee('id="group-activity-participants-error"', escape: false);
        $this->assertMatchesRegularExpression("/<input[^>]*id=\"group-activity-participant-{$angela->id}\"[^>]*autofocus/", $response->getContent());
        $this->assertSame(1, substr_count($response->getContent(), 'autofocus='));
    }

    #[Test]
    public function it_does_not_find_an_participant_kept_in_another_vault(): void
    {
        [$user, $vault, $group] = $this->partyPlanningCommittee();
        $stranger = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => Vault::factory()->create(['account_id' => $user->account_id])->id]);

        $this->actingAs($user)->post(route('groups.lifeEvents.create', ['vault' => $vault, 'group' => $group]), [
            'life_event_type_id' => $this->lifeEventTypeAsking($user, 'Party')->id,
            'happened_on' => '2026-10-31',
            'participants' => [$stranger->id],
        ])->assertNotFound();
    }

    /** @return array{0: User, 1: Vault, 2: Group} */
    private function partyPlanningCommittee(): array
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        return [$user, $vault, Group::factory()->create(['vault_id' => $vault->id, 'name' => 'Party planning committee'])];
    }

    private function memberNamed(Group $group, string $firstName): Contact
    {
        $contact = Contact::factory()->create(['account_id' => $group->account_id, 'vault_id' => $group->vault_id, 'first_name' => $firstName]);
        GroupMember::factory()->create(['group_id' => $group->id, 'contact_id' => $contact->id]);

        return $contact;
    }
}
