{{-- The custom fields of the life event type being recorded, and the details still on offer. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var \App\Models\LifeEventType|null $lifeEventType
  @var array<int, array{id: int, label: string, field: \App\Models\Field, rawValue: \App\Models\FieldValue|null, hasOldValue: bool}> $fields
  @var \App\Models\Vault $vault
  @var array<string, array{label: string, hint: string|null}> $pieces
--}}
@php
  use App\Enums\FieldTypeEnum;

  $line = 'grid gap-2 border-b border-hairline-soft px-4 py-3.5 sm:grid-cols-[140px_minmax(0,1fr)] sm:gap-4';
  $label = 'text-[13px] font-medium text-ink';
  $pill = 'flex h-7.5 cursor-pointer items-center rounded-full border border-hairline bg-canvas px-3 text-[13px] font-medium text-body has-checked:border-primary has-checked:bg-primary has-checked:text-on-primary has-focus-visible:ring-[3px] has-focus-visible:ring-focus-ring/45';
  $offer = 'focus-ring inline-flex h-7.5 cursor-pointer items-center gap-1.5 rounded-full border border-hairline bg-card px-3 text-[13px] font-medium text-body hover:bg-hover hover:text-ink';
@endphp

<div id="life-event-custom-fields" x-merge="replace" class="flex flex-col">
  @foreach ($fields as $field)
    @php
      $piece = 'field-'.$field['id'];
      $labelId = 'life-event-field-'.$field['id'].'-label';
      $helpId = 'life-event-field-'.$field['id'].'-help';
      $errorId = 'life-event-field-'.$field['id'].'-error';
      $type = $field['field']->type;
      $isChoice = $type === FieldTypeEnum::Radio;
      $isRequired = $field['field']->is_required;
      $error = $errors->get('fields.'.$field['id']);
      $choices = $isChoice && $field['field']->valueList
          ? $field['field']->valueList->items->where('is_active', true)->sortBy('position')->values()
          : collect();
      $chosen = $field['rawValue']?->value_list_item_id;
      $describedBy = trim(($field['field']->help_text ? $helpId : '').' '.($error ? $errorId : ''));
      $innerLabels = $type === FieldTypeEnum::Address || $type->isRepeater()
          ? '[&>fieldset>legend]:sr-only'
          : '[&_.text-label]:sr-only';
    @endphp

    <fieldset
      data-custom-field
      data-piece="{{ $piece }}"
      data-label="{{ $field['label'] }}"
      @if ($field['hasOldValue']) x-init="openPiece('{{ $piece }}', false)" @endif
      x-show="isOpen('{{ $piece }}')"
      x-bind:disabled="! isOpen('{{ $piece }}')"
      x-cloak
      class="{{ $line }} transition-colors duration-(--duration-slow) ease-[cubic-bezier(0.22,1,0.36,1)]"
      x-bind:class="flashing === '{{ $piece }}' ? 'bg-card' : ''"
    >
      @if ($type->holdsAFile())
        <input type="hidden" name="kept_files[]" value="{{ $field['id'] }}" />
      @endif

      <span class="flex flex-col gap-0.5 sm:pt-2" @unless ($isChoice) aria-hidden="true" @endunless>
        <span id="{{ $labelId }}" class="{{ $label }}">
          {{ $field['label'] }}

          @unless ($isRequired)
            <span class="text-xs font-normal text-muted">{{ __('optional') }}</span>
          @endunless
        </span>

        @if ($isChoice && $field['field']->help_text)
          <span id="{{ $helpId }}" class="text-[12.5px] text-muted">{{ $field['field']->help_text }}</span>
        @endif
      </span>

      <div class="flex items-start gap-2">
        <div class="flex min-w-0 flex-1 flex-col gap-1.5">
          @if ($isChoice)
            <div
              role="radiogroup"
              aria-labelledby="{{ $labelId }}"
              @if ($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif
              @if ($isRequired) aria-required="true" @endif
              @if ($error) aria-invalid="true" @endif
              class="flex flex-wrap gap-1.5 pt-0.75"
            >
              @foreach ($choices as $choice)
                <label class="{{ $pill }}">
                  <input type="radio" class="sr-only" name="fields[{{ $field['id'] }}]" value="{{ $choice->id }}" @checked($chosen === $choice->id) />
                  {{ $choice->label }}
                </label>
              @endforeach

              @unless ($isRequired)
                <label class="{{ $pill }}">
                  <input type="radio" class="sr-only" name="fields[{{ $field['id'] }}]" value="" @checked($chosen === null) />
                  {{ __('Not recorded') }}
                </label>
              @endunless
            </div>

            <x-error :id="$errorId" :messages="$error" />
          @else
            <div class="{{ $innerLabels }}">
              <x-field-input
                :field="$field['field']"
                :value="$field['rawValue']"
                :reminder="null"
                :messages="$errors"
                :error="$error"
                :vault="$vault"
              />
            </div>
          @endif
        </div>

        <x-button.ghost type="button" size="small" x-on:click="closePiece('{{ $piece }}')" aria-label="{{ __('Remove :name', ['name' => $field['label']]) }}" class="mt-0.5">
          <x-icon name="close" :size="14" />
        </x-button.ghost>
      </div>
    </fieldset>
  @endforeach

  <div class="grid gap-2 px-4 pt-3.5 pb-4.5 sm:grid-cols-[140px_minmax(0,1fr)] sm:gap-4">
    <span class="flex flex-col gap-0.5">
      <span class="{{ $label }}">{{ __('Add a detail') }}</span>
      <span class="text-[12.5px] text-muted">{{ __('Optional') }}</span>
    </span>

    <div class="flex flex-col gap-3">
      <div class="flex flex-wrap gap-2">
        @foreach ($pieces as $piece => $copy)
          <button type="button" data-offer="{{ $piece }}" x-show="! isOpen('{{ $piece }}')" x-on:click="openPiece('{{ $piece }}')" class="{{ $offer }}">
            <x-icon name="plus" :size="14" />
            {{ $copy['label'] }}
          </button>
        @endforeach

        @foreach ($fields as $field)
          <button type="button" data-offer="field-{{ $field['id'] }}" x-show="! isOpen('field-{{ $field['id'] }}')" x-on:click="openPiece('field-{{ $field['id'] }}')" class="{{ $offer }}">
            <x-icon name="plus" :size="14" />
            {{ $field['label'] }}
          </button>
        @endforeach
      </div>

      @if ($lifeEventType && $fields === [])
        <p class="text-[12.5px] text-pretty text-muted">
          {{ __(':type asks for nothing beyond the date and the people.', ['type' => $lifeEventType->name]) }}
          <x-link :href="route('settings.lifeEventTypes.edit', ['lifeEventType' => $lifeEventType])">{{ __('Add fields to this type') }}</x-link>
        </p>
      @endif
    </div>
  </div>
</div>
