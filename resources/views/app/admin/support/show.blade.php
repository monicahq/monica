{{-- One support request as the administrators work on it: the thread, the reply, its links and who asked. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Admin\SupportRequestViewModel $viewModel --}}
@php
  $current = $viewModel->summary();
@endphp

<x-admin-layout :title="$current['subject']">
  <x-breadcrumb :items="[
    ['label' => __('Support requests'), 'url' => route('admin.support.index')],
    ['label' => $viewModel->viewLabel(), 'url' => $viewModel->backUrl()],
    ['label' => $current['reference']],
  ]" />

  <header class="flex flex-wrap items-end justify-between gap-4">
    <div class="flex min-w-0 flex-col gap-2.5">
      <h1 class="text-page-title text-pretty text-ink">{{ $current['subject'] }}</h1>
      <p class="flex flex-wrap items-center gap-x-2.5 gap-y-1.5 text-sm text-muted">
        <x-badge :tone="$current['statusTone']" :icon="$current['statusIcon']">{{ $current['statusLabel'] }}</x-badge>
        <span class="font-mono text-ink">{{ $current['reference'] }}</span>
        <span>{{ $current['categoryLabel'] }}</span>
        <span>{{ __('Opened :when', ['when' => $current['opened']]) }}</span>
      </p>
    </div>

    <x-form method="put" :action="route('admin.support.status.update', ['supportRequest' => $current['uuid']])" class="flex items-end gap-2">
      <x-select id="status" name="status" size="small" :label="__('Status')">
        @foreach ($viewModel->statusOptions() as $option)
          <option value="{{ $option['value'] }}" @selected($current['status'] === $option['value'])>{{ $option['label'] }}</option>
        @endforeach
      </x-select>
      <x-button.secondary size="small">{{ __('Apply') }}</x-button.secondary>
    </x-form>
  </header>

  <div class="flex flex-wrap items-start gap-6">
    <section aria-labelledby="conversation-title" class="flex min-w-0 flex-[999_1_35rem] flex-col gap-6">
      <h2 id="conversation-title" class="sr-only">{{ __('Conversation') }}</h2>

      <div class="space-y-3">
        @foreach ($viewModel->thread() as $message)
          @include('app.admin.support._message', ['message' => $message])
        @endforeach
      </div>

      @include('app.admin.support._composer', ['current' => $current, 'statusOptions' => $viewModel->statusOptions(), 'draft' => $viewModel->draft()])
    </section>

    <aside aria-label="{{ __('About this request') }}" class="flex min-w-0 flex-[1_1_20rem] flex-col gap-6">
      @include('app.admin.support._issue-links', ['uuid' => $current['uuid'], 'issueLinks' => $viewModel->issueLinks()])

      @include('app.admin.support._context', ['context' => $viewModel->context()])

      <section aria-labelledby="history-title" class="flex flex-col gap-3">
        <h2 id="history-title" class="text-section-title text-ink">{{ __('Status history') }}</h2>
        <ol class="flex flex-col gap-3.5">
          @foreach ($viewModel->history() as $entry)
            <li class="flex gap-2.5">
              <span @class([
                'mt-1.5 size-1.75 shrink-0 rounded-full',
                'bg-warning' => $entry['tone'] === 'warning',
                'bg-success' => $entry['tone'] === 'success',
                'bg-muted-soft' => $entry['tone'] === 'neutral',
              ]) aria-hidden="true"></span>
              <span class="flex min-w-0 flex-col">
                <span class="text-sm font-medium wrap-anywhere text-ink">{{ $entry['line'] }}</span>
                <span class="text-xs text-muted">{{ $entry['by'] }} · {{ $entry['when'] }}</span>
              </span>
            </li>
          @endforeach
        </ol>
      </section>
    </aside>
  </div>
</x-admin-layout>
