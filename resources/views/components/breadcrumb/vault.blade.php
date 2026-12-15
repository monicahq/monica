{{-- The line that says where you are inside a vault, which always starts at the vault itself. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var \App\Models\Vault $vault
  @var array<int, array{label: string, url?: string|null}> $items
--}}
@props([
  'vault',
  'items' => [],
])

@php
  $tile = 'flex shrink-0 items-center justify-center rounded-xs font-semibold text-white';
  $initial = mb_strtoupper((string) grapheme_substr($vault->name, 0, 1));
@endphp

<nav {{ $attributes->class(['flex min-w-0 items-center gap-x-0.5 text-sm text-muted']) }} aria-label="{{ __('Breadcrumb') }}">
  @if ($items === [])
    <span class="flex min-w-0 items-center gap-2 border border-transparent px-1.5 py-1 text-ink" aria-current="page">
      <span style="background: {{ $vault->colour }}" class="{{ $tile }} size-5.5 text-2xs" aria-hidden="true">{{ $initial }}</span>

      <span class="truncate font-semibold">{{ $vault->name }}</span>
    </span>
  @else
    <a
      href="{{ route('vaults.show', $vault) }}"
      data-turbo="true"
      class="flex min-w-0 items-center gap-2 rounded-md border border-transparent px-1.5 py-1 text-ink no-underline transition-colors duration-(--duration-fast) ease-out focus-ring"
    >
      <span style="background: {{ $vault->colour }}" class="{{ $tile }} size-5.5 text-2xs" aria-hidden="true">{{ $initial }}</span>

      <span class="truncate font-semibold">{{ $vault->name }}</span>
    </a>
  @endif

  @foreach ($items as $item)
    <x-icon name="chevron-right" :size="14" :stroke-width="1.6" class="shrink-0 text-placeholder" />

    @if (! $loop->last && ($item['url'] ?? null) !== null)
      <a
        href="{{ $item['url'] }}"
        data-turbo="true"
        class="max-w-40 truncate rounded-md px-1.5 py-1 transition-colors duration-(--duration-fast) ease-out hover:text-ink focus-ring sm:max-w-60"
      >{{ $item['label'] }}</a>
    @else
      <span
        @class(['max-w-40 truncate px-1.5 py-1 sm:max-w-60', 'font-semibold text-ink' => $loop->last])
        @if ($loop->last) aria-current="page" @endif
      >{{ $item['label'] }}</span>
    @endif
  @endforeach
</nav>
