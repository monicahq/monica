<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Vaults;

use App\Enums\ContactSortEnum;
use App\Enums\SortDirectionEnum;
use App\Enums\VaultColourEnum;
use App\Exceptions\FilterTimedOut;
use App\Helpers\FieldValueFormatter;
use App\Helpers\FilterCatalogue;
use App\Helpers\FilterDefinition;
use App\Helpers\FilterQuery;
use App\Helpers\FilterScope;
use App\Models\Contact;
use App\Models\Entity;
use App\Models\SmartList;
use App\Models\Template;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Support\Str;

/**
 * The screen where a smart list is written: its details, the templates it looks at, the
 * conditions with what each can ask about, and the preview under them. The preview reads the
 * definition being written, never the saved one, and says which of five states it is in.
 */
class SmartListBuilderViewModel
{
    public const int PREVIEW_SIZE = 10;

    private ?FilterDefinition $definition = null;

    /** @var array{count: int, people: list<array{name: string, initials: string, details: string, url: string}>}|null */
    private ?array $preview = null;

    private bool $timedOut = false;

    /**
     * @param  array<string, mixed>|null  $draft
     * @param  list<string>|null  $draftTemplateIds
     */
    public function __construct(
        private readonly User $user,
        private readonly Vault $vault,
        private readonly ?SmartList $smartList = null,
        private readonly ?array $draft = null,
        private readonly ?array $draftTemplateIds = null,
        private readonly bool $usesDraft = false,
        private readonly ?string $suggestion = null,
    ) {}

    public function vault(): Vault
    {
        return $this->vault;
    }

    public function user(): User
    {
        return $this->user;
    }

    public function smartList(): ?SmartList
    {
        return $this->smartList;
    }

    public function title(): string
    {
        return $this->smartList === null ? __('New smart list') : __('Edit :name', ['name' => $this->smartList->name]);
    }

    public function formAction(): string
    {
        return $this->smartList === null
            ? route('smartLists.create', $this->vault)
            : route('smartLists.update', ['vault' => $this->vault, 'smartList' => $this->smartList]);
    }

    public function formMethod(): string
    {
        return $this->smartList === null ? 'post' : 'put';
    }

    public function previewUrl(): string
    {
        return route('smartLists.preview.show', $this->vault);
    }

    public function cancelUrl(): string
    {
        return $this->smartList === null
            ? route('smartLists.index', $this->vault)
            : route('smartLists.show', ['vault' => $this->vault, 'smartList' => $this->smartList]);
    }

    public function name(): string
    {
        return (string) old('name', $this->smartList->name ?? $this->suggested()['name'] ?? '');
    }

    public function description(): string
    {
        return (string) old('description', $this->smartList->description ?? $this->suggested()['description'] ?? '');
    }

    public function icon(): string
    {
        return (string) old('icon', $this->smartList->icon ?? $this->suggested()['icon'] ?? SmartList::ICONS[0]);
    }

    public function colour(): string
    {
        return (string) old('colour', $this->smartList?->colour->value ?? VaultColourEnum::Blue->value);
    }

    /** @return list<string> */
    public function icons(): array
    {
        return SmartList::ICONS;
    }

    /** @return list<array{value: string, label: string, tint: string, swatch: string}> */
    public function colours(): array
    {
        return array_map(fn (VaultColourEnum $colour): array => [
            'value' => $colour->value,
            'label' => __($colour->label()),
            'tint' => $colour->tint(),
            'swatch' => $colour->value,
        ], VaultColourEnum::cases());
    }

    /** @return list<array{id: int, name: string}> */
    public function months(): array
    {
        return array_map(fn (int $month): array => [
            'id' => $month,
            'name' => CarbonImmutable::create(2000, $month, 1)->locale(app()->getLocale())->translatedFormat('F'),
        ], range(1, 12));
    }

    /** @return array<string, string> */
    public function addressParts(): array
    {
        return FieldValueFormatter::addressPartNames();
    }

    /** @return list<string>|null */
    public function templateIds(): ?array
    {
        if ($this->usesDraft) {
            return $this->draftTemplateIds;
        }

        $oldScope = old('template_scope');

        if ($oldScope === 'all') {
            return null;
        }

        if ($oldScope === 'some') {
            return array_values(array_filter((array) old('template_ids', []), is_string(...)));
        }

        return $this->smartList?->template_ids;
    }

