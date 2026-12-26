<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels\Vaults;

use App\Enums\FieldTypeEnum;
use App\Enums\VersionStatusEnum;
use App\Helpers\FilterDefinition;
use App\Helpers\FilterScope;
use App\Models\Contact;
use App\Models\User;
use App\Models\Vault;
use App\ViewModels\Vaults\SmartListBuilderViewModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\Fixtures\Helpers\BuildsVersionedTemplates;
use Tests\TestCase;

final class SmartListBuilderViewModelTest extends TestCase
{
    use BuildsVersionedTemplates;
    use RefreshDatabase;

    private const array FAVOURITE = ['criterion' => 'favourite', 'operator' => 'is_true'];

    private const array UNFINISHED = ['criterion' => 'name', 'operator' => null];

    #[Test]
    public function it_counts_every_template_in_one_grouped_query_including_older_versions(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();
        $template = $this->templateFor($user, 'Friend');
        $old = $this->versionOf($template, [], VersionStatusEnum::Retired);
        $current = $this->versionOf($template, [], number: 2);
        $this->contactOn($vault, $old, 'Pam');
        $this->contactOn($vault, $current, 'Jim');
        $this->contactOn($vault, $current, 'Oscar', ['is_archived' => true]);
        $this->contactOn(Vault::factory()->create(['account_id' => $user->account_id]), $current, 'Angela');
        for ($i = 0; $i < 9; $i++) {
            $this->templateFor($user, "Other $i");
        }

        $this->expectsDatabaseQueryCount(4);
        $counts = array_column(new SmartListBuilderViewModel($user, $vault)->templates(), 'count', 'name');
        $this->assertSame(2, $counts['Friend']);
        $this->assertSame(0, $counts['Other 8']);
    }

    #[Test]
    public function it_keeps_finished_conditions_active_while_a_range_is_being_entered(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();
        $section = $this->sectionVersionOf($this->sectionFor($user, 'Details'), [['key' => 'age', 'type' => FieldTypeEnum::Number]]);
        $version = $this->versionOf($this->templateFor($user, 'Friend'), [$section]);
        $this->contactOn($vault, $version, 'Pam', ['is_favourite' => true]);
        $this->contactOn($vault, $version, 'Jim');
        $conditions = [
            self::FAVOURITE,
            ['criterion' => 'created', 'operator' => 'is_between', 'value' => ['2026-01-01', '']],
            $this->fieldCondition($section->fields->first(), 'between', [null, 0]),
        ];
        $preview = $this->draft($user, $vault, $conditions);
        $this->assertSame('people', $preview->previewState());
        $this->assertSame('1 person matches.', $preview->countLine());
        $this->assertSame(['incomplete', 'incomplete'], array_column($preview->issues(), 'kind'));
        $conditions[1]['value'][1] = '2026-02-30';
        $this->assertSame('on-hold', $this->draft($user, $vault, $conditions)->previewState());
    }

    #[Test]
    public function it_asks_for_a_condition_before_showing_anybody(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();

        $viewModel = $this->draft($user, $vault, [self::UNFINISHED]);

        $this->assertSame('no-condition', $viewModel->previewState());
        $this->assertSame('1 condition is not finished and is left out of the preview.', $viewModel->incompleteLine());
    }

    #[Test]
    public function it_previews_the_finished_conditions_and_counts_the_others(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();
        $this->contact($user, $vault, 'Pam', favourite: true);
        $this->contact($user, $vault, 'Toby');

        $viewModel = $this->draft($user, $vault, [self::FAVOURITE, self::UNFINISHED]);

        $this->assertSame('people', $viewModel->previewState());
        $this->assertSame('1 person matches.', $viewModel->countLine());
        $this->assertSame(['Pam'], array_map(fn (array $person): string => explode(' ', $person['name'])[0], $viewModel->previewPeople()));
        $this->assertNotNull($viewModel->incompleteLine());
        $this->assertNull($viewModel->morePeopleLine());
    }

    #[Test]
    public function it_sums_the_preview_up_in_one_sentence_to_announce(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();
        $this->contact($user, $vault, 'Pam', favourite: true);

        $this->assertSame('1 person matches. 1 condition is not finished and is left out of the preview.', $this->draft($user, $vault, [self::FAVOURITE, self::UNFINISHED])->previewSummary());
        $this->assertSame('Results are on hold', $this->draft($user, $vault, [['criterion' => 'beets', 'operator' => 'is']])->previewSummary());
    }

    #[Test]
    public function it_says_nobody_matches(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();
        $this->contact($user, $vault, 'Toby');

        $this->assertSame('nobody', $this->draft($user, $vault, [self::FAVOURITE])->previewState());
    }

    #[Test]
    public function it_holds_the_preview_back_while_a_condition_is_invalid(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();

        $viewModel = $this->draft($user, $vault, [['criterion' => 'beets', 'operator' => 'is']]);

        $this->assertSame('on-hold', $viewModel->previewState());
        $this->assertNotSame([], $viewModel->onHoldReasons());
        $this->assertSame([0], $viewModel->issues()[0]['path']);
    }

    #[Test]
    public function it_shows_ten_people_and_counts_the_rest(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();
        foreach (range(1, 12) as $number) {
            $this->contact($user, $vault, "Kevin{$number}", favourite: true);
        }

        $viewModel = $this->draft($user, $vault, [self::FAVOURITE]);

        $this->assertCount(10, $viewModel->previewPeople());
        $this->assertSame('And 2 more.', $viewModel->morePeopleLine());
    }

    #[Test]
    public function it_prefills_a_suggestion_that_cannot_be_saved_until_its_field_is_chosen(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();

        $viewModel = new SmartListBuilderViewModel(user: $user, vault: $vault, suggestion: 'upcoming-birthdays');

        $this->assertSame('Upcoming birthdays', $viewModel->name());
        $this->assertSame('occurs_within_the_next', $viewModel->tree()['conditions'][0]['operator']);
        $this->assertFalse(new FilterDefinition(tree: $viewModel->tree(), scope: new FilterScope(user: $user, vault: $vault))->isSavable());
    }

    #[Test]
    public function it_ignores_a_suggestion_it_does_not_know(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();

        $viewModel = new SmartListBuilderViewModel(user: $user, vault: $vault, suggestion: 'beets');

        $this->assertSame('', $viewModel->name());
        $this->assertSame([], $viewModel->tree()['conditions']);
    }

    /** @param  list<array<string, mixed>>  $conditions */
    private function draft(User $user, Vault $vault, array $conditions): SmartListBuilderViewModel
    {
        return new SmartListBuilderViewModel(
            user: $user,
            vault: $vault,
            draft: ['match' => 'all', 'conditions' => $conditions],
            usesDraft: true,
        );
    }

    /** @return array{0: User, 1: Vault} */
    private function vaultOfSomebody(): array
    {
        $user = User::factory()->create();

        return [$user, Vault::factory()->create(['account_id' => $user->account_id])];
    }

    private function contact(User $user, Vault $vault, string $firstName, bool $favourite = false): Contact
    {
        return Contact::factory()->create([
            'account_id' => $user->account_id,
            'vault_id' => $vault->id,
            'first_name' => $firstName,
            'is_favourite' => $favourite,
        ]);
    }
}
