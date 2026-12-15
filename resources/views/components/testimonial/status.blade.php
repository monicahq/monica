{{-- The two statuses of a testimonial, told in words and by a glyph as well as by their tone. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var \App\Enums\TestimonialModerationStatusEnum $moderation
  @var \App\Enums\TestimonialPublicationStatusEnum $publication
--}}
@props([
  'moderation',
  'publication',
])

<span {{ $attributes->class(['inline-flex flex-wrap items-center gap-1.5']) }}>
  <x-badge :tone="$moderation->tone()" :icon="$moderation->icon()">{{ __($moderation->label()) }}</x-badge>
  <x-badge :tone="$publication->tone()" :icon="$publication === \App\Enums\TestimonialPublicationStatusEnum::Unpublished ? null : $publication->icon()">{{ __($publication->label()) }}</x-badge>
</span>
