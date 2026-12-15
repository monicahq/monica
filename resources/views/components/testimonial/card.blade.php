{{-- A testimonial as it would appear on the website: the words, and who wrote them. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var \App\Models\Testimonial $testimonial
  @var string $title
  @var string|null $subtitle
  @var string|null $photoUrl
  @var \Illuminate\View\ComponentSlot|null $footer
--}}
@props([
  'testimonial',
  'title',
  'subtitle' => null,
  'photoUrl' => null,
])

@php
  $website = $testimonial->website === null ? null : (parse_url($testimonial->website, PHP_URL_HOST) ?: $testimonial->website);
@endphp

<x-panel :title="$title" :subtitle="$subtitle" icon="journal" :flush="true" {{ $attributes }}>
  <x-slot:action>
    <x-testimonial.status :moderation="$testimonial->moderation_status" :publication="$testimonial->publication_status" />
  </x-slot:action>

  <figure class="flex flex-col gap-5 p-6">
    <blockquote class="max-w-reading text-lg leading-relaxed text-pretty whitespace-pre-line text-ink">{{ $testimonial->body }}</blockquote>

    <figcaption class="flex items-center gap-3">
      @if ($photoUrl)
        <x-image :src="$photoUrl" alt="" :width="40" :height="40" class="size-10 shrink-0 rounded-full object-cover" />
      @else
        <x-avatar-initials :name="$testimonial->display_name" :size="40" />
      @endif

      <span class="flex min-w-0 flex-col">
        <span class="text-base font-semibold text-ink">{{ $testimonial->display_name }}</span>

        @if ($website)
          <span class="text-sm break-all text-muted">{{ $website }}</span>
        @endif
      </span>
    </figcaption>
  </figure>

  @isset($footer)
    <x-slot:footer>{{ $footer }}</x-slot:footer>
  @endisset
</x-panel>
