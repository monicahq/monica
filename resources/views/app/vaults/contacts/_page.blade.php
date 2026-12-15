{{-- One page of the record: the sections the template puts on it, each read until asked to edit. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Vaults\ContactViewModel $viewModel --}}
@php
  $sections = $viewModel->sections();
@endphp
@if ($sections === [])
  <x-panel>
    <x-empty-state :title="__('Nothing on this page yet')">
      <x-slot:icon>
        <x-icon name="file" :size="30" :stroke-width="1.4" />
      </x-slot:icon>

      {{ $viewModel->emptyPageLine() }}

      <x-slot:action>
        <x-button.secondary :href="$viewModel->templateUrl()" data-turbo="true" size="small">
          {{ __('Open the template') }}
        </x-button.secondary>
      </x-slot:action>
    </x-empty-state>
  </x-panel>
@else
  <div class="grid items-start gap-5 lg:grid-cols-2">
    @foreach ($sections as $section)
      @include('app.vaults.contacts._section', ['section' => $section])
    @endforeach
  </div>
@endif