    /**
     * The contact templates of the account, with how many people of this vault each describes.
     *
     * @return list<array{id: string, name: string, count: int, isChosen: bool}>
     */
    public function templates(): array
    {
        $chosen = $this->templateIds() ?? [];

        $templates = $this->vaultScope()->templates();
        $counts = Contact::query()
            ->join('structure_versions', 'structure_versions.id', '=', 'contacts.structure_version_id')
            ->where('contacts.vault_id', $this->vault->id)
            ->where('contacts.is_archived', false)
            ->groupBy('structure_versions.structure_id')
            ->selectRaw('structure_versions.structure_id, count(*) as total')
            ->toBase()
            ->pluck('total', 'structure_id');

        return $templates->map(fn (Template $template): array => [
            'id' => $template->uuid,
            'name' => $template->name,
            'count' => (int) $counts->get($template->structure->id, 0),
            'isChosen' => in_array($template->uuid, $chosen, true),
        ])
            ->values()
            ->all();
    }

    /**
     * What a condition can ask about, for the builder to offer.
     *
     * @return array<string, mixed>
     */
    public function catalogue(): array
    {
        return new FilterCatalogue(scope: $this->vaultScope(), includeRecordSamples: false)->toArray();
    }

    /** @return array<string, string> */
    public function chosenRecordNames(): array
    {
        $ids = [];
        $collect = function (array $node) use (&$collect, &$ids): void {
            $id = match ($node['criterion'] ?? null) {
                'relationship' => $node['parameters']['contact'] ?? null,
                'field' => ($node['fields'][0]['type'] ?? null) === 'relation' ? ($node['value'] ?? null) : null,
                default => null,
            };

            if (is_string($id) && Str::isUuid($id)) {
                $ids[$id] = $id;
            }

            foreach ((array) ($node['conditions'] ?? []) as $child) {
                if (is_array($child)) {
                    $collect($child);
                }
            }
        };
        $collect($this->tree());

        if ($ids === []) {
            return [];
        }

        return [
            ...Contact::query()->where('vault_id', $this->vault->id)->whereIn('uuid', $ids)->get()
                ->mapWithKeys(fn (Contact $contact): array => [$contact->uuid => $contact->name])->all(),
            ...Entity::query()->where('vault_id', $this->vault->id)->whereIn('uuid', $ids)->get(['uuid', 'name'])
                ->mapWithKeys(fn (Entity $entity): array => [$entity->uuid => $entity->name])->all(),
        ];
    }

    /** @return array<string, mixed> */
    public function tree(): array
    {
        if ($this->usesDraft) {
            return $this->draft ?? ['match' => 'all', 'conditions' => []];
        }

        $old = old('definition');

        if (is_string($old)) {
            $decoded = json_decode($old, true);

            if (is_array($decoded)) {
                return $decoded;
            }
        }

        return $this->smartList->definition ?? $this->suggested()['tree'] ?? ['match' => 'all', 'conditions' => []];
    }

    /** @return array{name: string, description: string, icon: string, tree: array<string, mixed>}|null */
    private function suggested(): ?array
    {
        if ($this->smartList !== null || $this->suggestion === null) {
            return null;
        }

        return new SmartListSuggestions(vault: $this->vault)->find($this->suggestion);
    }

    /** @return list<array{path: list<int>, kind: string, reason: string}> */
    public function issues(): array
    {
        return $this->definition()->issues();
    }

    /**
     * Which of the five states the preview is in: no condition yet, on hold, too slow to compute,
     * nobody, or people.
     */
    public function previewState(): string
    {
        if ($this->definition()->isOnHold()) {
            return 'on-hold';
        }

        if (! $this->definition()->hasEvaluableCondition()) {
            return 'no-condition';
        }

        if ($this->preview() === null) {
            return 'timed-out';
        }

        return $this->preview()['count'] === 0 ? 'nobody' : 'people';
    }

    /** @return list<string> */
    public function onHoldReasons(): array
    {
        return array_values(array_unique(array_column(
            array_filter($this->issues(), fn (array $issue): bool => $issue['kind'] === 'invalid'),
            'reason',
        )));
    }

    public function incompleteLine(): ?string
    {
        $count = $this->definition()->incompleteCount();

        if ($count === 0) {
            return null;
        }

        return trans_choice(':count condition is not finished and is left out of the preview.|:count conditions are not finished and are left out of the preview.', $count);
    }

