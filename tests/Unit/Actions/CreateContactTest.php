<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\CreateContact;
use App\Enums\AccountImportStatusEnum;
use App\Enums\ContactNameKindEnum;
use App\Enums\NameOrderEnum;
use App\Enums\UserActionEnum;
use App\Exceptions\VaultAlreadyHasAMeContact;
use App\Exceptions\VaultHasNoContactDefault;
use App\Jobs\DetectDuplicateContacts;
use App\Jobs\LogUserAction;
use App\Models\Account;
use App\Models\AccountImport;
use App\Models\Contact;
use App\Models\ContactSlugReservation;
use App\Models\StructureVersion;
use App\Models\Template;
use App\Models\User;
use App\Models\Vault;
use App\Models\VaultDefaultTemplate;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class CreateContactTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_writes_a_contact_down(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $version = $this->publishedContactVersion($user->account);

        $contact = new CreateContact(
            user: $user,
            vault: $vault,
            structureVersion: $version,
            prefix: 'Mr',
            firstName: 'Michael',
            middleName: 'Gary',
            lastName: 'Scott',
            suffix: 'Jr',
            nickname: 'Prison Mike',
            nameOrder: NameOrderEnum::GivenFirst,
        )->execute();

        $this->assertInstanceOf(Contact::class, $contact);
        $this->assertDatabaseHas('contacts', [
            'id' => $contact->id,
            'account_id' => $user->account_id,
            'vault_id' => $vault->id,
            'structure_version_id' => $version->id,
            'prefix' => 'Mr',
            'first_name' => 'Michael',
            'middle_name' => 'Gary',
            'last_name' => 'Scott',
            'suffix' => 'Jr',
            'nickname' => 'Prison Mike',
            'name_order' => NameOrderEnum::GivenFirst->value,
            'sort_name' => 'scott michael gary',
            'is_me' => false,
            'is_partial' => false,
            'is_archived' => false,
            'is_favourite' => false,
            'life_event_count' => 0,
        ]);

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::ContactCreation
                && $job->account->id === $user->account_id
                && $job->user->id === $user->id
                && $job->vault->id === $vault->id
                && $job->isAbout($contact)
                && $job->parameters === ['name' => 'Michael Gary Scott'],
        );

        $this->assertDatabaseHas('getting_started_completions', ['user_id' => $user->id, 'step' => 'first_contact']);
    }

    #[Test]
    public function it_starts_the_contact_on_the_template_the_vault_defaults_to(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $version = $this->publishedContactVersion($user->account);
        VaultDefaultTemplate::factory()->create([
            'account_id' => $user->account_id,
            'vault_id' => $vault->id,
            'structure_version_id' => $version->id,
        ]);

        $contact = new CreateContact(
            user: $user,
            vault: $vault,
            firstName: 'Michael',
            lastName: 'Scott',
        )->execute();

        $this->assertEquals($version->id, $contact->structure_version_id);
        $this->assertSame(1, $version->fresh()->record_count);
    }

    #[Test]
    public function it_prefers_the_version_it_is_given_to_the_one_the_vault_defaults_to(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        VaultDefaultTemplate::factory()->create([
            'account_id' => $user->account_id,
            'vault_id' => $vault->id,
            'structure_version_id' => $this->publishedContactVersion($user->account)->id,
        ]);
        $chosen = $this->publishedContactVersion($user->account);

        $contact = new CreateContact(
            user: $user,
            vault: $vault,
            structureVersion: $chosen,
            firstName: 'Michael',
            lastName: 'Scott',
        )->execute();

        $this->assertEquals($chosen->id, $contact->structure_version_id);
    }

    #[Test]
    public function it_refuses_a_vault_with_nothing_for_a_new_contact_to_start_from(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $this->expectException(VaultHasNoContactDefault::class);

        new CreateContact(user: $user, vault: $vault, firstName: 'Michael')->execute();
    }

    #[Test]
    public function it_counts_the_contact_in_the_vault_and_on_the_version(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id, 'contact_count' => 4]);
        $version = $this->publishedContactVersion($user->account);

        new CreateContact(
            user: $user,
            vault: $vault,
            structureVersion: $version,
            firstName: 'Jim',
            lastName: 'Halpert',
        )->execute();

        $this->assertSame(5, $vault->fresh()->contact_count);
        $this->assertSame(1, $version->fresh()->record_count);
    }

    #[Test]
    public function it_writes_down_somebody_who_was_only_mentioned(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $contact = new CreateContact(
            user: $user,
            vault: $vault,
            structureVersion: $this->publishedContactVersion($user->account),
            firstName: 'Jack',
            isPartial: true,
        )->execute();

        $this->assertTrue($contact->is_partial);
        $this->assertEquals('jack', $contact->sort_name);

        $this->assertDatabaseCount('getting_started_completions', 0);
    }

    #[Test]
    public function it_writes_down_the_contact_representing_the_user(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $contact = new CreateContact(
            user: $user,
            vault: $vault,
            structureVersion: $this->publishedContactVersion($user->account),
            firstName: 'Michael',
            lastName: 'Scott',
            isMe: true,
        )->execute();

        $this->assertTrue($contact->is_me);

        $this->assertDatabaseCount('getting_started_completions', 0);
    }

    #[Test]
    public function it_refuses_a_second_contact_representing_the_user_in_the_same_vault(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        Contact::factory()->me()->create(['vault_id' => $vault->id, 'account_id' => $user->account_id]);

        $this->expectException(VaultAlreadyHasAMeContact::class);

        new CreateContact(
            user: $user,
            vault: $vault,
            structureVersion: $this->publishedContactVersion($user->account),
            firstName: 'Michael',
            lastName: 'Scott',
            isMe: true,
        )->execute();
    }

    #[Test]
    public function it_lets_each_vault_hold_its_own_contact_representing_the_user(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $family = Vault::factory()->create(['account_id' => $user->account_id]);
        $work = Vault::factory()->create(['account_id' => $user->account_id]);
        $version = $this->publishedContactVersion($user->account);

        Contact::factory()->me()->create(['vault_id' => $family->id, 'account_id' => $user->account_id]);

        $contact = new CreateContact(
            user: $user,
            vault: $work,
            structureVersion: $version,
            firstName: 'Michael',
            lastName: 'Scott',
            isMe: true,
        )->execute();

        $this->assertTrue($contact->is_me);
        $this->assertEquals($work->id, $contact->vault_id);
    }

    #[Test]
    public function it_writes_down_somebody_whose_name_is_not_known(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $contact = new CreateContact(
            user: $user,
            vault: $vault,
            structureVersion: $this->publishedContactVersion($user->account),
            prefix: 'Dr',
            isPartial: true,
        )->execute();

        $this->assertTrue($contact->isNameless());
        $this->assertTrue($contact->is_partial);
        $this->assertDatabaseHas('contacts', ['id' => $contact->id, 'first_name' => null, 'last_name' => null]);
    }

    #[Test]
    public function it_refuses_a_vault_in_another_account(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create();

        $this->expectException(ModelNotFoundException::class);

        new CreateContact(
            user: $user,
            vault: $vault,
            structureVersion: $this->publishedContactVersion($user->account),
            firstName: 'Dwight',
        )->execute();
    }

    #[Test]
    public function it_refuses_a_structure_version_in_another_account(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $this->expectException(ModelNotFoundException::class);

        new CreateContact(
            user: $user,
            vault: $vault,
            structureVersion: $this->publishedContactVersion(Account::factory()->create()),
            firstName: 'Dwight',
        )->execute();
    }

    #[Test]
    public function it_refuses_a_template_that_does_not_describe_a_contact(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $template = Template::factory()->forEntity()->create(['account_id' => $user->account_id]);
        $version = StructureVersion::factory()->published()->create(['structure_id' => $template->structure->id]);

        $this->expectException(InvalidArgumentException::class);

        new CreateContact(
            user: $user,
            vault: $vault,
            structureVersion: $version,
            firstName: 'Dwight',
        )->execute();
    }

    #[Test]
    public function it_refuses_a_version_that_is_still_a_draft(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $template = Template::factory()->create(['account_id' => $user->account_id]);
        $version = StructureVersion::factory()->create(['structure_id' => $template->structure->id]);

        $this->expectException(InvalidArgumentException::class);

        new CreateContact(
            user: $user,
            vault: $vault,
            structureVersion: $version,
            firstName: 'Dwight',
        )->execute();
    }

    #[Test]
    public function it_refuses_a_contact_past_the_ceiling_of_the_free_offer(): void
    {
        Queue::fake();
        config(['monica.free_contact_limit' => 1]);

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $version = $this->publishedContactVersion($user->account);
        Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);

        $this->expectException(AuthorizationException::class);

        new CreateContact(user: $user, vault: $vault, structureVersion: $version, firstName: 'Pam')->execute();
    }

    #[Test]
    public function it_counts_archived_contacts_in_every_vault_of_the_account(): void
    {
        Queue::fake();
        config(['monica.free_contact_limit' => 1]);

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $elsewhere = Vault::factory()->create(['account_id' => $user->account_id]);
        $version = $this->publishedContactVersion($user->account);
        Contact::factory()->archived()->create(['account_id' => $user->account_id, 'vault_id' => $elsewhere->id]);

        $this->expectException(AuthorizationException::class);

        new CreateContact(user: $user, vault: $vault, structureVersion: $version, firstName: 'Pam')->execute();
    }

    #[Test]
    public function it_leaves_the_me_contact_and_partial_contacts_out_of_the_count_and_never_refuses_them(): void
    {
        Queue::fake();
        config(['monica.free_contact_limit' => 1]);

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $version = $this->publishedContactVersion($user->account);
        Contact::factory()->me()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);
        Contact::factory()->partial()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);

        $pam = new CreateContact(user: $user, vault: $vault, structureVersion: $version, firstName: 'Pam')->execute();
        $partial = new CreateContact(user: $user, vault: $vault, structureVersion: $version, firstName: 'Bob', isPartial: true)->execute();

        $this->assertInstanceOf(Contact::class, $pam);
        $this->assertInstanceOf(Contact::class, $partial);
    }

    #[Test]
    public function it_locks_the_account_before_writing_a_partial_contact(): void
    {
        if (DB::connection()->getDriverName() === 'sqlite') {
            $this->markTestSkipped('SQLite has no row locks.');
        }

        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $version = $this->publishedContactVersion($user->account);

        $steps = [];
        DB::listen(function (QueryExecuted $query) use (&$steps): void {
            if (preg_match('/^select \* from [`"]accounts[`"] .* for update$/', $query->sql) === 1) {
                $steps[] = 'lock the account';
            }

            if (preg_match('/^insert into [`"]contacts[`"]/', $query->sql) === 1) {
                $steps[] = 'write the contact';
            }
        });

        new CreateContact(user: $user, vault: $vault, structureVersion: $version, firstName: 'Bob', lastName: 'Vance', isPartial: true)->execute();

        $this->assertSame(['lock the account', 'write the contact'], $steps);
    }

    #[Test]
    public function it_lifts_the_ceiling_with_full_access(): void
    {
        Queue::fake();
        config(['monica.free_contact_limit' => 1]);

        $user = User::factory()->create();
        $this->subscribeAccount($user->account);
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $version = $this->publishedContactVersion($user->account);
        Contact::factory()->count(2)->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);

        $contact = new CreateContact(user: $user, vault: $vault, structureVersion: $version, firstName: 'Pam')->execute();

        $this->assertInstanceOf(Contact::class, $contact);
    }

    #[Test]
    public function it_never_caps_a_self_hosted_instance(): void
    {
        Queue::fake();
        config(['monica.free_contact_limit' => 1, 'monica.self_hosted' => true]);

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $version = $this->publishedContactVersion($user->account);
        Contact::factory()->count(2)->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);

        $contact = new CreateContact(user: $user, vault: $vault, structureVersion: $version, firstName: 'Pam')->execute();

        $this->assertInstanceOf(Contact::class, $contact);
    }

    #[Test]
    public function it_looks_for_no_duplicate_while_an_import_writes_into_the_vault(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $scranton = Vault::factory()->create(['account_id' => $user->account_id]);
        AccountImport::factory()->create(['user_id' => $user->id, 'status' => AccountImportStatusEnum::Writing, 'vault_id' => $scranton->id]);

        new CreateContact(user: $user, vault: $scranton, structureVersion: $this->publishedContactVersion($user->account), firstName: 'Dwight', lastName: 'Schrute')->execute();

        Queue::assertNotPushed(DetectDuplicateContacts::class);
    }

    #[Test]
    public function it_looks_for_duplicates_while_an_import_writes_into_another_vault_of_the_account(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $scranton = Vault::factory()->create(['account_id' => $user->account_id]);
        $stamford = Vault::factory()->create(['account_id' => $user->account_id]);
        AccountImport::factory()->create(['user_id' => $user->id, 'status' => AccountImportStatusEnum::Writing, 'vault_id' => $stamford->id]);

        $dwight = new CreateContact(user: $user, vault: $scranton, structureVersion: $this->publishedContactVersion($user->account), firstName: 'Dwight', lastName: 'Schrute')->execute();

        Queue::assertPushedOn('low', DetectDuplicateContacts::class, fn (DetectDuplicateContacts $job): bool => $job->uniqueId() === $dwight->getMorphClass().':'.$dwight->id);
    }

    #[Test]
    public function it_reserves_only_the_slug_built_from_the_name(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $version = $this->publishedContactVersion($user->account);

        $contact = new CreateContact(
            user: $user,
            vault: $vault,
            structureVersion: $version,
            firstName: 'Creed',
            lastName: 'Bratton',
        )->execute();

        $this->assertSame('creed-bratton', $contact->slug);
        $this->assertSame(['creed-bratton'], $contact->slugReservations()->pluck('slug')->all());
    }

    private function publishedContactVersion(Account $account): StructureVersion
    {
        $template = Template::factory()->create(['account_id' => $account->id]);

        return StructureVersion::factory()->published()->create(['structure_id' => $template->structure->id]);
    }

    #[Test]
    public function it_writes_the_name_as_the_first_way_it_is_written_and_shows_it(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $version = $this->publishedContactVersion($user->account);

        $contact = new CreateContact(
            user: $user,
            vault: $vault,
            structureVersion: $version,
            firstName: 'Jim',
            lastName: 'Halpert',
        )->execute();

        $this->assertDatabaseHas('contact_name_representations', [
            'contact_id' => $contact->id,
            'kind' => ContactNameKindEnum::Written->value,
            'given_name' => 'Jim',
            'family_name' => 'Halpert',
            'position' => 1,
        ]);
        $this->assertSame($contact->nameRepresentations()->sole()->id, $contact->display_name_representation_id);
        $this->assertSame('Jim Halpert', $contact->name);
    }

    #[Test]
    public function it_reserves_only_the_address_built_from_the_name(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $version = $this->publishedContactVersion($user->account);

        $contact = new CreateContact(
            user: $user,
            vault: $vault,
            structureVersion: $version,
            firstName: 'Jim',
            lastName: 'Halpert',
        )->execute();

        $this->assertSame('jim-halpert', $contact->slug);
        $this->assertSame(['jim-halpert'], ContactSlugReservation::query()->where('contact_id', $contact->id)->pluck('slug')->all());
    }

    #[Test]
    public function it_writes_down_somebody_whose_name_is_not_known_yet_with_no_way_of_writing_it(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $version = $this->publishedContactVersion($user->account);

        $contact = new CreateContact(user: $user, vault: $vault, structureVersion: $version, isPartial: true)->execute();

        $this->assertSame(0, $contact->nameRepresentations()->count());
        $this->assertNull($contact->display_name_representation_id);
        $this->assertTrue($contact->isNameless());
    }

    #[Test]
    public function it_writes_several_ways_of_writing_the_name_at_once(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $version = $this->publishedContactVersion($user->account);

        $contact = new CreateContact(
            user: $user,
            vault: $vault,
            structureVersion: $version,
            nameRepresentations: [
                ['kind' => 'written', 'language' => 'ko', 'script' => 'Hang', 'formatted_name' => '김민지'],
                ['kind' => 'transliteration', 'language' => 'ko', 'script' => 'Latn', 'formatted_name' => 'Kim Min-ji'],
            ],
            display: 1,
        )->execute();

        $this->assertSame(2, $contact->nameRepresentations()->count());
        $this->assertSame('Kim Min-ji', $contact->name);
    }
}
