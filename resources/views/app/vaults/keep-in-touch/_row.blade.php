{{-- One person in the Keep in touch view: when you were last in touch, the next moment, and what may be done. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var \App\ViewModels\Vaults\KeepInTouchRow $row
  @var \App\Enums\KeepInTouchViewEnum $view
  @var list<array{value: string, label: string}> $frequencies
--}}
@php
  $contact = $row->contact();
  $vault = $contact->vault;
  $target = 'keep-in-touch-tabs keep-in-touch-list';
  $status = $row->status();
@endphp
<li class="grid grid-cols-1 gap-3 border-b border-hairline-soft px-4 py-3 last:border-b-0 @3xl:grid-cols-[minmax(0,2.2fr)_minmax(0,1.4fr)_minmax(0,1.4fr)_16.5rem] @3xl:items-center @3xl:gap-4">
  <a href="{{ $row->url() }}" data-turbo="true" class="flex min-w-0 items-center gap-3 rounded-md text-ink no-underline focus-ring">
    <x-contact-avatar :name="$row->name()" :url="$row->avatarUrl()" :size="36" alt="" />

    <span class="flex min-w-0 flex-col gap-0.5">
      <span id="keep-in-touch-name-{{ $contact->id }}" class="truncate text-base font-semibold">{{ $row->name() }}</span>
      <span class="text-sm text-muted">{{ $row->frequency() }}</span>
    </span>
  </a>

  <div class="flex min-w-0 flex-col gap-0.5 text-sm">
    <span class="text-xs text-muted @3xl:sr-only">{{ __('Last in touch') }}</span>

    @if ($row->lastInTouchOn() === null)
      <span class="text-ink">{{ $row->sinceLastInTouch() }}</span>
    @else
      <span class="text-ink">{{ $row->lastInTouchOn() }}</span>
      <span class="text-xs text-muted">{{ $row->sinceLastInTouch() }}</span>
    @endif
  </div>

  <div class="flex min-w-0 flex-col items-start gap-1 text-sm">
    <span class="text-xs text-muted @3xl:sr-only">{{ __('Next suggested') }}</span>

    <x-badge :tone="$row->tone()">{{ $status === \App\Enums\KeepInTouchStatusEnum::Overdue ? $row->standing() : $row->statusLabel() }}</x-badge>

    <span class="text-xs text-muted">{{ $row->nextOn() }}</span>
  </div>

  <div class="flex flex-wrap items-center gap-1.5 @3xl:justify-end">
    @if ($status->needsAttention())
      @include('app.vaults.keep-in-touch._snooze-menu', [
        'row' => $row,
        'action' => route('contacts.rhythm.snooze.update', ['vault' => $vault, 'contact' => $contact]),
        'target' => $target,
        'return' => $view->value,
        'errorId' => null,
        'nameId' => "keep-in-touch-name-{$contact->id}",
      ])
    @endif

    @if ($status === \App\Enums\KeepInTouchStatusEnum::Snoozed)
      <x-form method="delete" :action="route('contacts.rhythm.snooze.destroy', ['vault' => $vault, 'contact' => $contact])" :x-target="$target">
        <input type="hidden" name="return" value="{{ $view->value }}" />
        <x-button variant="ghost" size="small" :aria-label="__('Cancel snooze for :name', ['name' => $row->name()])">{{ __('Cancel snooze') }}</x-button>
      </x-form>
    @endif

    <x-actions-menu :label="__('Change how often to keep in touch with :name', ['name' => $row->name()])">
      @foreach ($frequencies as $frequency)
        <x-form method="put" :action="route('contacts.rhythm.update', ['vault' => $vault, 'contact' => $contact])" :x-target="$target">
          <input type="hidden" name="frequency" value="{{ $frequency['value'] }}" />
          <input type="hidden" name="return" value="{{ $view->value }}" />
          <button
            type="submit"
            role="menuitemradio"
            aria-checked="{{ $row->schedule()->rhythm()->frequency->value === $frequency['value'] ? 'true' : 'false' }}"
            class="flex min-h-8 w-full cursor-pointer items-center gap-2.5 rounded-md px-2.5 text-start font-sans text-base text-ink transition-colors hover:bg-hover focus-ring-inset"
          >
            <span class="flex size-4 shrink-0 items-center justify-center">
              @if ($row->schedule()->rhythm()->frequency->value === $frequency['value'])
                <x-icon name="check" :size="14" :stroke-width="1.8" />
              @endif
            </span>
            {{ $frequency['label'] }}
          </button>
        </x-form>
      @endforeach

      <div role="separator" class="-mx-1 my-1 h-px bg-hairline"></div>

      <x-actions-menu.item :href="$row->url()" data-turbo="true">
        {{ __('Another rhythm, on their page') }}
      </x-actions-menu.item>
    </x-actions-menu>

    <x-delete-action
      :title="__('Stop keeping in touch with :name?', ['name' => $row->name()])"
      :confirm="__('Turn off')"
      :action="route('contacts.rhythm.destroy', ['vault' => $vault, 'contact' => $contact, 'return' => $view->value])"
      :label="__('Turn off')"
      :trigger-label="__('Turn off Keep in touch with :name', ['name' => $row->name()])"
      variant="ghost"
      size="small"
      :irreversible="false"
    >
      <p>{{ __('Monica stops suggesting a moment to reconnect with :name. Last in touch and the life events you share stay as they are.', ['name' => $row->name()]) }}</p>
    </x-delete-action>
  </div>
</li>