    public function countLine(): string
    {
        return trans_choice(':count person matches.|:count people match.', $this->preview()['count'] ?? 0);
    }

    public function previewSummary(): string
    {
        $summary = match ($this->previewState()) {
            'on-hold' => __('Results are on hold'),
            'no-condition' => __('Add a condition to see who belongs.'),
            'timed-out' => __('These conditions took too long to compute. Try fewer, or narrower, conditions.'),
            default => $this->countLine(),
        };

        if ($this->previewState() === 'on-hold' || $this->incompleteLine() === null) {
            return $summary;
        }

        return "{$summary} {$this->incompleteLine()}";
    }

    public function countBadge(): ?string
    {
        if (! in_array($this->previewState(), ['people', 'nobody'], true)) {
            return null;
        }

        return trans_choice(':count person|:count people', $this->preview()['count'] ?? 0);
    }

    /**
     * The sentence above the save button, saying how many of the vault the list would hold. The
     * name is left as a marker, since it changes as it is typed.
     */
    public function reachLine(): ?string
    {
        if ($this->countBadge() === null) {
            return null;
        }

        $headcount = once(fn (): int => Contact::query()
            ->where('vault_id', $this->vault->id)
            ->where('is_archived', false)
            ->count());

        return trans_choice(':matched of :count person would be on “:name” today.|:matched of :count people would be on “:name” today.', $headcount, [
            'matched' => $this->preview()['count'] ?? 0,
            'name' => '__name__',
        ]);
    }

    /** @return list<array{name: string, initials: string, details: string, url: string}> */
    public function previewPeople(): array
    {
        return $this->preview()['people'] ?? [];
    }

    public function morePeopleLine(): ?string
    {
        $rest = ($this->preview()['count'] ?? 0) - count($this->previewPeople());

        return $rest > 0 ? trans_choice('[0,*]And :count more.', $rest) : null;
    }

    /** @return array{count: int, people: list<array{name: string, initials: string, details: string, url: string}>}|null */
    private function preview(): ?array
    {
        if ($this->preview !== null || $this->timedOut) {
            return $this->preview;
        }

        try {
            return $this->preview = FilterQuery::withinTimeLimit(function (): array {
                $query = new FilterQuery(definition: $this->definition())->contacts();

                return [
                    'count' => (clone $query)->count(),
                    'people' => $query->sortedBy(ContactSortEnum::Name, SortDirectionEnum::Ascending)
                        ->limit(self::PREVIEW_SIZE)
                        ->with('structureVersion.structure.owner')
                        ->get()
                        ->map(fn (Contact $contact): array => [
                            'name' => $contact->name,
                            'initials' => $contact->initials,
                            'details' => $this->details($contact),
                            'url' => route('contacts.show', ['vault' => $this->vault, 'contact' => $contact]),
                        ])
                        ->all(),
                ];
            });
        } catch (FilterTimedOut) {
            $this->timedOut = true;

            return null;
        }
    }

    private function details(Contact $contact): string
    {
        $owner = $contact->structureVersion->structure->owner;
        $template = $owner instanceof Template ? $owner->name : null;

        $lastInTouch = $contact->last_interaction_at;

        if ($lastInTouch === null) {
            $since = __('Never in touch');
        } else {
            $today = CarbonImmutable::parse(CarbonImmutable::now($this->user->timezone)->toDateString(), 'UTC');
            $days = max(0, (int) CarbonImmutable::parse($lastInTouch->toDateString(), 'UTC')->diffInDays($today));

            $since = $days === 0
                ? __('In touch today')
                : __('Last in touch :span ago', ['span' => KeepInTouchRow::span($days)]);
        }

        return $template === null ? $since : "{$template} · {$since}";
    }

    private function definition(): FilterDefinition
    {
        return $this->definition ??= new FilterDefinition(tree: $this->tree(), scope: $this->scope());
    }

    private function vaultScope(): FilterScope
    {
        return once(fn (): FilterScope => new FilterScope(user: $this->user, vault: $this->vault));
    }

    private function scope(): FilterScope
    {
        if ($this->templateIds() === null) {
            return $this->vaultScope();
        }

        return new FilterScope(user: $this->user, vault: $this->vault, templateUuids: $this->templateIds());
    }
}
