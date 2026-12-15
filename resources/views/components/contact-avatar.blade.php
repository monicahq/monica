{{-- How a contact is shown: their picture when there is one, their initials otherwise. --}}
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
  <x-image
    :src="$url"
    :alt="$alt ?? $name"
    :width="$size"
    :height="$size"
    {{ $attributes->class(['shrink-0 rounded-full object-cover']) }}
    style="width: {{ $size }}px; height: {{ $size }}px;"
  />
@else
  <x-avatar-initials :name="$name" :size="$size" {{ $attributes }} />
@endif
