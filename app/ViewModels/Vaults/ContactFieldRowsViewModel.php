<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Vaults;

use App\Enums\DateFormatEnum;
use App\Enums\FieldTypeEnum;
use App\Helpers\AvailableLocales;
use App\Helpers\FieldValueFormatter;
use App\Helpers\SupportMarkdown;
use App\Models\Contact;
use App\Models\Field;
use App\Models\FieldValueRow;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ContactFieldRowsViewModel
{
    public const int PER_PAGE = 10;

    /** @var LengthAwarePaginator<int, FieldValueRow>|null */
    private ?LengthAwarePaginator $rows = null;

    /** @param  EloquentCollection<int, FieldValueRow>|null  $preloadedRows */
    public function __construct(
        private readonly User $user,
        private readonly Vault $vault,
        private readonly Contact $contact,
        private readonly Field $field,
        private readonly int $page = 1,
        private readonly ?int $total = null,
        private readonly ?EloquentCollection $preloadedRows = null,
    ) {}

    public function field(): Field
    {
        return $this->field;
    }

    public function page(): int
    {
        return $this->page;
    }

    public function readsAsNotes(): bool
    {
        if (! $this->field->type->isRepeater()) {
            return false;
        }

        $answers = $this->children();

        return $answers->count() === 1 && $answers->first()?->type === FieldTypeEnum::Textarea;
    }

    /** @return LengthAwarePaginator<int, FieldValueRow> */
    public function rows(): LengthAwarePaginator
    {
        if ($this->rows !== null) {
            return $this->rows;
        }

        $path = route('contacts.fieldRows.index', [
            'vault' => $this->vault,
            'contact' => $this->contact,
            'field' => $this->field,
        ]);

        if ($this->preloadedRows !== null) {
            $ordered = $this->readsAsNotes()
                ? $this->preloadedRows->sortBy([['created_at', 'desc'], ['id', 'desc']])
                : $this->preloadedRows->sortBy([['position', 'asc'], ['id', 'asc']]);

            return $this->rows = new LengthAwarePaginator(
                $ordered->take(self::PER_PAGE)->values(),
                $this->total ?? $this->preloadedRows->count(),
                self::PER_PAGE,
                1,
                ['path' => $path, 'pageName' => 'page'],
            );
        }

        $query = $this->contact
            ->fieldValueRows()
            ->where('field_id', $this->field->id)
            ->with(['values' => fn ($query) => $query->attached()->with(['field', 'valueListItem', 'file.vault', 'relatedContact.vault', 'relatedEntity.vault', 'relatedEntity.entityType'])]);

        $query = $this->readsAsNotes()
            ? $query->orderByDesc('created_at')->orderByDesc('id')
            : $query->orderBy('position')->orderBy('id');

        return $this->rows = $query
            ->paginate(self::PER_PAGE, ['*'], 'page', $this->page, $this->total)
            ->withPath($path);
    }

    /** @return array<int, array{id: int, fields: array<int, array<string, mixed>>}> */
    public function shapedRows(): array
    {
        return array_map(fn (FieldValueRow $row): array => $this->shapeRow($row), $this->rows()->items());
    }

    /** @return array{id: int, fields: array<int, array<string, mixed>>} */
    public function shapeRow(FieldValueRow $row): array
    {
        return [
            'id' => $row->id,
            'fields' => $this->children()
                ->map(fn (Field $child): array => $this->answerOn($row, $child))
                ->values()
                ->all(),
        ];
    }

    /** @return array<int, array{id: int, shownHtml: string, hiddenHtml: string, addedLine: string}> */
    public function noteEntries(): array
    {
        $entries = [];

        foreach ($this->rows()->items() as $row) {
            $entry = $this->shapeNote($row);

            if ($entry !== null) {
                $entries[] = $entry;
            }
        }

        return $entries;
    }

    /** @return array{id: int, shownHtml: string, hiddenHtml: string, addedLine: string}|null */
    public function shapeNote(FieldValueRow $row): ?array
    {
        $text = trim((string) $row->values->first()?->value_text);

        if ($text === '') {
            return null;
        }

        [$shownHtml, $hiddenHtml] = $this->splitNoteHtml(SupportMarkdown::toHtml($text));

        return [
            'id' => $row->id,
            'shownHtml' => $shownHtml,
            'hiddenHtml' => $hiddenHtml,
            'addedLine' => __('Added :date', [
                'date' => DateFormatEnum::write($row->created_at->setTimezone($this->user->timezone), $this->dateFormat()),
            ]),
        ];
    }

    /**
     * The note is drawn as a whole first, so a block that carries a blank
     * line inside it (a fenced code block, a list) stays in one piece, and
     * the drawing is then cut after its second top level block.
     *
     * @return array{0: string, 1: string}
     */
    private function splitNoteHtml(string $html): array
    {
        $html = mb_trim($html);
        $blocks = [];
        $depth = 0;
        $start = 0;
        $void = ['area', 'base', 'br', 'col', 'embed', 'hr', 'img', 'input', 'link', 'meta', 'source', 'track', 'wbr'];

        $pattern = '/<(\/?)([a-zA-Z][a-zA-Z0-9]*)(?:[^>"\']|"[^"]*"|\'[^\']*\')*>/';
        preg_match_all($pattern, $html, $matches, PREG_OFFSET_CAPTURE);

        foreach ($matches[0] as $index => [$tag, $offset]) {
            $end = $offset + strlen($tag);
            $name = mb_strtolower($matches[2][$index][0]);

            if ($matches[1][$index][0] === '/') {
                $depth = max(0, $depth - 1);

                if ($depth === 0) {
                    $blocks[] = mb_trim(substr($html, $start, $end - $start));
                    $start = $end;
                }

                continue;
            }

            if (in_array($name, $void, true) || str_ends_with(rtrim($tag), '/>')) {
                if ($depth === 0) {
                    $blocks[] = mb_trim(substr($html, $start, $end - $start));
                    $start = $end;
                }

                continue;
            }

            $depth++;
        }

        $rest = mb_trim(substr($html, $start));

        if ($rest !== '') {
            $blocks[] = $rest;
        }

        return [implode("\n", array_slice($blocks, 0, 2)), implode("\n", array_slice($blocks, 2))];
    }

    public function nextPageUrl(): ?string
    {
        return $this->rows()->nextPageUrl();
    }

    public function rowsId(): string
    {
        return "field-{$this->field->id}-rows";
    }

    public function footerId(): string
    {
        return "field-{$this->field->id}-more";
    }

    public function showsEnd(): bool
    {
        return $this->page > 1;
    }

    public function count(): int
    {
        return count($this->rows()->items());
    }

    /** @return array{rowsId: string, footerId: string, nextPageUrl: string|null, showsEnd: bool, count: int} */
    public function more(): array
    {
        return [
            'rowsId' => $this->rowsId(),
            'footerId' => $this->footerId(),
            'nextPageUrl' => $this->nextPageUrl(),
            'showsEnd' => $this->showsEnd(),
            'count' => $this->count(),
        ];
    }

    /** @return Collection<int, Field> */
    private function children(): Collection
    {
        return $this->field->children->filter(fn (Field $child): bool => $child->type->storesValue());
    }

    /** @return array<string, mixed> */
    private function answerOn(FieldValueRow $row, Field $child): array
    {
        $value = $row->values->firstWhere('field_id', $child->id);

        return [
            'id' => $child->id,
            'label' => $child->label,
            'help' => $child->help_text,
            'field' => $child,
            'rawValue' => $value,
            'value' => $value === null ? null : $this->formatter()->format($value),
        ];
    }

    private function formatter(): FieldValueFormatter
    {
        return once(fn (): FieldValueFormatter => new FieldValueFormatter($this->user));
    }

    private function dateFormat(): string
    {
        return $this->user->date_format->value
            ?? (string) AvailableLocales::details(app()->getLocale())['date_format'];
    }
}
