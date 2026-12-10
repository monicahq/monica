{{-- The line above the Keep in touch board saying what the last move did, with the way to undo it. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var \App\ViewModels\Vaults\KeepInTouchBoardViewModel $viewModel
  @var string $targets
--}}
@php
  $status = $viewModel->status();
@endphp
<div id="keep-in-touch-status" x-merge="update" role="status" aria-live="polite" class="flex min-h-8 flex-wrap items-center gap-2.5">
  @if ($errors->has('lane'))
    <x-icon name="warning" :size="16" class="shrink-0 text-error" />
    <span class="text-sm text-error">{{ $errors->first('lane') }}</span>
  @elseif ($status)
    <x-icon name="check-circle" :size="16" class="shrink-0 text-success" />
    <span data-moved="{{ $status['contactId'] }}" data-lane="{{ $status['lane'] }}" tabindex="-1" class="text-sm text-ink focus-ring">{{ $status['sentence'] }}</span>

    @if ($status['undoable'])
      <x-form method="put" :action="$viewModel->undoUrl()" x-target.nofocus="{{ $targets }}">
        <input type="hidden" name="query" value="{{ $viewModel->query() }}" />
        <x-button variant="ghost" size="small" @click="$el.form.elements.query.value = document.getElementById('keep-in-touch-filter')?.value ?? ''">{{ __('Undo') }}</x-button>
      </x-form>
    @endif
  @else
    <span class="text-sm text-muted">{{ __('Drag a card to another column, or use its Move button.') }}</span>
  @endif
</div>
