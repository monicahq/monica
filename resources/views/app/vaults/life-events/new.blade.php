{{-- Writing down a life event from the vault dashboard, on a page of its own. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Vaults\VaultLifeEventFormViewModel $viewModel --}}
@php
  $vault = $viewModel->vault();
  $form = $viewModel->lifeEventForm();
@endphp
<x-shell :title="$viewModel->title()">
  <x-slot:breadcrumb>
    <x-breadcrumb.vault :vault="$vault" :items="[['label' => __('Dashboard'), 'url' => $viewModel->dashboardUrl()], ['label' => $viewModel->title()]]" />
  </x-slot:breadcrumb>

  <x-slot:sidebar>
    <x-vault.sidebar :user="$viewModel->user()" :vault="$vault" current="dashboard" />
  </x-slot:sidebar>

  <x-page-header :title="$viewModel->title()" />

  <div x-data="lifeEventPanel(@js($form->projection()))" data-life-event-panel>
    @include('app.vaults.contacts._life-event-panel', ['form' => $form, 'exitUrl' => $viewModel->dashboardUrl()])
  </div>
</x-shell>
