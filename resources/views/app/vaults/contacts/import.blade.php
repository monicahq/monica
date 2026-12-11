{{-- The upload of a vCard file whose contacts go into the vault it is sent from. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Vaults\ContactImportViewModel $viewModel --}}
@php
  $vault = $viewModel->vault();
@endphp
<x-shell :title="$viewModel->title()">
  <x-slot:breadcrumb>
    <x-breadcrumb.vault :vault="$vault" :items="$viewModel->breadcrumb()" />
  </x-slot:breadcrumb>

  <x-slot:sidebar>
    <x-vault.sidebar :user="$viewModel->user()" :vault="$vault" current="contacts" />
  </x-slot:sidebar>

  <x-modal.confirm-password
    :offers-password="$viewModel->credentials()->offersPassword()"
    :offers-passkey="$viewModel->credentials()->offersPasskey()"
    :description="__('An import writes a whole file into your account, so we ask for a credential first. You will not be asked again for a little while.')"
  />

  <div class="flex flex-col gap-7">
    <x-page-header :title="$viewModel->title()" :description="$viewModel->description()" class="max-w-prose" />

    <x-panel>
      <x-form method="post" :action="$viewModel->uploadUrl()" upload class="flex flex-col gap-4">
        <x-file-input
          id="file"
          name="file"
          :label="__('The vCard file')"
          accept=".vcf,.vcard,text/vcard"
          :help="__('A .vcf file holding one or more contacts, up to :size.', ['size' => $viewModel->maximumUpload()])"
          :error="$errors->get('file')"
          required
        />

        <div class="flex flex-wrap items-center gap-3.5">
          @if ($viewModel->importRefusal() !== null)
            <x-button type="button" aria-disabled="true" aria-describedby="import-busy-reason">{{ __('Read this file') }}</x-button>

            <p id="import-busy-reason" class="max-w-reading-narrow text-xs text-pretty text-muted">{{ $viewModel->importRefusal() }}</p>
          @else
            <x-button @click.prevent="$dispatch('confirm-password', { form: $el.form })">{{ __('Read this file') }}</x-button>
          @endif
        </div>
      </x-form>
    </x-panel>

    <p class="max-w-prose text-sm text-pretty text-muted">
      {{ __('An export of Monica is imported from the settings, where you choose its vault.') }}
      <x-link :href="$viewModel->otherFilesUrl()">{{ __('Open the Import screen') }}</x-link>
    </p>
  </div>
</x-shell>
