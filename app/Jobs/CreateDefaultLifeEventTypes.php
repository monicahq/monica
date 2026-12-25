<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Jobs;

use App\Enums\DefaultPageEnum;
use App\Enums\FieldTypeEnum;
use App\Enums\LifeEventTypeEnum;
use App\Enums\StructureAppliesToEnum;
use App\Enums\UserActionEnum;
use App\Enums\VersionStatusEnum;
use App\Helpers\ValueListSnapshot;
use App\Models\Field;
use App\Models\LifeEventCategory;
use App\Models\LifeEventType;
use App\Models\Section;
use App\Models\SectionVersion;
use App\Models\Structure;
use App\Models\StructureVersion;
use App\Models\StructureVersionPage;
use App\Models\StructureVersionSection;
use App\Models\User;
use App\Models\ValueList;
use App\Models\ValueListItem;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Give a fresh account the forty natures a life event can be recorded as, each with the custom
 * fields it asks for, so somebody writing down their first lunch or their first phone call finds
 * the words already there. It is a job because this is several hundred rows nobody is looking at
 * while they are being written.
 *
 * What one type is made of, "Call" for instance:
 *
 *     LifeEventType                     Call
 *     └ Structure                       what a call asks for
 *       └ StructureVersion              its first version, published
 *         └ StructureVersionPage        its only page
 *           └ StructureVersionSection   places a section on the page
 *             └ Section                 a block of fields
 *               └ SectionVersion        its first version, published
 *                 └ Field               Channel, Direction, Note
 *                   └ ValueList         the choices of Channel: Phone, Video...
 *
 * Creating the types one after the other took more than 900 queries. Here each table is written
 * once, for all the types together: every method below fills one table, then remembers the ids it
 * was given, because the next table needs them.
 *
 * Those ids are remembered under three names:
 *
 * - a type:    "call"
 * - a section: "life-event-call-ungrouped"
 * - a field:   "life-event-call-ungrouped.channel"
 *
 * @phpstan-type SuppliedField array{key: string, label: string, type: FieldTypeEnum, options: ?array<string, int|string>, choices: list<string>}
 * @phpstan-type Block array{type: string, position: int, name: ?string, fields: list<SuppliedField>}
 */
class CreateDefaultLifeEventTypes implements ShouldQueue
{
    use Queueable;

    /** @var array<string, LifeEventCategory> The categories of the account, by key. */
    private array $categories;

    /** @var list<LifeEventTypeEnum> The types to create. */
    private array $types;

    /** @var array<string, Block> The blocks of fields of every type, by section name. */
    private array $blocks;

    /** @var array<string, int> By type name. */
    private array $typeIds;

    /** @var array<string, int> By type name. */
    private array $structureIds;

    /** @var array<string, int> By type name. */
    private array $structureVersionIds;

    /** @var array<string, int> By type name. */
    private array $pageIds;

    /** @var array<string, int> By field name, for the fields that offer choices only. */
    private array $valueListIds;

    /** @var array<string, int> By section name. */
    private array $sectionIds;

    /** @var array<string, int> By section name. */
    private array $sectionVersionIds;

    public function __construct(
        public User $user,
    ) {}

    /**
     * Create everything, or nothing if a step fails. The order of the steps matters: each one uses
     * the ids remembered by those before it.
     */
    public function handle(): void
    {
        if ($this->alreadySupplied()) {
            return;
        }

        $this->readCategories();
        $this->chooseTypes();
        $this->collectBlocks();

        if ($this->types !== []) {
            DB::transaction(function (): void {
                $this->createTypes();
                $this->createStructures();
                $this->createStructureVersions();
                $this->createPages();

                $this->createValueLists();
                $this->createValueListItems();

                $this->createSections();
                $this->createSectionVersions();
                $this->createFields();
                $this->placeSectionsOnPages();

                $this->markVersionsAsPublished();
            });
        }

        $this->log();
    }

    /**
     * Whether the account received these types before, even if it deleted them since. Only a type
     * supplied by the product has a key: one made by the user has none.
     */
    private function alreadySupplied(): bool
    {
        return LifeEventType::query()
            ->withTrashed()
            ->where('account_id', $this->user->account_id)
            ->whereNotNull('key')
            ->exists();
    }

    /**
     * Read the categories the types are filed under.
     */
    private function readCategories(): void
    {
        $this->categories = LifeEventCategory::query()
            ->where('account_id', $this->user->account_id)
            ->get()
            ->keyBy('key')
            ->all();
    }

    /**
     * Keep the types whose category exists in the account. The others have nowhere to be filed.
     */
    private function chooseTypes(): void
    {
        $this->types = array_values(array_filter(
            LifeEventTypeEnum::cases(),
            fn (LifeEventTypeEnum $type): bool => isset($this->categories[$type->category()->value]),
        ));
    }

    /**
     * Put the blocks of fields of all the types in one list. Each block becomes a section.
     */
    private function collectBlocks(): void
    {
        $this->blocks = [];

        foreach ($this->types as $type) {
            foreach ($type->blocks() as $index => $block) {
                $sectionName = 'life-event-'.Str::slug($type->value).'-'.Str::slug($block['name'] ?? 'ungrouped');

                $this->blocks[$sectionName] = [
                    'type' => $type->value,
                    'position' => $index + 1,
                    'name' => $block['name'],
                    'fields' => $block['fields'],
                ];
            }
        }
    }

