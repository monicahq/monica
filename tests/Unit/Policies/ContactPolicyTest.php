<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Policies;

use App\Models\Contact;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ContactPolicyTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_allows_another_contact_below_the_ceiling(): void
    {
        config(['monica.free_contact_limit' => 2]);

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);

        $this->assertTrue(Gate::forUser($user)->allows('create', Contact::class));
    }

    #[Test]
    public function it_refuses_another_contact_at_the_ceiling(): void
    {
        config(['monica.free_contact_limit' => 1]);

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);

        $response = Gate::forUser($user)->inspect('create', Contact::class);

        $this->assertTrue($response->denied());
    }

    #[Test]
    public function it_allows_another_contact_when_the_instance_meters_nobody(): void
    {
        config(['monica.self_hosted' => true, 'monica.free_contact_limit' => 1]);

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);

        $this->assertTrue(Gate::forUser($user)->allows('create', Contact::class));
    }

    #[Test]
    public function it_refuses_deleting_the_contact_representing_the_account_holder(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $me = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'is_me' => true]);

        $response = Gate::forUser($user)->inspect('delete', $me);

        $this->assertTrue($response->denied());
    }

    #[Test]
    public function it_allows_deleting_any_other_contact(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $dwight = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);

        $this->assertTrue(Gate::forUser($user)->allows('delete', $dwight));
    }

    #[Test]
    public function it_refuses_when_nobody_is_signed_in(): void
    {
        config(['monica.self_hosted' => true]);

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $dwight = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);

        $this->assertFalse(Gate::forUser(null)->allows('create', Contact::class));
        $this->assertFalse(Gate::forUser(null)->allows('delete', $dwight));
    }

    #[Test]
    public function it_allows_making_any_other_contact_partial(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $toby = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);

        $this->assertTrue(Gate::forUser($user)->allows('demote', $toby));
    }

    #[Test]
    public function it_refuses_making_the_contact_representing_the_account_holder_partial(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $me = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'is_me' => true]);

        $response = Gate::forUser($user)->inspect('demote', $me);

        $this->assertTrue($response->denied());
    }

    #[Test]
    public function it_refuses_making_an_archived_contact_partial(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $toby = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'is_archived' => true]);

        $this->assertTrue(Gate::forUser($user)->inspect('demote', $toby)->denied());
    }

    #[Test]
    public function it_refuses_making_a_contact_partial_when_nobody_is_signed_in(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $toby = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);

        $this->assertFalse(Gate::forUser(null)->allows('demote', $toby));
    }

    #[Test]
    public function it_allows_saying_the_user_missed_a_life_event_recorded_on_somebody_else(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $jim = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);

        $this->assertTrue(Gate::forUser($user)->allows('recordAbsence', $jim));
    }

    #[Test]
    public function it_refuses_saying_the_user_missed_a_life_event_recorded_on_their_own_contact(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $me = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'is_me' => true]);

        $response = Gate::forUser($user)->inspect('recordAbsence', $me);

        $this->assertTrue($response->denied());
        $this->assertSame('This is the contact that represents you, so you were there.', $response->message());
    }

    #[Test]
    public function it_refuses_saying_the_user_missed_a_life_event_when_nobody_is_signed_in(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $jim = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);

        $this->assertFalse(Gate::forUser(null)->allows('recordAbsence', $jim));
    }

    #[Test]
    public function it_allows_keeping_in_touch_with_any_other_contact(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $jim = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);

        $this->assertTrue(Gate::forUser($user)->allows('keepInTouch', $jim));
    }

    #[Test]
    public function it_refuses_keeping_in_touch_with_the_contact_representing_the_account_holder(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $me = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'is_me' => true]);

        $response = Gate::forUser($user)->inspect('keepInTouch', $me);

        $this->assertTrue($response->denied());
        $this->assertSame('This is the contact that represents you, so there is nobody to reconnect with.', $response->message());
    }

    #[Test]
    public function it_refuses_keeping_in_touch_with_an_archived_contact(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $toby = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'is_archived' => true]);

        $this->assertTrue(Gate::forUser($user)->inspect('keepInTouch', $toby)->denied());
    }

    #[Test]
    public function it_refuses_keeping_in_touch_with_a_partial_contact(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $roy = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'is_partial' => true]);

        $this->assertTrue(Gate::forUser($user)->inspect('keepInTouch', $roy)->denied());
    }

    #[Test]
    public function it_refuses_keeping_in_touch_with_a_contact_in_the_trash(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $jan = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);
        $jan->delete();

        $this->assertTrue(Gate::forUser($user)->inspect('keepInTouch', $jan)->denied());
    }

    #[Test]
    public function it_refuses_keeping_in_touch_when_nobody_is_signed_in(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $jim = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);

        $this->assertFalse(Gate::forUser(null)->allows('keepInTouch', $jim));
    }

    #[Test]
    public function it_refuses_keeping_in_touch_with_a_deceased_contact(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $david = Contact::factory()->deceased()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'David', 'last_name' => 'Wallace']);

        $response = Gate::forUser($user)->inspect('keepInTouch', $david);

        $this->assertTrue($response->denied());
        $this->assertSame('David Wallace is marked as deceased, so Keep in touch is paused. Their setting is kept.', $response->message());
    }

    #[Test]
    public function it_allows_marking_any_other_contact_as_deceased(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $david = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);

        $this->assertTrue(Gate::forUser($user)->allows('markAsDeceased', $david));
    }

    #[Test]
    public function it_refuses_marking_the_contact_representing_the_account_holder_as_deceased(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $me = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'is_me' => true]);

        $response = Gate::forUser($user)->inspect('markAsDeceased', $me);

        $this->assertTrue($response->denied());
        $this->assertSame('This is the contact that represents you.', $response->message());
    }

    #[Test]
    public function it_refuses_marking_a_contact_already_marked_as_deceased(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $david = Contact::factory()->deceased()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);

        $this->assertTrue(Gate::forUser($user)->inspect('markAsDeceased', $david)->denied());
    }

    #[Test]
    public function it_refuses_marking_as_deceased_when_nobody_is_signed_in(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $david = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);

        $this->assertFalse(Gate::forUser(null)->allows('markAsDeceased', $david));
    }
}
