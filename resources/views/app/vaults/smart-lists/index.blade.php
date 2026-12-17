{{-- Where the smart lists of a vault start: what one is, and the way to write the first. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Vaults\SmartListsViewModel $viewModel --}}
@php
  $vault = $viewModel->vault();
@endphp
<x-shell :title="__('Smart lists')">
  <x-slot:breadcrumb>
    <x-breadcrumb.vault :vault="$vault" :items="[['label' => __('Smart lists')]]" />
  </x-slot:breadcrumb>

  <x-slot:sidebar>
    <x-vault.sidebar :user="$viewModel->user()" :vault="$vault" current="smart-lists" />
  </x-slot:sidebar>

  <x-page-header :title="__('Smart lists')" />

  <x-panel>
    <x-empty-state :title="__('No smart list yet')">
      <x-slot:icon>
        <x-icon name="star" :size="30" :stroke-width="1.4" />
      </x-slot:icon>

      {{ __('A smart list gathers people for you. Describe who belongs, such as friends you have not called in three months, and the list keeps itself up to date as your contacts change.') }}

      <x-slot:action>
        <x-button :href="$viewModel->newUrl()" type="button" data-turbo="false">
          <x-slot:icon>
            <x-icon name="plus" :size="18" :stroke-width="1.6" />
          </x-slot:icon>

          {{ __('Start from scratch') }}
        </x-button>
      </x-slot:action>
    </x-empty-state>
  </x-panel>

  <x-page-section :title="__('Or start from a suggestion')">
    <ul role="list" class="grid gap-3 sm:grid-cols-2">
      @foreach ($viewModel->suggestions() as $suggestion)
        <li>
          <a href="{{ $suggestion['url'] }}" data-turbo="false" class="flex h-full flex-col gap-1 rounded-md border border-hairline bg-canvas px-4 py-3 no-underline hover:bg-hover focus-ring">
            <span class="text-base font-medium text-ink">{{ $suggestion['name'] }}</span>
            <span class="text-sm text-muted">{{ $suggestion['description'] }}</span>
          </a>
        </li>
      @endforeach
    </ul>
  </x-page-section>
</x-shell>