    /**
     * Create the types themselves. Their position starts again from one in each category.
     */
    private function createTypes(): void
    {
        $rows = [];
        $positions = [];

        foreach ($this->types as $type) {
            $category = $type->category()->value;
            $positions[$category] = ($positions[$category] ?? 0) + 1;

            $rows[$type->value] = $this->row(new LifeEventType, [
                'life_event_category_id' => $this->categories[$category]->id,
                'key' => $type->value,
                'name_translation_key' => $type->label(),
                'icon' => $type->icon(),
                'colour' => $type->colour()->value,
                'is_system' => true,
                'is_active' => true,
                'updates_last_in_touch' => $type->updatesLastInTouch(),
                'is_in_person' => $type->inPersonDefault(),
                'position' => $positions[$category],
            ]);
        }

        LifeEventType::query()->insert(array_values($rows));

        $this->typeIds = $this->idsOf($rows, 'key', LifeEventType::query());
    }

    /**
     * Create one structure per type. It links the type to the versions of what the type asks for.
     */
    private function createStructures(): void
    {
        $rows = [];

        foreach ($this->typeIds as $typeName => $typeId) {
            $rows[$typeName] = $this->row(new Structure, [
                'owner_type' => LifeEventType::class,
                'owner_id' => $typeId,
                'applies_to' => StructureAppliesToEnum::LifeEvent,
            ]);
        }

        Structure::query()->insert(array_values($rows));

        // A template owns a structure too, and may have the same id as a type.
        $this->structureIds = $this->idsOf($rows, 'owner_id', Structure::query()->where('owner_type', LifeEventType::class));
    }

    /**
     * Create the first version of each structure, published from the start.
     */
    private function createStructureVersions(): void
    {
        $rows = [];

        foreach ($this->structureIds as $typeName => $structureId) {
            $rows[$typeName] = $this->row(new StructureVersion, [
                'structure_id' => $structureId,
                'version_number' => 1,
                'status' => VersionStatusEnum::Published,
                'published_at' => now(),
            ]);
        }

        StructureVersion::query()->insert(array_values($rows));

        $this->structureVersionIds = $this->idsOf($rows, 'structure_id', StructureVersion::query());
    }

    /**
     * Create the single page, "General", that holds the sections of each type.
     */
    private function createPages(): void
    {
        $rows = [];

        foreach ($this->structureVersionIds as $typeName => $structureVersionId) {
            $rows[$typeName] = $this->row(new StructureVersionPage, [
                'structure_version_id' => $structureVersionId,
                'key' => StructureVersionPage::SUPPLIED_KEY,
                'label_translation_key' => DefaultPageEnum::General->label(),
                'position' => 1,
            ]);
        }

        StructureVersionPage::query()->insert(array_values($rows));

        $this->pageIds = $this->idsOf($rows, 'structure_version_id', StructureVersionPage::query());
    }

    /**
     * Create one list for each field that offers choices. The list belongs to that field alone: it
     * is not shared, so the user sees it on no settings screen and in no picker.
     */
    private function createValueLists(): void
    {
        $rows = [];
        $position = (int) ValueList::query()->where('account_id', $this->user->account_id)->max('position');

        foreach ($this->fieldsOfferingChoices() as $fieldName => $field) {
            $position++;

            $rows[$fieldName] = $this->row(new ValueList, [
                'name_translation_key' => $field['label'],
                'is_system' => true,
                'allows_user_values' => true,
                'is_shared' => false,
                'position' => $position,
            ]);
        }

        ValueList::query()->insert(array_values($rows));

        // The user may add a list at the same moment, at the same position. Theirs is never a system one.
        $this->valueListIds = $this->idsOf($rows, 'position', ValueList::query()
            ->whereNull('key')
            ->where('is_system', true)
            ->where('is_shared', false));
    }

    /**
     * Fill the lists with the choices they offer.
     */
    private function createValueListItems(): void
    {
        $rows = [];

        foreach ($this->fieldsOfferingChoices() as $fieldName => $field) {
            foreach ($field['choices'] as $index => $choice) {
                $rows[] = $this->row(new ValueListItem, [
                    'value_list_id' => $this->valueListIds[$fieldName],
                    'key' => Str::slug($choice, '_'),
                    'label_translation_key' => $choice,
                    'position' => $index + 1,
                    'is_system' => true,
                    'is_active' => true,
                ]);
            }
        }

        ValueListItem::query()->insert($rows);
    }

    /**
     * Get the fields that offer choices, by field name.
     *
     * @return array<string, SuppliedField>
     */
    private function fieldsOfferingChoices(): array
    {
        $fields = [];

        foreach ($this->blocks as $sectionName => $block) {
            foreach ($block['fields'] as $field) {
                if ($field['type']->usesValueList()) {
                    $fields["{$sectionName}.{$field['key']}"] = $field;
                }
            }
        }

        return $fields;
    }

