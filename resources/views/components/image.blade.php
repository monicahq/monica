{{-- A picture whose size is reserved before it arrives, so nothing on the page jumps. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var string $src
  @var string $alt
  @var int $width
  @var int $height
  @var string|null $srcset
  @var string $loading
--}}
@props([
  'src',
  'alt' => '',
  'width',
  'height',
  'srcset' => null,
  'loading' => 'lazy',
])

<img
  src="{{ $src }}"
  @if ($srcset) srcset="{{ $srcset }}" @endif
  alt="{{ $alt }}"
  width="{{ $width }}"
  height="{{ $height }}"
  loading="{{ $loading }}"
  decoding="async"
  {{ $attributes }}
/>
