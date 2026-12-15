{{-- The Move button of a card on the Keep in touch board and the lanes it offers, for whoever does not drag. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var \App\ViewModels\Vaults\KeepInTouchCard $card
  @var array{id: int, lane: string, url: string, warning: string|null} $data
  @var \App\ViewModels\Vaults\KeepInTouchBoardViewModel $viewModel
  @var string $targets
--}}
@php
  $item = 'flex min-h-11 w-full md:min-h-8 cursor-pointer items-center gap-2.5 rounded-md px-2.5 text-start font-sans text-base text-ink transition-colors hover:bg-hover focus-ring-inset';
@endphp
<x-actions-menu
  :label="__('Move :name to another column', ['name' => $card->name()])"
  :trigger-id="'keep-in-touch-move-'.$card->id()"
  variant="ghost"
  width="wide"
>
  <x-slot:glyph>
    <x-icon name="chevron-down" :size="15" :stroke-width="1.6" />
  </x-slot:glyph>

  <x-caption class="px-2.5 pt-1.5 pb-1">{{ __('Move to') }}</x-caption>

  @foreach ($viewModel->moveTargets() as $target)
    @php
      $current = $target['value'] === $card->lane()->value;
    @endphp

    @if ($target['value'] === \App\Enums\KeepInTouchLaneEnum::Undecided->value && $data['warning'] !== null)
      <button type="button" role="menuitemradio" aria-checked="false" @click="menuOpen = false; move(@js($data), 'undecided')" class="{{ $item }}">
        <span class="flex size-4 shrink-0 items-center justify-center"></span>
        {{ $target['label'] }}
      </button>
    @else
      <x-form method="put" :action="$card->moveUrl()" x-target.nofocus="{{ $targets }}">
        <input type="hidden" name="lane" value="{{ $target['value'] }}" />
        <input type="hidden" name="query" value="{{ $viewModel->query() }}" />
        <button type="submit" role="menuitemradio" aria-checked="{{ $current ? 'true' : 'false' }}" class="{{ $item }}">
          <span class="flex size-4 shrink-0 items-center justify-center">
            @if ($current)
              <x-icon name="check" :size="14" :stroke-width="1.8" />
            @endif
          </span>
          {{ $target['label'] }}
        </button>
      </x-form>
    @endif
  @endforeach

  <div role="separator" class="-mx-1 my-1 h-px bg-hairline"></div>

  <x-actions-menu.item :href="$card->url()">{{ __('Another rhythm, on their page') }}</x-actions-menu.item>
</x-actions-menu>
