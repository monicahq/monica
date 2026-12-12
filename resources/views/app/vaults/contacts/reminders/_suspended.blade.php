{{-- The stopped reminders about a contact, each with its reason and, when the death stopped it, a way back. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Vaults\SuspendedRemindersBlock $suspended --}}
<x-error id="reminders-reactivation-error" :messages="$errors->get('reminder')" role="alert" />

@if ($suspended->rows() !== [])
  <section class="flex flex-col gap-2.5" aria-labelledby="reminders-suspended">
    <h2 id="reminders-suspended" class="px-0.5 text-sm font-semibold text-ink">{{ __('Suspended') }}</h2>

    <ul class="divide-y divide-hairline overflow-hidden rounded-lg border border-hairline bg-canvas shadow-panel">
      @foreach ($suspended->rows() as $row)
        <li class="flex flex-wrap items-center justify-between gap-3 px-4 py-3">
          <div class="flex min-w-0 flex-col gap-0.5">
            <a href="{{ $row['url'] }}" data-turbo="true" class="w-fit rounded-xs text-base text-ink no-underline hover:underline focus-ring">{{ $row['title'] }}</a>
            <p class="text-sm text-muted">{{ $row['detail'] }} · {{ $row['reason'] }}</p>
          </div>

          @if ($row['reactivateUrl'] !== null)
            <x-form method="put" :action="$row['reactivateUrl']">
              <x-button.secondary size="small" aria-label="{{ __('Reactivate “:name”', ['name' => $row['title']]) }}">{{ __('Reactivate') }}</x-button.secondary>
            </x-form>
          @endif
        </li>
      @endforeach
    </ul>
  </section>
@endif
