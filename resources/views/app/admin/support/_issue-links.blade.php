{{-- The GitHub issues a support request waits on, and the field that links another one. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var string $uuid
  @var list<array{reference: string, url: string, destroyUrl: string}> $issueLinks
--}}
<x-panel :flush="true" :title="__('Linked GitHub issues')" title-id="issue-links-title" aria-labelledby="issue-links-title">
  @if ($issueLinks === [])
    <p class="border-b border-hairline-soft px-4 py-3.5 text-sm text-muted">{{ __('Not linked to anything yet. Link the issue this request waits on, so you know when to write back.') }}</p>
  @else
    <ul>
      @foreach ($issueLinks as $issueLink)
        <li class="flex items-center gap-2.5 border-b border-hairline-soft px-4 py-2">
          <x-icon name="link" :size="16" :stroke-width="1.5" class="shrink-0 text-body" />
          <x-link :href="$issueLink['url']" :turbo="false" target="_blank" rel="noopener noreferrer" class="min-w-0 flex-1 font-mono text-sm wrap-anywhere focus-ring">{{ $issueLink['reference'] }}<span class="sr-only"> {{ __('(opens in a new tab)') }}</span></x-link>
          <x-delete-action
            :title="__('Unlink :issue?', ['issue' => $issueLink['reference']])"
            :confirm="__('Unlink')"
            :action="$issueLink['destroyUrl']"
            :label="__('Unlink')"
            :trigger-label="__('Unlink :issue', ['issue' => $issueLink['reference']])"
            variant="ghost"
            size="small"
            :irreversible="false"
          >
            <p>{{ __('This request no longer shows :issue. The history keeps that it was linked, and you can link it again.', ['issue' => $issueLink['reference']]) }}</p>
          </x-delete-action>
        </li>
      @endforeach
    </ul>
  @endif

  <x-form method="post" :action="route('admin.support.issueLinks.create', ['supportRequest' => $uuid])" class="flex flex-col items-start gap-2.5 bg-card px-4 py-3">
    <div class="w-full">
      <x-input
        id="issue-reference"
        name="reference"
        size="small"
        :label="__('Link an issue')"
        :value="old('reference')"
        :placeholder="__('monicahq/monica#1290 or a link')"
        :help="__('Write the issue as owner/repository#number, or paste its address on GitHub.')"
        :error="$errors->get('reference')"
        required
      />
    </div>
    <x-button.secondary size="small">{{ __('Link') }}</x-button.secondary>
  </x-form>
</x-panel>
