{{-- How a contact is shown: their picture over their initials, which stay when the picture fails. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var string $name
  @var string|null $url
  @var int $size
  @var string|null $alt  empty where the name is already written beside the picture
--}}
@props([
  'name',
  'url' => null,
  'size' => 34,
  'alt' => null,
])

@if ($url)
  <span
    {{ $attributes->class(['relative inline-flex shrink-0 rounded-full']) }}
    style="width: {{ $size }}px; height: {{ $size }}px;"
  >
    <x-avatar-initials :name="$name" :size="$size" />
    <x-image
      :src="$url"
      :alt="$alt ?? $name"
      :width="$size"
      :height="$size"
      class="absolute inset-0 rounded-full object-cover"
      style="width: {{ $size }}px; height: {{ $size }}px;"
      x-data
      x-init="if ($el.complete && $el.naturalWidth === 0) $el.remove()"
      x-on:error="$el.remove()"
    />
  </span>
@else
  <x-avatar-initials :name="$name" :size="$size" {{ $attributes }} />
@endif
