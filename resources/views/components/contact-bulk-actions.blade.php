{{-- What can be done to the people chosen on a list: change their category, delete them, undo a change. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var \App\Models\Vault $vault
  @var list<array{id: int, label: string}> $menuCategories
  @var string $categoryChangeUrl
  @var string $selectionLimitLine
  @var array{line: string|null, unchangedLine: string|null, restorations: list<array{contact: string, categories: list<int>}>}|null $categoryChange
  @var string|null $returnTo
--}}
@props([
  'vault',
  'menuCategories',
  'categoryChangeUrl',
  'selectionLimitLine',
  'categoryChange' => null,
  'returnTo' => null,
])
@if ($categoryChange !== null)
  <x-notice tone="quiet" icon="check-circle">
    <span id="contact-category-change">{{ $categoryChange['line'] }} {{ $categoryChange['unchangedLine'] }}</span>

    @if ($categoryChange['line'] !== null)
      <x-slot:action>
        <x-form method="put" :action="$categoryChangeUrl">
          <input type="hidden" name="restores" value="1" />
          @if ($returnTo !== null)
            <input type="hidden" name="smart_list" value="{{ $returnTo }}" />
          @endif

          @foreach ($categoryChange['restorations'] as $index => $restoration)
            <input type="hidden" name="contacts[{{ $index }}][contact]" value="{{ $restoration['contact'] }}" />

            @foreach ($restoration['categories'] as $categoryId)
              <input type="hidden" name="contacts[{{ $index }}][categories][]" value="{{ $categoryId }}" />
            @endforeach
          @endforeach

          <x-button.secondary size="small" aria-describedby="contact-category-change" x-init="$nextTick(() => $el.focus())">{{ __('Undo') }}</x-button.secondary>
        </x-form>
      </x-slot:action>
    @endif
  </x-notice>
@endif

{{ $slot }}

<div
  x-cloak
  x-show="count > 0"
  role="group"
  aria-label="{{ __('Actions for the selected people') }}"
  class="sticky top-4 z-20 flex flex-wrap items-center gap-1.5 self-start rounded-lg border border-hairline bg-canvas py-1.25 pe-1.25 ps-3.5 shadow-pop motion-safe:animate-toolbar-in"
>
  <span class="pe-2 text-sm font-semibold whitespace-nowrap text-ink tabular-nums" x-text="label"></span>

  <span class="h-5 w-px bg-hairline" aria-hidden="true"></span>

  @if ($menuCategories === [])
    <x-button type="button" variant="ghost" size="small" aria-disabled="true" aria-describedby="contact-categories-empty">
      <x-slot:icon>
        <x-icon name="tag" :size="15" :stroke-width="1.5" />
      </x-slot:icon>

      {{ __('Change category') }}
    </x-button>

    <span id="contact-categories-empty" class="text-xs text-muted">{{ __('Your list of categories is empty.') }}</span>
  @else
    <x-button x-show="overLimit" type="button" variant="ghost" size="small" aria-disabled="true" aria-describedby="contact-selection-limit">
      <x-slot:icon>
        <x-icon name="tag" :size="15" :stroke-width="1.5" />
      </x-slot:icon>

      {{ __('Change category') }}
    </x-button>

    <x-form x-show="! overLimit" method="put" :action="$categoryChangeUrl">
      @if ($returnTo !== null)
        <input type="hidden" name="smart_list" value="{{ $returnTo }}" />
      @endif
      <template x-for="(uuid, index) in selected" :key="uuid">
        <span>
          <input type="hidden" :name="`contacts[${index}][contact]`" :value="uuid" />

          <template x-if="category !== null">
            <input type="hidden" :name="`contacts[${index}][categories][]`" :value="category" />
          </template>
        </span>
      </template>

      <x-actions-menu :label="__('Change category')" :text="__('Change category')" variant="ghost" align="left">
        <x-slot:glyph>
          <x-icon name="tag" :size="15" :stroke-width="1.5" />
        </x-slot:glyph>

        <div role="group" aria-labelledby="contact-category-move-to">
          <x-caption id="contact-category-move-to" class="block px-2.5 pt-2 pb-1.5">{{ __('Move to') }}</x-caption>

          @foreach ($menuCategories as $menuCategory)
            <button type="button" role="menuitem" @click="menuOpen = false; changeCategory({{ $menuCategory['id'] }}, $el.form)" class="flex w-full cursor-pointer items-center gap-2.5 min-h-8 rounded-md px-2.5 text-start font-sans text-base text-ink transition-colors hover:bg-hover focus-ring-inset">
              {{ $menuCategory['label'] }}
            </button>
          @endforeach
        </div>

        <hr class="my-1 border-hairline" />

        <button type="button" role="menuitem" @click="menuOpen = false; changeCategory(null, $el.form)" class="flex w-full cursor-pointer items-center gap-2.5 min-h-8 rounded-md px-2.5 text-start font-sans text-base text-muted transition-colors hover:bg-hover focus-ring-inset">
          {{ __('Remove category') }}
        </button>
      </x-actions-menu>
    </x-form>
  @endif

  <x-form method="query" :action="route('contacts.deletion.show', $vault)" x-target="contact-deletion">
    @if ($returnTo !== null)
      <input type="hidden" name="smart_list" value="{{ $returnTo }}" />
    @endif
    <template x-for="uuid in selected" :key="uuid">
      <input type="hidden" name="contacts[]" :value="uuid" />
    </template>

    <x-button
      type="submit"
      variant="ghost"
      tone="danger"
      size="small"
      ::aria-disabled="overLimit"
      ::aria-describedby="overLimit && 'contact-selection-limit'"
      @click="if (overLimit) { $event.preventDefault() }"
    >{{ __('Delete') }}</x-button>
  </x-form>

  <span id="contact-selection-limit" x-show="overLimit" class="text-xs text-muted">{{ $selectionLimitLine }}</span>

  <span class="h-5 w-px bg-hairline" aria-hidden="true"></span>

  <x-icon-button icon="close" :label="__('Clear the selection')" @click="clear()" />
</div>

<div id="contact-deletion" role="status"></div>
