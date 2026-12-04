{{-- The hidden form a reordered row submits once it is dropped. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var string $action
  @var string $target
  @var int|string $rowId
--}}
@props([
  'action',
  'target',
  'rowId',
])

<x-form method="put" :action="$action" :x-target="$target" :data-position-form="$rowId" class="hidden">
  <input type="hidden" name="position" value="" />
</x-form>
