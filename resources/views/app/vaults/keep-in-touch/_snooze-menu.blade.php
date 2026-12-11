{{-- The Snooze menu of one contact: the days it offers, and a day of your own. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var \App\ViewModels\Vaults\KeepInTouchRow $row
  @var string $action
  @var string $target
  @var string|null $return
  @var string|null $errorId
  @var string|null $nameId
--}}
<x-actions-menu
  :label="__('Snooze :name', ['name' => $row->name()])"
  :text="__('Snooze')"
  variant="secondary"
  :trigger-id="'snooze-trigger-'.$row->contact()->id"
  :labelledby="$nameId === null ? null : 'snooze-trigger-'.$row->contact()->id.' '.$nameId"
>
  <x-slot:glyph>
    <x-icon name="chevron-down" :size="14" :stroke-width="1.7" ::class="menuOpen && 'rotate-180'" class="transition-transform duration-(--duration-standard)" />
  </x-slot:glyph>

  @foreach ($row->snoozeChoices() as $choice)
    <x-form method="put" :action="$action" :x-target="$target">
      <input type="hidden" name="until" value="{{ $choice['until'] }}" />

      @if ($return !== null)
        <input type="hidden" name="return" value="{{ $return }}" />
      @endif

      <button type="submit" role="menuitem" class="flex min-h-8 w-full cursor-pointer items-center justify-between gap-4 rounded-md px-2.5 text-start font-sans text-base text-ink transition-colors hover:bg-hover focus-ring-inset">
        {{ $choice['label'] }}
        <span class="text-sm text-muted">{{ $choice['date'] }}</span>
      </button>
    </x-form>
  @endforeach

  <div role="separator" class="-mx-1 my-1 h-px bg-hairline"></div>

  <x-form method="put" :action="$action" :x-target="$target" @click.stop class="flex flex-col gap-2 px-2.5 py-2">
    @if ($return !== null)
      <input type="hidden" name="return" value="{{ $return }}" />
    @endif

    <label for="snooze-until-{{ $row->contact()->id }}" class="text-sm text-ink">{{ __('Pick a date') }}</label>

    <div class="flex items-center gap-2">
      <input
        type="date"
        id="snooze-until-{{ $row->contact()->id }}"
        name="until"
        min="{{ $row->snoozeChoices()[0]['until'] }}"
        required
        @if ($errorId !== null && $errors->has('until')) aria-invalid="true" aria-describedby="{{ $errorId }}" @endif
        class="h-8 min-w-0 flex-1 rounded-md border border-hairline-strong bg-input px-2.5 font-sans text-sm text-ink focus-ring-field aria-[invalid=true]:border-error"
      />

      <x-button.secondary type="submit" size="small">{{ __('Snooze') }}</x-button.secondary>
    </div>
  </x-form>
</x-actions-menu>
