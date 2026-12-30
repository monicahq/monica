<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\UpdateContactGroups;
use App\Models\Contact;
use App\Models\Group;
use App\Models\GroupMember;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class UpdateContactGroupsTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_adds_somebody_to_the_groups_ticked_and_takes_them_out_of_the_others_today(): void
    {
        Queue::fake();
        CarbonImmutable::setTestNow('2026-10-31');
        [$user, $vault, $jim] = $this->jim();
        $finerThings = Group::factory()->create(['vault_id' => $vault->id, 'name' => 'Finer things club']);
        $salesTeam = Group::factory()->create(['vault_id' => $vault->id, 'name' => 'Sales team']);
        $stamford = Group::factory()->create(['vault_id' => $vault->id, 'name' => 'Stamford branch']);
        GroupMember::factory()->create(['group_id' => $salesTeam->id, 'contact_id' => $jim->id, 'joined_on' => '2005-03-24']);
        GroupMember::factory()->create(['group_id' => $stamford->id, 'contact_id' => $jim->id, 'joined_on' => '2007-01-01']);

        new UpdateContactGroups(user: $user, vault: $vault, contact: $jim, groups: new Collection([$finerThings, $salesTeam]))->execute();

        $this->assertDatabaseHas('group_members', ['group_id' => $finerThings->id, 'contact_id' => $jim->id, 'left_on' => null]);
        $this->assertSame('2026-10-31', GroupMember::query()->where('group_id', $finerThings->id)->sole()->joined_on->format('Y-m-d'));
        $this->assertNull(GroupMember::query()->where('group_id', $salesTeam->id)->sole()->left_on);
        $this->assertSame('2026-10-31', GroupMember::query()->where('group_id', $stamford->id)->sole()->left_on->format('Y-m-d'));
    }

    /** @return array<string, array{string, string, string}> */
    public static function daysOfTheUser(): array
    {
        return [
            'east of UTC, already tomorrow' => ['2026-12-21 20:00:00', 'Asia/Tokyo', '2026-12-22'],
            'west of UTC, still yesterday' => ['2026-12-22 05:00:00', 'America/Los_Angeles', '2026-12-21'],
        ];
    }

    #[Test]
    #[DataProvider('daysOfTheUser')]
    public function it_uses_the_day_of_the_user_to_join_and_leave_groups(string $now, string $timezone, string $today): void
    {
        Queue::fake();
        CarbonImmutable::setTestNow($now);
        [$user, $vault, $jim] = $this->jim();
        $user->update(['timezone' => $timezone]);
        $finerThings = Group::factory()->create(['vault_id' => $vault->id, 'name' => 'Finer things club']);
        $salesTeam = Group::factory()->create(['vault_id' => $vault->id, 'name' => 'Sales team']);
        GroupMember::factory()->create(['group_id' => $salesTeam->id, 'contact_id' => $jim->id, 'joined_on' => $today]);

        new UpdateContactGroups(user: $user, vault: $vault, contact: $jim, groups: new Collection([$finerThings]))->execute();

        $this->assertSame($today, GroupMember::query()->where('group_id', $finerThings->id)->sole()->joined_on->format('Y-m-d'));
        $this->assertSame($today, GroupMember::query()->where('group_id', $salesTeam->id)->sole()->left_on->format('Y-m-d'));
    }

    #[Test]
    public function it_never_takes_somebody_out_of_a_group_before_the_day_they_joined_it(): void
    {
        Queue::fake();
        CarbonImmutable::setTestNow('2026-12-22 05:00:00');
        [$user, $vault, $jim] = $this->jim();
        $user->update(['timezone' => 'America/Los_Angeles']);
        $salesTeam = Group::factory()->create(['vault_id' => $vault->id, 'name' => 'Sales team']);
        GroupMember::factory()->create(['group_id' => $salesTeam->id, 'contact_id' => $jim->id, 'joined_on' => '2026-12-22']);

        new UpdateContactGroups(user: $user, vault: $vault, contact: $jim, groups: new Collection)->execute();

        $this->assertSame('2026-12-22', GroupMember::query()->where('group_id', $salesTeam->id)->sole()->left_on->format('Y-m-d'));
    }

    #[Test]
    public function it_leaves_a_membership_that_already_ended_as_it_is(): void
    {
        Queue::fake();
        [$user, $vault, $jim] = $this->jim();
        $stamford = Group::factory()->create(['vault_id' => $vault->id]);
        GroupMember::factory()->create(['group_id' => $stamford->id, 'contact_id' => $jim->id, 'left_on' => '2007-12-01']);

        new UpdateContactGroups(user: $user, vault: $vault, contact: $jim, groups: new Collection)->execute();

        $this->assertSame('2007-12-01', GroupMember::query()->where('group_id', $stamford->id)->sole()->left_on->format('Y-m-d'));
    }

    #[Test]
    public function it_refuses_a_group_of_another_vault(): void
    {
        $this->expectException(ModelNotFoundException::class);

        [$user, $vault, $jim] = $this->jim();
        $elsewhere = Group::factory()->create(['vault_id' => Vault::factory()->create(['account_id' => $user->account_id])->id]);

        new UpdateContactGroups(user: $user, vault: $vault, contact: $jim, groups: new Collection([$elsewhere]))->execute();
    }

    /** @return array{0: User, 1: Vault, 2: Contact} */
    private function jim(): array
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        return [$user, $vault, Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Jim'])];
    }
}
