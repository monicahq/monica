<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\DestroyAccount;
use App\Enums\MeasurementEnum;
use App\Exceptions\AccountDeletionFailed;
use App\Exceptions\ProviderUnreachable;
use App\Helpers\Measurement;
use App\Models\Account;
use App\Models\AccountExport;
use App\Models\AccountImport;
use App\Models\Administrator;
use App\Models\Contact;
use App\Models\EmailSent;
use App\Models\Entity;
use App\Models\EntityType;
use App\Models\FieldValue;
use App\Models\File;
use App\Models\Log;
use App\Models\MagicLink;
use App\Models\MarketplaceInstallation;
use App\Models\MarketplaceListing;
use App\Models\MarketplaceListingVersion;
use App\Models\Payment;
use App\Models\RecordSnapshot;
use App\Models\StructureVersion;
use App\Models\SupportAttachment;
use App\Models\SupportMessage;
use App\Models\SupportRequest;
use App\Models\Template;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\Vault;
use App\Models\VaultDefaultTemplate;
use App\Notifications\TestimonialRemovalRequested;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Laravel\Pennant\Feature;
use Mockery;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use RuntimeException;
use Tests\Fixtures\Features\ExampleCapability;
use Tests\TestCase;

final class DestroyAccountTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_takes_everything_under_the_account_with_it(): void
    {
        $account = Account::factory()->create();
        $user = User::factory()->create(['account_id' => $account->id]);
        $log = Log::factory()->create(['account_id' => $account->id, 'user_id' => $user->id]);
        $emailSent = EmailSent::factory()->create(['account_id' => $account->id, 'user_id' => $user->id]);
        $magicLink = MagicLink::factory()->create(['user_id' => $user->id]);
        $apiKey = $user->createToken('Dundie awards bot')->accessToken;

        new DestroyAccount(account: $account)->execute();

        $this->assertModelMissing($account);
        $this->assertModelMissing($user);
        $this->assertModelMissing($log);
        $this->assertModelMissing($emailSent);
        $this->assertModelMissing($magicLink);
        $this->assertModelMissing($apiKey);
        $this->assertSame([['measurement' => MeasurementEnum::AccountDeleted, 'attributes' => ['requested_by' => 'owner']]], Measurement::counted());
    }

    #[Test]
    public function it_deletes_the_oauth_refresh_tokens_of_the_user(): void
    {
        $dwight = User::factory()->create();
        $token = $this->oauthTokenFor(user: $dwight);
        $jim = User::factory()->create();
        $otherToken = $this->oauthTokenFor(user: $jim);

        new DestroyAccount(account: $dwight->account)->execute();

        $this->assertDatabaseMissing('oauth_refresh_tokens', ['access_token_id' => $token->id]);
        $this->assertDatabaseHas('oauth_refresh_tokens', ['access_token_id' => $otherToken->id]);
    }

    #[Test]
    public function it_forgets_the_flags_switched_for_the_account(): void
    {
        Feature::discover('Tests\Fixtures\Features', base_path('tests/Fixtures/Features'));

        $account = Account::factory()->create();
        User::factory()->create(['account_id' => $account->id]);
        $neighbour = Account::factory()->create();
        $account->features()->activate(ExampleCapability::class);
        $neighbour->features()->activate(ExampleCapability::class);

        new DestroyAccount(account: $account)->execute();

        $this->assertDatabaseMissing('features', ['scope' => Feature::serializeScope($account)]);
        $this->assertDatabaseHas('features', ['scope' => Feature::serializeScope($neighbour)]);
    }

    #[Test]
    public function it_deletes_the_photo_of_the_user_from_the_disk(): void
    {
        Storage::fake();

        $account = Account::factory()->create();
        $user = User::factory()->create([
            'account_id' => $account->id,
            'photo_path' => 'photos/1/dwight',
        ]);

        foreach (User::photoPixelSizes() as $pixels) {
            Storage::put($user->photoVariantPath($pixels), 'a beet farm');
        }

        new DestroyAccount(account: $account)->execute();

        foreach (User::photoPixelSizes() as $pixels) {
            Storage::assertMissing($user->photoVariantPath($pixels));
        }
    }

    #[Test]
    public function it_deletes_the_export_and_import_files_of_the_account_from_every_disk(): void
    {
        Storage::fake('local');
        Storage::fake('s3');

        $account = Account::factory()->create();
        $user = User::factory()->create(['account_id' => $account->id]);
        $export = AccountExport::factory()->create(['user_id' => $user->id, 'disk' => 's3']);
        $import = AccountImport::factory()->create(['user_id' => $user->id, 'disk' => 'local']);
        $stamford = AccountExport::factory()->create(['disk' => 's3']);
        Storage::disk('s3')->put($export->path, '{}');
        Storage::disk('local')->put($import->path, '{}');
        Storage::disk('s3')->put($stamford->path, '{}');

        new DestroyAccount(account: $account)->execute();

        Storage::disk('s3')->assertMissing($export->path);
        Storage::disk('local')->assertMissing($import->path);
        Storage::disk('s3')->assertExists($stamford->path);
    }

    #[Test]
    public function it_deletes_the_files_sent_to_the_support_team_from_the_disk(): void
    {
        Storage::fake('local');

        $account = Account::factory()->create();
        User::factory()->create(['account_id' => $account->id]);
        $message = SupportMessage::factory()->create([
            'support_request_id' => SupportRequest::factory()->create(['account_id' => $account->id])->id,
        ]);
        $screenshot = SupportAttachment::factory()->create(['support_message_id' => $message->id, 'disk' => 'local']);
        $stamford = SupportAttachment::factory()->create(['disk' => 'local']);
        Storage::disk('local')->put($screenshot->path, 'png');
        Storage::disk('local')->put($stamford->path, 'png');

        new DestroyAccount(account: $account)->execute();

        Storage::disk('local')->assertMissing($screenshot->path);
        Storage::disk('local')->assertExists($stamford->path);
        $this->assertModelMissing($screenshot);
    }

    #[Test]
    public function it_deletes_the_files_uploaded_to_the_vaults_of_the_account_from_every_disk(): void
    {
        Storage::fake('local');
        Storage::fake('s3');

        $dwight = User::factory()->create();
        $jim = User::factory()->create();
        $farm = Vault::factory()->create(['account_id' => $dwight->account_id]);
        $harvest = File::factory()->create([
            'account_id' => $dwight->account_id,
            'vault_id' => $farm->id,
            'disk' => 's3',
            'path' => File::directoryFor($dwight->account_id, $farm->id).'/beet-harvest-1987.pdf',
        ]);
        $avatar = File::factory()->create(['account_id' => $dwight->account_id, 'disk' => 'local']);
        $prank = File::factory()->create(['account_id' => $jim->account_id, 'disk' => 's3']);
        Storage::disk('s3')->put($harvest->path, 'pdf');
        Storage::disk('local')->put($avatar->path, 'webp');
        Storage::disk('s3')->put($prank->path, 'pdf');

        new DestroyAccount(account: $dwight->account)->execute();

        Storage::disk('s3')->assertMissing($harvest->path);
        Storage::disk('local')->assertMissing($avatar->path);
        Storage::disk('s3')->assertExists($prank->path);
        $this->assertModelMissing($harvest);
    }

    #[Test]
    public function it_deletes_the_unpublished_testimonials_and_their_photos_with_the_account(): void
    {
        Storage::fake('local');

        $account = Account::factory()->create();
        $pam = User::factory()->create(['account_id' => $account->id]);
        $pending = Testimonial::factory()->pending()->create(['user_id' => $pam->id, 'photo_disk' => 'local']);
        $pending->update(['photo_path' => Testimonial::directoryFor($pending->uuid).'/p.webp']);
        Storage::disk('local')->put($pending->photo_path, 'webp');

        new DestroyAccount(account: $account)->execute();

        $this->assertModelMissing($pending);
        Storage::disk('local')->assertMissing($pending->photo_path);
    }

    #[Test]
    public function it_keeps_a_published_testimonial_in_the_removal_queue_without_a_link_to_the_account(): void
    {
        Storage::fake('local');
        Notification::fake();

        $jan = User::factory()->create();
        Administrator::factory()->create(['user_id' => $jan->id]);
        $account = Account::factory()->create();
        $pam = User::factory()->create(['account_id' => $account->id]);
        $published = Testimonial::factory()->published()->create(['user_id' => $pam->id, 'photo_disk' => 'local']);
        $published->update(['photo_path' => Testimonial::directoryFor($published->uuid).'/p.webp']);
        Storage::disk('local')->put($published->photo_path, 'webp');

        new DestroyAccount(account: $account)->execute();

        $published->refresh();
        $this->assertNull($published->user_id);
        $this->assertSame('removal_requested', $published->publication_status->value);
        $this->assertInstanceOf(CarbonImmutable::class, $published->author_deleted_at);
        $this->assertInstanceOf(CarbonImmutable::class, $published->consent_revoked_at);
        Storage::disk('local')->assertExists($published->photo_path);
        Notification::assertSentTo($jan, TestimonialRemovalRequested::class, fn (TestimonialRemovalRequested $n): bool => $n->accountDeleted);
    }

    #[Test]
    public function it_leaves_the_testimonials_of_other_accounts_alone(): void
    {
        $account = Account::factory()->create();
        User::factory()->create(['account_id' => $account->id]);
        $jim = User::factory()->create();
        $jims = Testimonial::factory()->published()->create(['user_id' => $jim->id]);

        new DestroyAccount(account: $account)->execute();

        $this->assertSame($jim->id, $jims->fresh()->user_id);
        $this->assertSame('published', $jims->fresh()->publication_status->value);
    }

    #[Test]
    public function it_signs_the_person_out_of_every_device(): void
    {
        config(['session.driver' => 'database']);

        $dwight = User::factory()->create();
        $jim = User::factory()->create();

        foreach (['dwight-desktop' => $dwight, 'dwight-phone' => $dwight, 'jim-desktop' => $jim] as $id => $user) {
            DB::table('sessions')->insert([
                'id' => $id,
                'user_id' => $user->id,
                'payload' => '',
                'last_activity' => now()->timestamp,
            ]);
        }

        new DestroyAccount(account: $dwight->account)->execute();

        $this->assertDatabaseMissing('sessions', ['user_id' => $dwight->id]);
        $this->assertDatabaseHas('sessions', ['id' => 'jim-desktop', 'user_id' => $jim->id]);
    }

    #[Test]
    public function it_deletes_an_account_whose_person_was_already_deleted(): void
    {
        $toby = User::factory()->create();
        $toby->delete();

        new DestroyAccount(account: $toby->account)->execute();

        $this->assertModelMissing($toby->account);
        $this->assertDatabaseMissing('users', ['id' => $toby->id]);
    }

    #[Test]
    public function it_deletes_an_account_that_holds_nobody(): void
    {
        $account = Account::factory()->create();

        new DestroyAccount(account: $account)->execute();

        $this->assertModelMissing($account);
    }

    #[Test]
    public function it_stops_a_running_subscription_before_deleting_anything(): void
    {
        $this->fakeStripe();

        $michael = User::factory()->create();
        $subscription = $this->subscribeAccount($michael->account);

        new DestroyAccount(account: $michael->account)->execute();

        $this->assertModelMissing($michael->account);
        $this->assertModelMissing($subscription);
    }

    #[Test]
    #[DataProvider('subscriptionsStripeStillHoldsOpen')]
    public function it_stops_a_subscription_stripe_still_holds_open_even_when_it_is_not_paid(string $status): void
    {
        $client = $this->fakeStripe();

        $michael = User::factory()->create();
        $this->subscribeAccount($michael->account, status: $status);

        new DestroyAccount(account: $michael->account)->execute();

        $this->assertTrue($client->sent('DELETE subscriptions/sub_dundermifflin'));
        $this->assertModelMissing($michael->account);
    }

    /** @return array<string, array{string}> */
    public static function subscriptionsStripeStillHoldsOpen(): array
    {
        return [
            'unpaid' => ['unpaid'],
            'incomplete' => ['incomplete'],
            'past due' => ['past_due'],
        ];
    }

    #[Test]
    #[DataProvider('subscriptionsStripeAlreadyEnded')]
    public function it_asks_stripe_nothing_about_a_subscription_that_is_already_over(string $status, ?string $endsAt): void
    {
        $client = $this->fakeStripe();

        $michael = User::factory()->create();
        $this->subscribeAccount($michael->account, status: $status, endsAt: $endsAt === null ? null : CarbonImmutable::parse($endsAt));

        new DestroyAccount(account: $michael->account)->execute();

        $this->assertFalse($client->sent('DELETE subscriptions/*'));
        $this->assertModelMissing($michael->account);
    }

    /** @return array<string, array{string, string|null}> */
    public static function subscriptionsStripeAlreadyEnded(): array
    {
        return [
            'cancelled and past its end' => ['canceled', '2026-01-01'],
            'cancelled by Stripe' => ['canceled', null],
            'never paid and expired' => ['incomplete_expired', null],
        ];
    }

    #[Test]
    public function it_deletes_the_payments_with_the_account(): void
    {
        $this->fakeStripe();

        $michael = User::factory()->create();
        $payment = Payment::factory()->create(['account_id' => $michael->account_id]);

        new DestroyAccount(account: $michael->account)->execute();

        $this->assertModelMissing($payment);
    }

    #[Test]
    public function it_deletes_nothing_when_stripe_will_not_stop_the_subscription(): void
    {
        $this->expectException(ProviderUnreachable::class);

        $client = $this->fakeStripe();
        $client->failOn('subscriptions*');

        $michael = User::factory()->create();
        $this->subscribeAccount($michael->account);

        try {
            new DestroyAccount(account: $michael->account)->execute();
        } finally {
            $this->assertModelExists($michael->account);
            $this->assertModelExists($michael);
        }
    }

    #[Test]
    public function it_never_asks_stripe_anything_about_an_account_that_never_paid(): void
    {
        $client = $this->fakeStripe();

        $michael = User::factory()->create();

        new DestroyAccount(account: $michael->account)->execute();

        $this->assertModelMissing($michael->account);
        $this->assertSame([], $client->requests());
    }

    #[Test]
    #[DataProvider('orderTheLinkedContactsAreCreatedIn')]
    public function it_deletes_an_account_whose_records_point_at_one_another(bool $targetIsCreatedFirst): void
    {
        $dwight = User::factory()->create();
        $records = $this->holdLinkedRecords($dwight->account, $targetIsCreatedFirst);

        new DestroyAccount(account: $dwight->account)->execute();

        $this->assertModelMissing($dwight->account);

        foreach ($records as $record) {
            $this->assertModelMissing($record);
        }
    }

    /** @return array<string, array{bool}> */
    public static function orderTheLinkedContactsAreCreatedIn(): array
    {
        return [
            'the contact pointed at is created first' => [true],
            'the contact pointed at is created last' => [false],
        ];
    }

    #[Test]
    public function it_deletes_an_account_whose_marketplace_listing_somebody_else_installed(): void
    {
        $dwight = User::factory()->create();
        $jim = User::factory()->create();
        $listing = MarketplaceListing::factory()->create(['account_id' => $dwight->account_id]);
        $version = MarketplaceListingVersion::factory()->approved()->create(['marketplace_listing_id' => $listing->id]);
        $installation = MarketplaceInstallation::factory()->create([
            'account_id' => $jim->account_id,
            'marketplace_listing_version_id' => $version->id,
        ]);

        new DestroyAccount(account: $dwight->account)->execute();

        $this->assertModelMissing($listing);
        $this->assertModelMissing($version);
        $this->assertModelMissing($installation);
        $this->assertModelExists($jim->account);
        $this->assertModelExists($installation->installable);
    }

    #[Test]
    public function it_knows_every_foreign_key_that_would_refuse_the_deletion(): void
    {
        $refusing = [];

        foreach (Schema::getTables() as $table) {
            foreach (Schema::getForeignKeys($table['name']) as $foreignKey) {
                if (in_array($foreignKey['on_delete'], ['no action', 'restrict'], true)) {
                    $refusing[] = $table['name'].'.'.implode(',', $foreignKey['columns']);
                }
            }
        }

        $refusing = array_unique($refusing);

        sort($refusing);

        $this->assertSame([
            'contacts.structure_version_id',
            'entities.entity_type_id',
            'entities.structure_version_id',
            'field_values.related_contact_id',
            'field_values.related_entity_id',
            'marketplace_installations.marketplace_listing_version_id',
            'marketplace_listings.marketplace_category_id',
            'record_snapshots.structure_version_id',
            'vault_default_templates.structure_version_id',
        ], $refusing);
    }

    #[Test]
    public function it_changes_nothing_when_the_database_refuses_the_deletion(): void
    {
        Exceptions::fake();
        Storage::fake('local');
        config(['session.driver' => 'database']);
        Feature::discover('Tests\Fixtures\Features', base_path('tests/Fixtures/Features'));

        $dwight = User::factory()->create();
        $records = $this->holdLinkedRecords($dwight->account);
        $apiKey = $dwight->createToken('Dundie awards bot')->accessToken;
        $harvest = File::factory()->create(['account_id' => $dwight->account_id, 'disk' => 'local']);
        Storage::disk('local')->put($harvest->path, 'beet harvest');
        DB::table('sessions')->insert([
            'id' => 'dwight-desktop',
            'user_id' => $dwight->id,
            'payload' => '',
            'last_activity' => now()->timestamp,
        ]);
        $dwight->account->features()->activate(ExampleCapability::class);
        $this->refuseTheAccountDeletion();

        $failure = null;

        try {
            new DestroyAccount(account: $dwight->account)->execute();
        } catch (AccountDeletionFailed $exception) {
            $failure = $exception;
        }

        $this->assertInstanceOf(AccountDeletionFailed::class, $failure);
        $this->assertSame('Something went wrong, so nothing was deleted. Please try again in a moment.', $failure->getMessage());
        $this->assertModelExists($dwight->account);
        $this->assertModelExists($apiKey);
        $this->assertModelExists($harvest);
        Storage::disk('local')->assertExists($harvest->path);
        $this->assertDatabaseHas('sessions', ['id' => 'dwight-desktop']);
        $this->assertDatabaseHas('features', ['scope' => Feature::serializeScope($dwight->account)]);

        foreach ($records as $record) {
            $this->assertModelExists($record);
        }

        Exceptions::assertReported(fn (RuntimeException $exception): bool => $exception->getMessage() === 'The database went away.');
        $this->assertSame([], Measurement::counted(MeasurementEnum::AccountDeleted));
    }

    #[Test]
    public function it_deletes_the_account_on_the_next_attempt_and_asks_stripe_once(): void
    {
        Exceptions::fake();

        $client = $this->fakeStripe();

        $michael = User::factory()->create();
        $this->subscribeAccount($michael->account);
        $this->refuseTheAccountDeletion();

        try {
            new DestroyAccount(account: $michael->account)->execute();
        } catch (AccountDeletionFailed) {
            Event::forget('eloquent.deleting: '.Account::class);
        }

        new DestroyAccount(account: $michael->account)->execute();

        $this->assertCount(1, $client->requests('DELETE subscriptions/*'));
        $this->assertModelMissing($michael->account);
    }

    #[Test]
    public function it_reports_a_disk_it_cannot_empty_and_still_empties_the_others(): void
    {
        Exceptions::fake();
        Storage::fake('local');

        $unreachable = Mockery::mock(Filesystem::class);
        $unreachable->shouldReceive('deleteDirectory')->andThrow(new RuntimeException('The bucket is unreachable.'));
        Storage::set('bucket', $unreachable);

        $dwight = User::factory()->create();
        File::factory()->create(['account_id' => $dwight->account_id, 'disk' => 'bucket']);
        $harvest = File::factory()->create(['account_id' => $dwight->account_id, 'disk' => 'local']);
        Storage::disk('local')->put($harvest->path, 'beet harvest');

        new DestroyAccount(account: $dwight->account)->execute();

        $this->assertModelMissing($dwight->account);
        Storage::disk('local')->assertMissing($harvest->path);
        Exceptions::assertReported(fn (RuntimeException $exception): bool => str_contains($exception->getMessage(), 'from the disk bucket'));
    }

    #[Test]
    public function it_does_not_fail_when_the_account_is_already_deleted(): void
    {
        $dwight = User::factory()->create();

        new DestroyAccount(account: $dwight->account)->execute();
        new DestroyAccount(account: $dwight->account)->execute();

        $this->assertModelMissing($dwight->account);
    }

    private function refuseTheAccountDeletion(): void
    {
        Event::listen('eloquent.deleting: '.Account::class, fn (): never => throw new RuntimeException('The database went away.'));
    }

    /**
     * Records the database refuses to orphan, all under one account: two contacts with a relation field
     * from one to the other, a snapshot, an entity, and a template chosen as the default of the vault,
     * every one on a template version the account owns.
     *
     * @return list<Model>
     */
    private function holdLinkedRecords(Account $account, bool $targetIsCreatedFirst = false): array
    {
        $vault = Vault::factory()->create(['account_id' => $account->id]);
        $version = StructureVersion::factory()->published()->create([
            'structure_id' => Template::factory()->create(['account_id' => $account->id])->structure->id,
        ]);
        $placement = ['vault_id' => $vault->id, 'structure_version_id' => $version->id];

        $first = Contact::factory()->create($placement);
        $second = Contact::factory()->create($placement);
        [$source, $target] = $targetIsCreatedFirst ? [$second, $first] : [$first, $second];

        return [
            $vault,
            $version,
            $first,
            $second,
            FieldValue::factory()->create(['valuable_id' => $source->id, 'related_contact_id' => $target->id]),
            RecordSnapshot::factory()->create(['snapshotable_id' => $first->id]),
            Entity::factory()->create([...$placement, 'entity_type_id' => EntityType::factory()->create(['account_id' => $account->id])->id]),
            VaultDefaultTemplate::factory()->create(['vault_id' => $vault->id, 'structure_version_id' => $version->id]),
        ];
    }
}