    /**
     * Create one section per block of fields.
     */
    private function createSections(): void
    {
        $rows = [];

        foreach ($this->blocks as $sectionName => $block) {
            $rows[$sectionName] = $this->row(new Section, [
                'name_translation_key' => $block['name'] ?? 'Fields in no block',
                'slug' => $sectionName,
                'is_system' => true,
                'is_active' => true,
                'locale' => config('app.locale'),
            ]);
        }

        Section::query()->insert(array_values($rows));

        $this->sectionIds = $this->idsOf($rows, 'slug', Section::query());
    }

    /**
     * Create the first version of each section, published from the start. A published version keeps
     * its own copy of the choices its fields offer, so that changing a list later never changes it.
     */
    private function createSectionVersions(): void
    {
        $rows = [];
        $valueLists = ValueList::query()->with('items')->whereIn('id', $this->valueListIds)->orderBy('id')->get();

        foreach ($this->blocks as $sectionName => $block) {
            $listIdsOfTheSection = array_map(
                fn (array $field): ?int => $this->valueListIds["{$sectionName}.{$field['key']}"] ?? null,
                $block['fields'],
            );

            $rows[$sectionName] = $this->row(new SectionVersion, [
                'section_id' => $this->sectionIds[$sectionName],
                'version_number' => 1,
                'status' => VersionStatusEnum::Published,
                'resolved_value_lists' => ValueListSnapshot::ofLists($valueLists->whereIn('id', array_filter($listIdsOfTheSection))),
                'published_at' => now(),
                'usage_count' => 1,
            ]);
        }

        SectionVersion::query()->insert(array_values($rows));

        $this->sectionVersionIds = $this->idsOf($rows, 'section_id', SectionVersion::query());
    }

    /**
     * Create the fields of every section, each pointing at its list when it offers choices.
     */
    private function createFields(): void
    {
        $rows = [];

        foreach ($this->blocks as $sectionName => $block) {
            foreach ($block['fields'] as $index => $field) {
                $rows[] = $this->row(new Field, [
                    'section_version_id' => $this->sectionVersionIds[$sectionName],
                    'type' => $field['type'],
                    'key' => $field['key'],
                    'label_translation_key' => $field['label'],
                    'position' => $index + 1,
                    'value_list_id' => $this->valueListIds["{$sectionName}.{$field['key']}"] ?? null,
                    'options' => $field['options'],
                ]);
            }
        }

        Field::query()->insert($rows);
    }

    /**
     * Place each section on the page of its type. The title of a block without a name stays hidden.
     */
    private function placeSectionsOnPages(): void
    {
        $rows = [];

        foreach ($this->blocks as $sectionName => $block) {
            $rows[] = $this->row(new StructureVersionSection, [
                'structure_version_id' => $this->structureVersionIds[$block['type']],
                'structure_version_page_id' => $this->pageIds[$block['type']],
                'section_version_id' => $this->sectionVersionIds[$sectionName],
                'position' => $block['position'],
                'shows_title' => $block['name'] !== null,
            ]);
        }

        StructureVersionSection::query()->insert($rows);
    }

    /**
     * Tell each structure and each section which version is the published one. This comes last,
     * because a structure is created before its version and could not know its id until now. Each
     * update handles all the rows at once: the database looks up the version of each row itself.
     */
    private function markVersionsAsPublished(): void
    {
        Structure::query()->whereIn('id', $this->structureIds)->update([
            'published_version_id' => StructureVersion::query()->select('id')->whereColumn('structure_id', 'structures.id'),
        ]);

        Section::query()->whereIn('id', $this->sectionIds)->update([
            'published_version_id' => SectionVersion::query()->select('id')->whereColumn('section_id', 'sections.id'),
        ]);
    }

    /**
     * Prepare one row for an insert. Inserting many rows at once skips what Eloquent does when it
     * saves a model, so this converts the values, and adds the uuid and the dates. A column left out
     * keeps the default value of its table.
     *
     * @param  array<string, mixed>  $attributes
     * @return array<string, mixed>
     */
    private function row(Model $model, array $attributes): array
    {
        $model->fill(['account_id' => $this->user->account_id, ...$attributes]);
        $model->setUniqueIds();
        $model->updateTimestamps();

        return $model->getAttributes();
    }

    /**
     * Find the ids the database gave to the rows just inserted, since a grouped insert does not
     * return them. Each row is recognised by a column whose value is different in every row. The ids
     * come back under the names the rows had.
     *
     * With the rows ['call' => ['key' => 'call', ...]] and the column 'key', it returns ['call' => 12].
     *
     * @param  array<string, array<string, mixed>>  $rows
     * @param  Builder<covariant Model>  $query
     * @return array<string, int>
     */
    private function idsOf(array $rows, string $column, Builder $query): array
    {
        $ids = $query
            ->where('account_id', $this->user->account_id)
            ->whereIn($column, array_column($rows, $column))
            ->pluck('id', $column);

        return array_map(fn (array $row): int => $ids[$row[$column]], $rows);
    }

    /**
     * Write in the journal of the account that it received its types.
     */
    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::LifeEventTypesSeeded,
        );
    }
}
