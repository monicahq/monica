{{-- One kind of link, on the list that groups and orders them. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var array $type --}}
@php
  $movedDirection = session('moved') === $type['id'] ? session('direction') : null;
@endphp
<x-sortable-row
  :row-id="$type['id']"
  :action="route('settings.relationshipTypePosition.update', $type['id'])"
  target="relationship-types"
  :class="$type['isActive'] ? '' : 'bg-sunken'"
>
  <div class="flex min-w-0 flex-1 flex-wrap items-baseline gap-x-2.5 gap-y-1">
    <span class="shrink-0 text-base font-semibold text-ink">{{ $type['name'] }}</span>

    <span class="flex min-w-0 items-baseline gap-1.5 text-xs text-muted">
      <span class="truncate">{{ $type['roleA'] }}</span>
      <span aria-hidden="true" class="inline-block rtl:-scale-x-100">{{ $type['isSymmetric'] ? '↔' : '→' }}</span>
      <span class="truncate">{{ $type['roleB'] }}</span>
      <span class="sr-only">{{ $type['directionLabel'] }}</span>
    </span>

    @if ($type['note'])
      <span class="truncate text-xs text-muted">{{ $type['note'] }}</span>
    @endif

    @if ($type['isSystem'])
      <x-badge tone="info" class="shrink-0">{{ __('Supplied') }}</x-badge>
    @endif

    @unless ($type['isActive'])
      <x-badge tone="warning" class="shrink-0">{{ __('Not offered') }}</x-badge>
    @endunless
  </div>

  <div class="ms-auto flex shrink-0 items-center gap-1.5">
    @unless ($type['isFirst'])
      <x-form method="put" :action="route('settings.relationshipTypePosition.update', $type['id'])" x-target="relationship-types">
        <input type="hidden" name="position" value="{{ $type['position'] - 1 }}" />
        <input type="hidden" name="direction" value="up" />

        <x-icon-button
          type="submit"
          icon="chevron-up"
          align="right"
          :label="__('Move :name above :other', ['name' => $type['name'], 'other' => $type['previous']])"
          :x-autofocus="$movedDirection === 'up' || ($movedDirection === 'down' && $type['isLast'])"
        />
      </x-form>
    @endunless

    @unless ($type['isLast'])
      <x-form method="put" :action="route('settings.relationshipTypePosition.update', $type['id'])" x-target="relationship-types">
        <input type="hidden" name="position" value="{{ $type['position'] + 1 }}" />
        <input type="hidden" name="direction" value="down" />

        <x-icon-button
          type="submit"
          icon="chevron-down"
          align="right"
          :label="__('Move :name below :other', ['name' => $type['name'], 'other' => $type['next']])"
          :x-autofocus="$movedDirection === 'down' || ($movedDirection === 'up' && $type['isFirst'])"
        />
      </x-form>
    @endunless

    <x-button.secondary
      size="small"
      :href="route('settings.relationshipTypes.edit', $type['id'])"
      data-turbo="true"
    >{{ __('Edit') }}</x-button.secondary>
  </div>
</x-sortable-row>
