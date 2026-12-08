{{-- The Keep in touch strip of a contact: the rhythm, the line from Last in touch, and what may be done. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Vaults\ContactViewModel $viewModel --}}
@php
  $row = $viewModel->keepInTouch();
@endphp
<div id="contact-keep-in-touch" x-merge="replace" class="flex flex-col gap-3 empty:hidden">
  @if ($row !== null)
    @php
      $status = $row->status();
      $track = $row->track();
      $past = $status === \App\Enums\KeepInTouchStatusEnum::Overdue;
      $snoozed = $status === \App\Enums\KeepInTouchStatusEnum::Snoozed;
      $reached = min($track['today'], $track['next']);
      $todayShift = match (true) {
          $track['today'] > 90 => '-translate-x-full rtl:translate-x-full',
          $track['today'] < 10 => '',
          default => '-translate-x-1/2 rtl:translate-x-1/2',
      };
    @endphp

    @if ($viewModel->rhythmJustSnoozed())
      <div x-data="{ shown: true }" x-show="shown">
        <x-notice tone="quiet" icon="check-circle">
          <span id="contact-keep-in-touch-snoozed">{{ __('Snoozed until :date. Monica will suggest :name again then.', ['date' => $row->snoozedUntil(), 'name' => $row->name()]) }}</span>

          <x-slot:action>
            <div class="flex items-center gap-2">
              <x-form method="delete" :action="$viewModel->snoozeUrl()" x-target="contact-keep-in-touch">
                <x-button.secondary size="small" x-autofocus aria-describedby="contact-keep-in-touch-snoozed">{{ __('Undo') }}</x-button.secondary>
              </x-form>

              <button type="button" x-on:click="shown = false" class="focus-ring flex size-7 items-center justify-center rounded-md text-muted hover:bg-hover hover:text-ink" aria-label="{{ __('Dismiss') }}">
                <x-icon name="close" :size="14" />
              </button>
            </div>
          </x-slot:action>
        </x-notice>
      </div>
    @endif

    <section x-data="keepInTouchStrip" aria-labelledby="contact-keep-in-touch-title" class="rounded-lg border border-hairline bg-canvas shadow-panel">
      <div class="flex flex-wrap items-center gap-3 px-4 py-3">
        <x-icon name="reload" :size="16" :stroke-width="1.5" class="hidden shrink-0 text-body [.keep-in-touch-collapsed_&]:block" />

        <h2 id="contact-keep-in-touch-title" class="min-w-0 flex-1 text-card-title text-ink">
          {{ $row->headline() }}
          <span class="font-normal text-muted">· {{ $row->frequency() }}</span>
          <span class="hidden text-sm font-normal text-muted [.keep-in-touch-collapsed_&]:inline">· {{ __('next suggested :date', ['date' => $row->nextOn()]) }}</span>
        </h2>

        @unless ($past)
          <x-badge :tone="$row->tone()">{{ $row->standing() }}</x-badge>
        @endunless

        <div class="flex items-center gap-1.5 [.keep-in-touch-collapsed_&]:hidden">
          @if ($status->needsAttention())
            @include('app.vaults.keep-in-touch._snooze-menu', [
              'row' => $row,
              'action' => $viewModel->snoozeUrl(),
              'target' => 'contact-keep-in-touch',
              'return' => null,
              'errorId' => 'contact-keep-in-touch-snooze-until-error',
              'nameId' => null,
            ])
          @endif

          @if ($snoozed)
            <x-form method="delete" :action="$viewModel->snoozeUrl()" x-target="contact-keep-in-touch">
              <x-button variant="ghost" size="small">{{ __('Cancel snooze') }}</x-button>
            </x-form>
          @endif

          <x-button variant="ghost" size="small" type="button" aria-haspopup="dialog" @click="document.getElementById('contact-rhythm-trigger')?.click()">{{ __('Edit') }}</x-button>

          <x-delete-action
            :title="__('Stop keeping in touch with :name?', ['name' => $row->name()])"
            :confirm="__('Turn off')"
            :action="route('contacts.rhythm.destroy', ['vault' => $viewModel->vault(), 'contact' => $viewModel->contact()])"
            :label="__('Turn off')"
            variant="ghost"
            size="small"
            :irreversible="false"
          >
            <p>{{ __('Monica stops suggesting a moment to reconnect with :name. Last in touch and the life events you share stay as they are.', ['name' => $row->name()]) }}</p>
          </x-delete-action>
        </div>

        <button
          type="button"
          @click="toggle()"
          :aria-expanded="collapsed ? 'false' : 'true'"
          aria-controls="contact-keep-in-touch-track"
          aria-label="{{ __('Show the line of Keep in touch') }}"
          class="flex size-8 cursor-pointer items-center justify-center rounded-md text-body transition-colors hover:bg-hover hover:text-ink focus-ring"
        >
          <x-icon name="chevron-up" :size="16" :stroke-width="1.5" class="transition-transform duration-(--duration-standard) [.keep-in-touch-collapsed_&]:rotate-180" />
        </button>
      </div>

      @if ($errors->has('until'))
        <x-error id="contact-keep-in-touch-snooze-until-error" role="alert" :messages="$errors->get('until')" class="px-4 pb-3" />
      @endif

      <div id="contact-keep-in-touch-track" class="px-4 pt-1 pb-4 [.keep-in-touch-collapsed_&]:hidden">
        <div class="relative h-9" aria-hidden="true">
          <span class="absolute inset-x-0 top-4 h-1 rounded-full bg-hairline-soft"></span>
          <span class="absolute start-0 top-4 h-1 rounded-full bg-ink-soft" style="width: {{ $reached }}%"></span>

          @if ($track['today'] > $track['next'])
            <span @class(['absolute top-4.5 border-t-2 border-dashed', 'border-warning' => $past, 'border-muted-soft' => ! $past]) style="inset-inline-start: {{ $track['next'] }}%; width: {{ $track['today'] - $track['next'] }}%"></span>
          @endif

          @if ($track['snooze'] !== null)
            <span class="absolute top-4.5 border-t-2 border-dotted border-muted-soft" style="inset-inline-start: {{ $track['today'] }}%; width: {{ $track['snooze'] - $track['today'] }}%"></span>
            <span class="absolute top-3 size-3.5 -translate-x-full rtl:translate-x-full rounded-full border-2 border-ink bg-canvas" style="inset-inline-start: {{ $track['snooze'] }}%"></span>
          @endif

          <span class="absolute start-0 top-3 size-3.5 rounded-full border-2 border-canvas bg-ink"></span>
          <span @class(['absolute top-3 size-3.5 -translate-x-1/2 rtl:translate-x-1/2 rounded-full border-2 bg-canvas', 'border-warning' => $past, 'border-muted-soft' => ! $past]) style="inset-inline-start: {{ max(1, min(99, $track['next'])) }}%"></span>
          <span class="absolute top-2.5 h-5 w-0.5 -translate-x-1/2 rtl:translate-x-1/2 bg-ink" style="inset-inline-start: {{ $track['today'] }}%"></span>
          <span class="absolute -top-2.5 text-xs font-semibold text-ink {{ $todayShift }}" style="inset-inline-start: {{ $track['today'] }}%">{{ __('Today') }}</span>
        </div>

        <p class="flex flex-wrap justify-between gap-x-4 gap-y-1 text-xs text-muted">
          <span>{{ $track['start'] }}</span>

          <span @class(['text-warning' => $past])>
            {{ $status === \App\Enums\KeepInTouchStatusEnum::Upcoming ? __('Next suggested · :date', ['date' => $row->nextOn()]) : __('Suggested · :date', ['date' => $row->nextOn()]) }}
          </span>

          @if ($past)
            <span class="text-warning">{{ $row->standing() }}</span>
          @elseif ($snoozed)
            <span class="text-ink">{{ __('Back on :date', ['date' => $row->snoozedUntil()]) }}</span>
          @endif
        </p>
      </div>
    </section>
  @endif
</div>
