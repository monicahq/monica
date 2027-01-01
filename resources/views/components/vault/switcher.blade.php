{{-- The name of the vault at the head of its column, opening the list of vaults to switch to. --}}
{{--
  SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var \App\Models\Vault $vault
  @var \Illuminate\Database\Eloquent\Collection<int, \App\Models\Vault> $vaults
  @var bool $isFree
--}}
@props([
  'vault',
  'vaults',
  'isFree' => false,
])

@php
  $tile = 'flex shrink-0 items-center justify-center rounded-xs font-semibold text-white';
  $initial = mb_strtoupper((string) grapheme_substr($vault->name, 0, 1));
  $panelId = 'vault-switcher-'.$vault->id;
@endphp

<div
  x-data="{ open: false }"
  @ajax:before.window="open = false"
  @keydown.escape="if (open) { $event.stopPropagation(); open = false; $refs.trigger.focus() }"
  @focusout="if (! $el.contains($event.relatedTarget)) open = false"
  class="relative flex min-w-0 flex-1"
>
  <button
    type="button"
    x-ref="trigger"
    @click="open = ! open"
    @click.outside="open = false"
    :aria-expanded="open ? 'true' : 'false'"
    aria-controls="{{ $panelId }}"
    class="flex h-9 w-full min-w-0 cursor-pointer items-center gap-2 rounded-md px-2 text-start text-sm text-ink transition-colors duration-(--duration-fast) ease-out hover:bg-hover active:pressed-overlay focus-ring"
  >
    <span style="background: {{ $vault->colour }}" class="{{ $tile }} size-5.5 text-2xs" aria-hidden="true">{{ $initial }}</span>

    <span class="truncate font-semibold">{{ $vault->name }}</span>

    @if ($isFree)
      <x-badge class="shrink-0" aria-hidden="true">{{ __('Free') }}</x-badge>
    @endif

    <span class="sr-only">{{ __('Switch to another vault') }}</span>

    <x-icon
      name="chevron-down"
      :size="14"
      :stroke-width="1.6"
      class="ms-auto shrink-0 text-muted transition-transform duration-(--duration-standard)"
      ::class="open && 'rotate-180'"
    />
  </button>

  <div
    x-cloak
    x-show="open"
    x-anchor.fixed.bottom-start.offset.6="$refs.trigger"
    x-transition:enter="transition ease-out duration-(--duration-standard)"
    x-transition:enter-start="opacity-0"
    x-transition:leave="transition ease-out duration-(--duration-fast)"
    x-transition:leave-end="opacity-0"
    id="{{ $panelId }}"
    class="z-40 max-h-[calc(100dvh-4.5rem)] w-74 max-w-[calc(100vw-2rem)] overflow-y-auto rounded-lg border border-hairline bg-canvas p-1.5 shadow-pop"
  >
    <x-caption tone="muted" class="block px-2.5 pt-1.5 pb-1">{{ __('Your vaults') }}</x-caption>

    <ul class="flex flex-col gap-0.5">
      @foreach ($vaults as $option)
        <li class="flex">
          <a
            href="{{ route('vaults.show', $option) }}"
            data-turbo="true"
            @if ($option->is($vault)) aria-current="true" @endif
            class="flex w-full items-center gap-2.5 rounded-sm px-2.5 py-2 no-underline transition-colors duration-(--duration-fast) ease-out hover:bg-hover active:pressed-overlay focus-ring-inset aria-[current=true]:bg-hover"
          >
            <span style="background: {{ $option->colour }}" class="{{ $tile }} size-6 text-2xs" aria-hidden="true">{{ mb_strtoupper((string) grapheme_substr($option->name, 0, 1)) }}</span>

            <span class="min-w-0 flex-1 truncate text-sm font-semibold text-ink">{{ $option->name }}</span>

            <span class="flex w-4 shrink-0 items-center justify-center text-ink {{ $option->is($vault) ? '' : 'opacity-0' }}">
              <x-icon name="check" :size="15" :stroke-width="2" />
            </span>
          </a>
        </li>
      @endforeach
    </ul>

    <div class="-mx-1.5 mt-1.5 border-t border-hairline"></div>

    <a
      href="{{ route('vaults.new') }}"
      data-turbo="true"
      class="mt-1.5 flex items-center gap-2 rounded-sm px-2.5 py-2 text-sm text-body no-underline transition-colors duration-(--duration-fast) ease-out hover:bg-hover active:pressed-overlay hover:text-ink focus-ring-inset"
    >
      <x-icon name="plus" :size="15" :stroke-width="1.6" />

      {{ __('New vault') }}
    </a>
  </div>
</div>
