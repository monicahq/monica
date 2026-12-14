{{-- The steps from submission to the website, each told as done, current or still to come. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var list<array{label: string, detail: string, state: string}> $steps --}}
@props([
  'steps',
])

<ol {{ $attributes->class(['grid gap-6 sm:grid-cols-4 sm:gap-0']) }}>
  @foreach ($steps as $step)
    <li @if ($step['state'] === 'current') aria-current="step" @endif class="relative flex gap-3 sm:flex-col sm:items-center sm:text-center">
      @unless ($loop->last)
        <span @class(['absolute start-4 top-8 h-[calc(100%-1rem)] w-px sm:start-1/2 sm:top-4 sm:h-px sm:w-full', 'bg-ink' => $step['state'] === 'done', 'bg-hairline-strong' => $step['state'] !== 'done']) aria-hidden="true"></span>
      @endunless

      <span @class(['relative flex size-8 shrink-0 items-center justify-center rounded-full border-2', 'border-ink bg-ink text-on-primary' => $step['state'] === 'done', 'border-ink bg-canvas text-ink' => $step['state'] === 'current', 'border-hairline-strong bg-canvas' => $step['state'] === 'todo']) aria-hidden="true">
        @if ($step['state'] === 'done')
          <x-icon name="check" :size="16" :stroke-width="2" />
        @elseif ($step['state'] === 'current')
          <span class="size-2.5 rounded-full bg-ink"></span>
        @endif
      </span>

      <span class="flex flex-col gap-0.5 sm:items-center">
        <span @class(['text-base', 'font-semibold text-ink' => $step['state'] !== 'todo', 'text-muted' => $step['state'] === 'todo'])>
          {{ $step['label'] }}
          <span class="sr-only">, {{ match ($step['state']) { 'done' => __('done'), 'current' => __('current step'), default => __('not yet') } }}</span>
        </span>
        <span class="text-sm text-muted">{{ $step['detail'] }}</span>
      </span>
    </li>
  @endforeach
</ol>
