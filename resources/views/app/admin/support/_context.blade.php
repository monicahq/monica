{{-- Who is behind the open request, and a few facts about their account. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Admin\SupportRequestContext $context --}}
<x-panel :flush="true" aria-labelledby="context-name">
  <div class="flex items-center gap-3 border-b border-hairline px-4 py-3">
    <x-avatar-initials :name="$context->name()" :size="32" />
    <div class="flex min-w-0 flex-col">
      <h2 id="context-name" class="text-sm font-semibold text-ink">{{ $context->name() }}</h2>
      <span class="text-xs wrap-anywhere text-muted">{{ $context->email() }}</span>
    </div>
  </div>

  <dl class="grid grid-cols-[auto_minmax(0,1fr)] px-4 py-1.5">
    @foreach ($context->facts() as $fact)
      <dt class="border-b border-hairline-soft py-2.25 pe-3 text-sm text-muted [&:nth-last-child(2)]:border-b-0">{{ $fact['label'] }}</dt>
      <dd class="border-b border-hairline-soft py-2.25 text-end text-sm wrap-anywhere text-ink last:border-b-0">{{ $fact['value'] }}</dd>
    @endforeach
  </dl>

  <div class="border-t border-hairline bg-card px-4 py-2.5">
    <x-link :href="$context->accountUrl()" class="text-sm">{{ __('Open this account') }}</x-link>
  </div>
</x-panel>
