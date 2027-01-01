{{-- The getting started guide reduced to its title, its count and the button that unfolds it. --}}
{{--
  SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\GettingStarted\GettingStartedGuideViewModel $viewModel --}}
@props([
  'viewModel',
])

<x-form
  method="put"
  :action="route('gettingStarted.update')"
  x-target="getting-started"
  x-on:submit="next = '[data-getting-started-minimize]'"
  {{ $attributes->class(['flex items-center gap-3 rounded-lg border border-hairline bg-canvas py-2 ps-4 pe-2 shadow-pop']) }}
>
  <input type="hidden" name="is_minimized" value="0" />

  <div aria-hidden="true" class="me-auto min-w-0">
    <p class="truncate text-sm font-semibold text-ink">{{ __('Getting started') }}</p>
    <p class="text-xs tabular-nums text-muted">{{ $viewModel->progressLabel() }}</p>
  </div>

  <x-icon-button type="submit" icon="chevron-up" align="right" :label="__('Expand the guide')" data-getting-started-expand />
</x-form>
