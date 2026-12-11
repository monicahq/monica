{{-- The card that asks before the people selected on the contact list are deleted. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var \App\ViewModels\Vaults\ContactDeletionViewModel $viewModel
  @var string|null $returnTo
--}}
<div id="contact-deletion">
  @if ($viewModel->holdsAnybodyToDelete())
    <x-modal.warning
      :title="$viewModel->title()"
      :confirm="$viewModel->confirm()"
      :action="$viewModel->action()"
      x-data="{ sending: false }"
      @submit="if (sending) { $event.preventDefault() } sending = true"
    >
      <x-slot:trigger>
        <span x-init="open = true"></span>
      </x-slot:trigger>

      <x-slot:fields>
        @if ($returnTo !== null)
          <input type="hidden" name="smart_list" value="{{ $returnTo }}" />
        @endif

        @foreach ($viewModel->uuids() as $uuid)
          <input type="hidden" name="contacts[]" value="{{ $uuid }}" />
        @endforeach
      </x-slot:fields>

      <p>{{ $viewModel->names() }}</p>

      <p>{{ $viewModel->consequence() }}</p>

      @if ($viewModel->keptLine() !== null)
        <p>{{ $viewModel->keptLine() }}</p>
      @endif
    </x-modal.warning>
  @elseif ($viewModel->keptLine() !== null)
    <x-notice tone="warning">{{ $viewModel->keptLine() }}</x-notice>
  @endif
</div>
