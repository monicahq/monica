{{-- The steps of a flow, with the one somebody is on marked as current. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var list<string> $steps
  @var int $current  one past the last step when every step is done
  @var list<string> $details  a short line under each step, track variant only
  @var string|null $label
  @var string $variant  compact for numbered steps on one line, track for a progress line
--}}
@props([
  'steps',
  'current',
  'details' => [],
  'label' => null,
  'variant' => 'compact',
])

@php
  $isTrack = $variant === 'track';
@endphp

<div {{ $attributes->class(['text-sm']) }}>
  <ol
    @class([
      'flex flex-col gap-3 sm:flex-row sm:gap-0' => $isTrack,
      'flex flex-wrap items-center gap-x-4 gap-y-2' => ! $isTrack,
    ])
    aria-label="{{ $label ?? __('Steps') }}"
  >
    @foreach ($steps as $index => $step)
      @php
        $number = $index + 1;
        $isCurrent = $number === $current;
        $isDone = $number < $current;
        $hasNext = $number < count($steps);
        $nextIsDone = $number + 1 < $current;
        $nextIsCurrent = $number + 1 === $current;
        $detail = $details[$index] ?? '';
      @endphp

      @if ($isTrack)
        <li @if ($isCurrent) aria-current="step" @endif class="flex min-w-0 items-start gap-3 sm:flex-1 sm:flex-col sm:gap-2.5">
          <div class="flex shrink-0 items-center gap-1.5 sm:w-full" aria-hidden="true">
            <span
              @class([
                'flex size-6.5 shrink-0 items-center justify-center rounded-full',
                'bg-success text-canvas' => $isDone,
                'bg-identity-1 ring-5 ring-identity-1/18' => $isCurrent,
                'border-2 border-muted bg-canvas' => ! $isDone && ! $isCurrent,
              ])
            >
              @if ($isDone)
                <x-icon name="check" :size="14" :stroke-width="2" />
              @elseif ($isCurrent)
                <span class="size-2 rounded-full bg-canvas"></span>
              @endif
            </span>

            @if ($hasNext)
              <span
                @class([
                  'hidden h-0.5 flex-1 rounded-sm sm:block',
                  'bg-success' => $nextIsDone,
                  'bg-identity-1' => $nextIsCurrent,
                  'bg-hairline-strong' => ! $nextIsDone && ! $nextIsCurrent,
                ])
              ></span>
            @endif
          </div>

          <div class="flex min-w-0 flex-col gap-0.5 sm:pe-3">
            <span @class(['font-semibold text-ink' => $isCurrent, 'font-medium text-ink' => $isDone, 'font-medium text-muted' => ! $isDone && ! $isCurrent])>
              {{ $step }}
              @if ($isDone)
                <span class="sr-only">{{ __('(done)') }}</span>
              @endif
            </span>

            @if ($detail !== '')
              <span class="text-xs text-body">{{ $detail }}</span>
            @endif
          </div>
        </li>
      @else
        <li @if ($isCurrent) aria-current="step" @endif class="flex items-center gap-2 {{ $isCurrent ? 'font-semibold text-ink' : 'text-muted' }}">
          <span
            aria-hidden="true"
            class="flex size-5.5 items-center justify-center rounded-full border text-xs tabular-nums {{ $isCurrent ? 'border-ink bg-ink text-canvas' : ($isDone ? 'border-hairline-strong bg-hover text-ink' : 'border-hairline-strong') }}"
          >
            @if ($isDone)
              <x-icon name="check" :size="12" :stroke-width="2" />
            @else
              {{ $number }}
            @endif
          </span>

          <span>
            {{ $step }}
            @if ($isDone)
              <span class="sr-only">{{ __('(done)') }}</span>
            @endif
          </span>
        </li>
      @endif
    @endforeach
  </ol>
</div>
