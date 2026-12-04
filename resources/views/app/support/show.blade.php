{{-- One support request as its author reads it: where it stands, the thread, and the way to answer. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Support\SupportRequestViewModel $viewModel --}}
@php
  $supportRequest = $viewModel->supportRequest();
  $issueLinks = $viewModel->issueLinks();
  $hasActiveIssueLinks = $viewModel->hasActiveIssueLinks();
  $progress = $viewModel->progress();
@endphp

<x-support.page
  :title="$supportRequest->subject"
  current="requests"
  :open-count="$viewModel->navigation()->openRequestCount()"
  :crumbs="[['label' => __('Your requests'), 'url' => route('support.requests.index')], ['label' => $supportRequest->reference]]"
>
  <div class="mx-auto w-full max-w-3xl space-y-7">
    <section class="overflow-hidden rounded-xl border border-identity-1/22 bg-identity-1/5" aria-labelledby="request-title">
      <div class="flex flex-col gap-3 px-5 pt-7 pb-6 sm:px-7">
        <ul class="flex flex-wrap items-center gap-x-2.5 gap-y-2 text-sm text-body">
          <li><x-badge :tone="$viewModel->statusTone()" :icon="$viewModel->statusIcon()">{{ $viewModel->statusLabel() }}</x-badge></li>
          <li class="font-mono text-ink">{{ $supportRequest->reference }}</li>
          <li>{{ $viewModel->categoryLabel() }}</li>
          <li>{{ __('Opened :date', ['date' => $viewModel->openedOn()]) }}</li>
        </ul>

        <h1 id="request-title" class="text-2xl font-semibold tracking-tight text-ink text-pretty sm:text-3xl">{{ $supportRequest->subject }}</h1>
      </div>

      <x-steps
        variant="track"
        :steps="$progress['steps']"
        :details="$progress['details']"
        :current="$progress['current']"
        :label="__('Where this request is')"
        class="px-5 pb-6 sm:px-7"
      />

      <div class="border-t border-identity-1/18 bg-canvas">
        <div class="flex items-center gap-3 px-5 py-4 sm:px-7">
          <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-identity-1/12 text-identity-1" aria-hidden="true">
            <x-icon :name="$hasActiveIssueLinks ? 'link' : 'mail'" :size="16" />
          </span>

          <div class="flex min-w-0 flex-col">
            @if ($hasActiveIssueLinks)
              <p class="text-sm font-semibold text-ink">{{ __('Tracked on GitHub') }}</p>
              <p class="text-xs text-muted">{{ trans_choice('Waits on :count issue. Follow it there; we will also write here when it has shipped.|Waits on :count issues. Follow them there; we will also write here when everything has shipped.', count($issueLinks)) }}</p>
            @else
              <p class="text-sm font-semibold text-ink">{{ __('Someone from the team will read this and answer here') }}</p>
              <p class="text-xs text-muted">{{ __('We will also email you at :email, so you do not need to keep this page open.', ['email' => $viewModel->userEmail()]) }}</p>
            @endif
          </div>
        </div>

        @if ($hasActiveIssueLinks)
          <ul class="px-3 pb-3 sm:px-4" aria-label="{{ __('Tracked on GitHub') }}">
            @foreach ($issueLinks as $issueLink)
              <li>
                <a href="{{ $issueLink['url'] }}" target="_blank" rel="noopener noreferrer" class="flex items-center gap-3 rounded-md px-3 py-2.5 no-underline hover:bg-hover focus-ring">
                  <span class="size-2 shrink-0 rounded-full bg-identity-1" aria-hidden="true"></span>
                  <span class="min-w-0 flex-1 truncate font-mono text-sm text-link">{{ $issueLink['reference'] }}</span>
                  <span class="sr-only">{{ __('(opens in a new tab)') }}</span>
                  <x-icon name="arrow-right" :size="15" class="shrink-0 text-muted" />
                </a>
              </li>
            @endforeach
          </ul>
        @endif
      </div>
    </section>

    <section class="space-y-4.5" aria-labelledby="conversation-title">
      <h2 id="conversation-title" class="text-lg font-semibold text-ink">{{ __('Conversation') }}</h2>

      <ol class="flex flex-col gap-4.5">
        @foreach ($viewModel->thread() as $entry)
          @if ($entry['kind'] === 'issueLinkLine')
            @include('app.support._issue-link-line', ['line' => $entry])
          @else
            @include('app.support._message', ['message' => $entry['message']])
          @endif
        @endforeach
      </ol>
    </section>

    <section class="space-y-3" aria-labelledby="reply-title">
      <h2 id="reply-title" class="sr-only">{{ __('Reply') }}</h2>

      @if ($viewModel->isSolved())
        <x-notice id="solved-notice" tone="success" :title="__('This request is solved')">
          {{ __('If it comes back, write below. Sending a reply reopens it with the same number.') }}
        </x-notice>
      @elseif ($hasActiveIssueLinks)
        <x-notice tone="success" :title="__('Nothing needed from you.')">
          {{ __('Write below only if something changes or you have more to add.') }}
        </x-notice>
      @else
        <x-notice tone="quiet" :title="__('Forgot something?')">
          {{ __('Add it below; it joins this request rather than opening a new one.') }}
        </x-notice>
      @endif

      <x-panel>
        <x-form method="post" :action="route('support.requests.messages.create', $supportRequest)" :upload="true" class="space-y-4">
          <x-textarea id="body" name="body" :label="__('Your reply')" :rows="4" :value="old('body')" :error="$errors->get('body')" described-by="body-markdown" required />

          <x-support.markdown-hint id="body-markdown" />

          <x-support.file-input
            id="files"
            :accept="$viewModel->acceptedTypes()"
            :maximum-files="$viewModel->maximumFiles()"
            :maximum-kilobytes="$viewModel->maximumKilobytes()"
            :error="array_merge($errors->get('files'), $errors->get('files.*'))"
          />

          <x-button>{{ __('Send reply') }}</x-button>
        </x-form>

        <x-slot:footer>
          <x-form method="post" :action="route('support.requests.solution.create', $supportRequest)" class="flex justify-end">
            @if ($viewModel->solving()->allowed())
              <x-button.ghost>{{ __('Mark as solved') }}</x-button.ghost>
            @else
              <x-button.ghost type="button" aria-disabled="true" aria-describedby="solved-notice">{{ __('Mark as solved') }}</x-button.ghost>
            @endif
          </x-form>
        </x-slot:footer>
      </x-panel>
    </section>
  </div>
</x-support.page>
