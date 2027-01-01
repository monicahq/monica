<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Jobs;

use App\Actions\CreateDefaultLifeEventCategories;
use App\Enums\LifeEventCategoryEnum;
use App\Enums\LifeEventTypeEnum;
use App\Enums\StructureAppliesToEnum;
use App\Enums\UserActionEnum;
use App\Enums\VaultColourEnum;
use App\Enums\VersionStatusEnum;
use App\Jobs\CreateDefaultLifeEventTypes;
use App\Jobs\LogUserAction;
use App\Models\Field;
use App\Models\LifeEventCategory;
use App\Models\LifeEventType;
use App\Models\User;
use App\Models\ValueList;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class CreateDefaultLifeEventTypesTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_gives_the_account_every_nature_a_life_event_can_be_recorded_as(): void
    {
        Queue::fake();

        $user = $this->userWithLifeEventCategories();

        new CreateDefaultLifeEventTypes(user: $user)->handle();

        $this->assertCount(40, LifeEventType::query()->where('account_id', $user->account_id)->get());

        $this->assertDatabaseHas('life_event_types', [
            'account_id' => $user->account_id,
            'key' => 'medical_appointment',
            'name' => null,
            'icon' => 'calendar',
            'colour' => VaultColourEnum::Blue->value,
            'is_system' => true,
            'is_active' => true,
        ]);
    }

    #[Test]
    public function it_files_each_type_under_the_category_it_belongs_to(): void
    {
        Queue::fake();

        $user = $this->userWithLifeEventCategories();

        new CreateDefaultLifeEventTypes(user: $user)->handle();

        foreach (LifeEventTypeEnum::cases() as $case) {
            $type = LifeEventType::query()->where('key', $case->value)->sole();

            $this->assertSame($case->category()->value, $type->lifeEventCategory->key);
        }
    }

    #[Test]
    public function it_numbers_the_types_from_one_inside_each_category(): void
    {
        Queue::fake();

        $user = $this->userWithLifeEventCategories();

        new CreateDefaultLifeEventTypes(user: $user)->handle();

        foreach (LifeEventCategoryEnum::cases() as $case) {
            $positions = LifeEventType::query()
                ->whereRelation('lifeEventCategory', 'key', $case->value)
                ->orderBy('position')
                ->pluck('position')
                ->all();

            $this->assertEquals(range(1, count($positions)), $positions);
        }
    }

    #[Test]
    public function it_publishes_the_structure_a_type_asks_its_fields_through(): void
    {
        Queue::fake();

        $user = $this->userWithLifeEventCategories();

        new CreateDefaultLifeEventTypes(user: $user)->handle();

        foreach (LifeEventType::query()->get() as $type) {
            $this->assertSame(StructureAppliesToEnum::LifeEvent, $type->structure->applies_to);
            $this->assertNotNull($type->structure->published_version_id);

            $version = $type->structure->publishedVersion;

            $this->assertSame(VersionStatusEnum::Published, $version->status);
            $this->assertSame(1, $version->version_number);
            $this->assertCount(1, $version->pages);
        }
    }

    #[Test]
    public function it_writes_the_fields_each_type_asks_for(): void
    {
        Queue::fake();

        $user = $this->userWithLifeEventCategories();

        new CreateDefaultLifeEventTypes(user: $user)->handle();

        foreach (LifeEventTypeEnum::cases() as $case) {
            $assembly = LifeEventType::query()->where('key', $case->value)->sole()->structure->publishedVersion->assembly;

            $this->assertCount(count($case->blocks()), $assembly);

            foreach ($case->blocks() as $index => $block) {
                $row = $assembly->values()[$index];

                $this->assertSame($block['name'] !== null, $row->shows_title);
                $this->assertEquals(
                    array_column($block['fields'], 'key'),
                    $row->sectionVersion->fields()->orderBy('position')->pluck('key')->all(),
                );
            }
        }
    }

    #[Test]
    public function it_names_what_it_supplies_through_a_translation_key_so_it_reads_in_the_user_language(): void
    {
        Queue::fake();

        $user = $this->userWithLifeEventCategories();

        new CreateDefaultLifeEventTypes(user: $user)->handle();

        $type = LifeEventType::query()->where('key', 'restaurant')->sole();
        $field = $this->fieldOf('restaurant', 'dish');

        $this->assertNull($type->getRawOriginal('name'));
        $this->assertNull($field->getRawOriginal('label'));
    }

    #[Test]
    public function it_asks_for_none_of_them_when_the_account_has_no_category_to_file_them_under(): void
    {
        Queue::fake();

        $user = User::factory()->create();

        new CreateDefaultLifeEventTypes(user: $user)->handle();

        $this->assertSame(0, LifeEventType::query()->where('account_id', $user->account_id)->count());
    }

    #[Test]
    public function it_leaves_an_account_that_already_holds_the_types_alone_when_it_runs_again(): void
    {
        Queue::fake();

        $user = $this->userWithLifeEventCategories();

        new CreateDefaultLifeEventTypes(user: $user)->handle();
        new CreateDefaultLifeEventTypes(user: $user)->handle();

        $this->assertSame(40, LifeEventType::query()->where('account_id', $user->account_id)->count());

        $this->assertCount(1, Queue::pushed(
            LogUserAction::class,
            fn (LogUserAction $job): bool => $job->action === UserActionEnum::LifeEventTypesSeeded,
        ));
    }

    #[Test]
    public function it_still_supplies_the_types_to_an_account_holding_only_a_type_of_its_own(): void
    {
        Queue::fake();

        $user = $this->userWithLifeEventCategories();

        LifeEventType::factory()->create([
            'account_id' => $user->account_id,
            'key' => null,
            'name' => 'Pretzel Day',
        ]);

        new CreateDefaultLifeEventTypes(user: $user)->handle();

        $this->assertSame(41, LifeEventType::query()->where('account_id', $user->account_id)->count());
    }

    #[Test]
    public function it_logs_that_the_types_the_account_starts_with_were_set_up(): void
    {
        Queue::fake();

        $user = $this->userWithLifeEventCategories();

        new CreateDefaultLifeEventTypes(user: $user)->handle();

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::LifeEventTypesSeeded,
        );
    }

    #[Test]
    public function it_gives_each_field_that_offers_choices_a_list_of_its_own(): void
    {
        Queue::fake();

        $user = $this->userWithLifeEventCategories();

        new CreateDefaultLifeEventTypes(user: $user)->handle();

        $listIds = [];

        foreach (LifeEventTypeEnum::cases() as $case) {
            foreach (array_merge(...array_column($case->blocks(), 'fields')) as $supplied) {
                $list = $this->fieldOf($case->value, $supplied['key'])->valueList;

                if ($supplied['choices'] === []) {
                    $this->assertNull($list);

                    continue;
                }

                $this->assertFalse($list->is_shared);
                $this->assertSame(
                    $supplied['choices'],
                    $list->items()->orderBy('position')->pluck('label_translation_key')->all(),
                );

                $listIds[] = $list->id;
            }
        }

        $this->assertNotEmpty($listIds);
        $this->assertSame($listIds, array_unique($listIds));
        $this->assertSame(count($listIds), ValueList::query()->where('account_id', $user->account_id)->count());
    }

    #[Test]
    public function it_freezes_the_lists_the_fields_read_their_choices_from(): void
    {
        Queue::fake();

        $user = $this->userWithLifeEventCategories();

        new CreateDefaultLifeEventTypes(user: $user)->handle();

        $channel = $this->fieldOf('call', 'channel');
        $direction = $this->fieldOf('call', 'direction');
        $frozen = $channel->sectionVersion->resolved_value_lists;

        $this->assertEqualsCanonicalizing([$channel->value_list_id, $direction->value_list_id], array_keys($frozen));
        $this->assertSame(
            ['Phone', 'Video', 'Voice call in an app'],
            array_column($frozen[$channel->value_list_id]['items'], 'label_translation_key'),
        );
        $this->assertSame([], $this->fieldOf('visit', 'reason')->sectionVersion->resolved_value_lists);
    }

    #[Test]
    public function it_leaves_out_only_the_types_whose_category_is_missing(): void
    {
        Queue::fake();

        $user = $this->userWithLifeEventCategories();
        $missing = LifeEventTypeEnum::Restaurant->category();

        LifeEventCategory::query()
            ->where('account_id', $user->account_id)
            ->where('key', $missing->value)
            ->forceDelete();

        new CreateDefaultLifeEventTypes(user: $user)->handle();

        $expected = array_filter(
            LifeEventTypeEnum::cases(),
            fn (LifeEventTypeEnum $case): bool => $case->category() !== $missing,
        );

        $this->assertEqualsCanonicalizing(
            array_column($expected, 'value'),
            LifeEventType::query()->where('account_id', $user->account_id)->pluck('key')->all(),
        );
    }

    #[Test]
    public function it_writes_all_the_types_in_a_few_queries(): void
    {
        Queue::fake();

        $user = $this->userWithLifeEventCategories();

        DB::enableQueryLog();
        new CreateDefaultLifeEventTypes(user: $user)->handle();
        $queries = count(DB::getQueryLog());
        DB::disableQueryLog();

        $this->assertLessThanOrEqual(30, $queries);
    }

    private function fieldOf(string $type, string $key): Field
    {
        $version = LifeEventType::query()->where('key', $type)->sole()->structure->publishedVersion;

        return Field::query()
            ->whereIn('section_version_id', $version->assembly->pluck('section_version_id'))
            ->where('key', $key)
            ->sole();
    }

    private function userWithLifeEventCategories(): User
    {
        $user = User::factory()->create();

        new CreateDefaultLifeEventCategories(user: $user)->execute();

        return $user;
    }
}
