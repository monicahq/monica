{{-- What the preview shows for a channel that carries nothing. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var string $icon --}}
<div class="flex flex-1 flex-col items-center justify-center gap-2 p-4 text-center">
  <x-icon :name="$icon" :size="22" :stroke-width="1.4" class="text-muted-soft" />

  <span class="text-2xs text-muted">{{ __('Nothing arrives here') }}</span>
</div>
