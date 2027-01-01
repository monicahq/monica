<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\CompleteProvenGettingStartedSteps;
use App\Actions\CreateAccount;
use App\Enums\ReminderSourceEnum;
use App\Enums\UserActionEnum;
use App\Models\Contact;
use App\Models\ContactRhythm;
use App\Models\KnowledgeFolder;
use App\Models\KnowledgeNote;
use App\Models\LifeEvent;
use App\Models\LifeEventType;
use App\Models\Log;
use App\Models\Relationship;
use App\Models\Reminder;
use App\Models\StructureVersion;
use App\Models\Template;
use App\Models\User;
use App\Models\Vault;
use Closure;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class CompleteProvenGettingStartedStepsTest extends TestCase
{
    use RefreshDatabase;

    /** @param  Closure(User, Vault): mixed  $proof */
    #[Test]
    #[DataProvider('proofs')]
    public function it_completes_the_step_a_record_proves_and_no_other(string $step, Closure $proof): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $proof($user, $vault);

        new CompleteProvenGettingStartedSteps(user: $user)->execute();

        $this->assertContains($step, $this->stepsOf($user));
        $this->assertSame([], array_values(array_diff($this->stepsOf($user), [$step, 'first_contact'])));
    }

    /** @return array<string, array{string, Closure(User, Vault): mixed}> */
    public static function proofs(): array
    {
        return [
            'a contact' => ['first_contact', fn (User $user, Vault $vault): mixed => Contact::factory()->create(['vault_id' => $vault->id])],
            'a relationship' => ['first_relationship', fn (User $user, Vault $vault): mixed => Relationship::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id])],
            'a life event' => ['first_life_event', fn (User $user, Vault $vault): mixed => LifeEvent::factory()->create([
                'account_id' => $user->account_id,
                'vault_id' => $vault->id,
                'life_event_type_id' => LifeEventType::factory()->create(['account_id' => $user->account_id, 'is_system' => true])->id,
            ])],
            'a rhythm' => ['first_keep_in_touch', fn (User $user, Vault $vault): mixed => ContactRhythm::factory()->create(['contact_id' => Contact::factory()->create(['vault_id' => $vault->id])->id])],
            'a manual reminder' => ['first_manual_reminder', fn (User $user, Vault $vault): mixed => Reminder::factory()->create([
                'account_id' => $user->account_id,
                'vault_id' => $vault->id,
                'source' => ReminderSourceEnum::Manual,
            ])],
            'a written note' => ['first_knowledge_note', fn (User $user, Vault $vault): mixed => KnowledgeNote::factory()->create([
                'knowledge_folder_id' => KnowledgeFolder::factory()->create(['vault_id' => $vault->id])->id,
                'body' => 'Under the stairs.',
            ])],
            'a life event type' => ['custom_life_event_type', fn (User $user, Vault $vault): mixed => LifeEventType::factory()->create(['account_id' => $user->account_id, 'is_system' => false])],
            'a template' => ['custom_contact_template', fn (User $user, Vault $vault): mixed => StructureVersion::factory()->published()->create([
                'structure_id' => Template::factory()->create(['account_id' => $user->account_id, 'is_system' => false])->structure->id,
            ])],
        ];
    }

    #[Test]
    #[DataProvider('loggedActions')]
    public function it_completes_the_step_the_log_proves_once_the_record_is_gone(string $step, UserActionEnum $action): void
    {
        $user = User::factory()->create();
        Log::factory()->create(['account_id' => $user->account_id, 'user_id' => $user->id, 'action' => $action->value]);

        new CompleteProvenGettingStartedSteps(user: $user)->execute();

        $this->assertSame([$step], $this->stepsOf($user));
    }

    /** @return array<string, array{string, UserActionEnum}> */
    public static function loggedActions(): array
    {
        return [
            'a relationship' => ['first_relationship', UserActionEnum::RelationshipCreation],
            'a life event' => ['first_life_event', UserActionEnum::LifeEventCreation],
            'a rhythm' => ['first_keep_in_touch', UserActionEnum::ContactRhythmCreation],
            'a life event type' => ['custom_life_event_type', UserActionEnum::LifeEventTypeCreation],
        ];
    }

    #[Test]
    public function what_an_account_starts_with_proves_nothing(): void
    {
        $user = new CreateAccount(firstName: 'Pam', lastName: 'Beesly', email: 'pam.beesly@dundermifflin.com')->execute();

        new CompleteProvenGettingStartedSteps(user: $user)->execute();

        $this->assertSame([], $this->stepsOf($user));
    }

    #[Test]
    public function a_partial_contact_an_empty_note_and_a_computed_reminder_prove_nothing(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $contact = Contact::factory()->create(['vault_id' => $vault->id, 'is_partial' => true]);
        KnowledgeNote::factory()->create([
            'knowledge_folder_id' => KnowledgeFolder::factory()->create(['vault_id' => $vault->id])->id,
            'body' => null,
        ]);
        Reminder::factory()->create([
            'account_id' => $user->account_id,
            'vault_id' => $vault->id,
            'remindable_type' => $contact->getMorphClass(),
            'remindable_id' => $contact->id,
            'source' => ReminderSourceEnum::FieldValue,
        ]);

        new CompleteProvenGettingStartedSteps(user: $user)->execute();

        $this->assertSame([], $this->stepsOf($user));
    }

    #[Test]
    public function the_records_of_another_account_prove_nothing(): void
    {
        $user = User::factory()->create();
        Contact::factory()->create();
        LifeEventType::factory()->create(['is_system' => false]);

        new CompleteProvenGettingStartedSteps(user: $user)->execute();

        $this->assertSame([], $this->stepsOf($user));
    }

    /** @return list<string> */
    private function stepsOf(User $user): array
    {
        return $user->gettingStartedCompletions()->pluck('step')->map->value->values()->all();
    }
}
