{{-- The screenshots of one change, and the view that shows one of them full screen. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var list<array{url: string, description: string, width: int, height: int}> $screenshots
  @var string $id
  @var string $title
  @var bool $grid
--}}
@props([
  'screenshots',
  'id',
  'title',
  'grid' => false,
])

@php
  $count = count($screenshots);
  $alone = $count === 1 && ! $grid;
  $prefix = "screenshots-{$id}";
  $positions = $count === 1
    ? [__('Screenshot')]
    : array_map(fn (int $position): string => __(':position of :total', ['position' => $position, 'total' => $count]), range(1, $count));
  $images = array_map(fn (array $screenshot): array => [
    'url' => $screenshot['url'],
    'srcset' => $screenshot['url'].' 2x',
    'description' => $screenshot['description'],
    'width' => intdiv($screenshot['width'], 2),
    'height' => intdiv($screenshot['height'], 2),
  ], $screenshots);
@endphp

<x-image-dialog
  :images="$images"
  :id="$prefix"
  :title="$title"
  :positions="$positions"
  :previous-label="__('Previous screenshot')"
  :next-label="__('Next screenshot')"
  {{ $attributes }}
>
  @if ($alone)
    <figure class="flex flex-col gap-2">
      <button
        type="button"
        @click="show(0)"
        aria-labelledby="{{ $prefix }}-label {{ $prefix }}-caption-0"
        class="focus-ring relative block w-fit max-w-full cursor-zoom-in overflow-hidden rounded-lg border border-hairline bg-card shadow-panel"
      >
        <x-image :src="$screenshots[0]['url']" :srcset="$screenshots[0]['url'].' 2x'" :alt="$screenshots[0]['description']" :width="intdiv($screenshots[0]['width'], 2)" :height="intdiv($screenshots[0]['height'], 2)" class="block h-auto max-w-full" />
        <span id="{{ $prefix }}-label" class="absolute end-2.5 bottom-2.5 inline-flex h-7 items-center rounded-md border border-hairline bg-canvas px-2.5 text-label text-ink">{{ __('View full screen') }}</span>
      </button>

      <figcaption id="{{ $prefix }}-caption-0" aria-hidden="true" class="text-xs text-pretty text-muted">{{ $screenshots[0]['description'] }}</figcaption>
    </figure>
  @else
    <span id="{{ $prefix }}-label" hidden>{{ __('View full screen') }}</span>

    <div class="grid grid-cols-[repeat(auto-fill,minmax(180px,1fr))] items-start gap-3">
      @foreach ($screenshots as $index => $screenshot)
        <figure class="flex min-w-0 flex-col gap-1.5">
          <button
            type="button"
            @click="show({{ $index }})"
            aria-labelledby="{{ $prefix }}-label {{ $prefix }}-caption-{{ $index }}"
            class="focus-ring block w-fit max-w-full cursor-zoom-in overflow-hidden rounded-lg border border-hairline bg-card shadow-panel"
          >
            <x-image :src="$screenshot['url']" :srcset="$screenshot['url'].' 2x'" :alt="$screenshot['description']" :width="intdiv($screenshot['width'], 2)" :height="intdiv($screenshot['height'], 2)" class="block h-auto max-w-full" />
          </button>

          <figcaption id="{{ $prefix }}-caption-{{ $index }}" aria-hidden="true" class="text-xs text-pretty text-muted">{{ $screenshot['description'] }}</figcaption>
        </figure>
      @endforeach
    </div>
  @endif
</x-image-dialog>
