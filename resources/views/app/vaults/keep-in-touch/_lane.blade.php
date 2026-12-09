{{-- One lane of the Keep in touch board: its people, and what dropping a card on it does. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var array{lane: \App\Enums\KeepInTouchLaneEnum, title: string, line: string|null, count: int, cards: list<\App\ViewModels\Vaults\KeepInTouchCard>, nextPageUrl: string|null, hint: string, accepts: bool, empty: string} $lane
  @var \App\ViewModels\Vaults\KeepInTouchBoardViewModel $viewModel
  @var string $targets
--}}
@php
  $value = $lane['lane']->value;
  $accepts = $lane['accepts'] ? 'true' : 'false';
@endphp
<section
  aria-labelledby="keep-in-touch-lane-{{ $value }}"
  @dragover="enter($event, @js($value), {{ $accepts }})"
  @dragleave="leave($event, @js($value))"
  @drop.prevent="drop(@js($value), {{ $accepts }})"
  :class="{
    'max-md:hidden': phoneLane !== @js($value),
    'border-ink ring-1 ring-ink': isOver(@js($value)) && {{ $accepts }},
    'border-dashed border-hairline-strong': isOver(@js($value)) && ! {{ $accepts }},
  }"
  @class([
    'flex min-w-0 flex-col rounded-lg border border-hairline bg-card md:w-63 md:flex-none',
    'max-md:hidden' => $lane['lane'] !== \App\Enums\KeepInTouchLaneEnum::Undecided,
  ])
>
  <header class="flex flex-col gap-0.75 border-b border-hairline px-3 pt-3 pb-2.5">
    <div class="flex items-center gap-2">
      <h2 id="keep-in-touch-lane-{{ $value }}" class="text-sm font-semibold text-ink">{{ $lane['title'] }}</h2>
      <span class="ms-auto font-mono text-xs text-muted">{{ $lane['count'] }}</span>
    </div>

    @if ($lane['line'])
      <p class="text-xs text-muted">{{ $lane['line'] }}</p>
    @endif
  </header>

  <div class="flex flex-col gap-1.5 p-2">
    <p
      x-cloak
      x-show="isOver(@js($value))"
      @class([
        'rounded-md border border-dashed bg-canvas p-2.5 text-xs',
        'border-ink text-ink' => $lane['accepts'],
        'border-hairline-strong text-body' => ! $lane['accepts'],
      ])
    >{{ $lane['hint'] }}</p>

    @if ($lane['count'] === 0)
      <p
        x-show="! isOver(@js($value))"
        class="flex min-h-24 items-center justify-center rounded-md border border-dashed border-hairline px-3 py-4 text-center text-xs text-muted"
      >{{ $lane['empty'] }}</p>
    @endif

    @include('app.vaults.keep-in-touch._cards', ['lane' => $lane, 'viewModel' => $viewModel, 'targets' => $targets])
  </div>
</section>
