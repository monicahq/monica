{{-- The administrators' support queue: the requests in one view, filtered, oldest first. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Admin\SupportQueueViewModel $viewModel --}}
@php
  $queue = $viewModel->queue();
@endphp

<x-admin-layout :title="__('Support requests')">
  <header class="flex flex-col gap-1.5">
    <h1 class="text-page-title text-ink">{{ __('Support requests') }}</h1>
    <p class="max-w-prose text-base text-pretty text-body">{{ __('Requests people opened from the support area. Open one to read it, reply, and link it to the GitHub issues it depends on.') }}</p>
  </header>

  <x-tabs :aria-label="__('Views')">
    @foreach ($viewModel->views() as $view)
      <x-tabs.item :href="$view['url']" :selected="$view['selected']" :count="$view['count']">{{ $view['label'] }}</x-tabs.item>
    @endforeach
  </x-tabs>

  <form method="get" action="{{ route('admin.support.index') }}" class="flex flex-wrap items-end gap-2" role="search" aria-label="{{ __('Filter requests') }}">
    <input type="hidden" name="view" value="{{ $queue->view }}" />

    <div class="min-w-55 flex-[1_1_260px]">
      <x-input type="search" id="q" name="q" size="small" :label="__('Search')" :value="$queue->search" :placeholder="__('Subject, message, name, email or number')" />
    </div>

    <x-select id="category" name="category" size="small" :label="__('Category')">
      @foreach ($viewModel->categoryOptions() as $option)
        <option value="{{ $option['value'] }}" @selected($queue->category === $option['value'])>{{ $option['label'] }}</option>
      @endforeach
    </x-select>

    <x-select id="linked" name="linked" size="small" :label="__('GitHub')">
      @foreach ($viewModel->linkedOptions() as $option)
        <option value="{{ $option['value'] }}" @selected($queue->linked === $option['value'])>{{ $option['label'] }}</option>
      @endforeach
    </x-select>

    <x-select id="age" name="age" size="small" :label="__('Age')">
      @foreach ($viewModel->ageOptions() as $option)
        <option value="{{ $option['value'] }}" @selected($queue->age === $option['value'])>{{ $option['label'] }}</option>
      @endforeach
    </x-select>

    <x-button.secondary size="small">{{ __('Filter') }}</x-button.secondary>

    @if ($queue->hasFilters())
      <x-button.ghost :href="$viewModel->clearFiltersUrl()" size="small">{{ __('Clear filters') }}</x-button.ghost>
    @endif
  </form>

  <section aria-label="{{ __('Requests') }}" class="flex min-w-0 flex-col gap-2.5">
    <div class="flex justify-between gap-2 text-sm text-muted">
      <p>{{ $viewModel->countLine() }}</p>
      <p>{{ __('Oldest first') }}</p>
    </div>

    <x-list-panel
      :items="$viewModel->rows()"
      id="support-requests"
      :paginator="$viewModel->requests()"
      :size="$viewModel->size()"
      :default="$viewModel->defaultSize()"
    >
      <x-slot:empty>
        <x-empty-state :title="$viewModel->emptyTitle()">
          <x-slot:icon>
            <x-icon name="mail" :size="30" :stroke-width="1.4" />
          </x-slot:icon>

          {{ $viewModel->emptyBody() }}
        </x-empty-state>
      </x-slot:empty>

      <div class="hidden grid-cols-[minmax(0,1fr)_13rem_7rem] gap-4 border-b border-hairline bg-card px-4 py-2.5 sm:grid" aria-hidden="true">
        <x-caption tone="muted">{{ __('Request') }}</x-caption>
        <x-caption tone="muted">{{ __('From') }}</x-caption>
        <x-caption tone="muted" class="text-end">{{ __('Opened') }}</x-caption>
      </div>

      @foreach ($viewModel->rows() as $row)
        @include('app.admin.support._row', ['row' => $row])
      @endforeach
    </x-list-panel>
  </section>
</x-admin-layout>
