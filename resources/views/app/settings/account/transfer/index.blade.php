{{-- Bringing data in from a file, the kinds of file accepted, and the imports made before. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Settings\Account\Transfer\AccountImportsViewModel $viewModel --}}
<x-settings.page :title="__('Import')" :user="$viewModel->user()" current="import">
  <x-modal.confirm-password
    :offers-password="$viewModel->credentials()->offersPassword()"
    :offers-passkey="$viewModel->credentials()->offersPasskey()"
    :description="__('An import writes a whole file into your account, so we ask for a credential first. You will not be asked again for a little while.')"
  />

  <div class="flex flex-col gap-7">
    <x-page-header
      :title="__('Import')"
      :description="__('The file is read first. Nothing reaches a vault until you have seen what the file holds and chosen where it goes.')"
      class="max-w-prose"
    />

    <x-page-section :title="__('Files Monica can import')">
      <x-detail-list>
        @foreach ($viewModel->acceptedKinds() as $kind)
          <x-detail-list.row :label="$kind['name']">
            {{ $kind['description'] }}
            <span class="text-xs text-muted">{{ $kind['extension'] }}</span>
          </x-detail-list.row>
        @endforeach
      </x-detail-list>
    </x-page-section>

    <x-panel>
      <x-form method="post" :action="$viewModel->uploadUrl()" upload class="flex flex-col gap-4">
        <x-file-input
          id="file"
          name="file"
          :label="__('The file to import')"
          accept=".json,application/json,.vcf,.vcard,text/vcard"
          :help="__('Up to :size.', ['size' => $viewModel->maximumUpload()])"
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

    <x-page-section :title="__('Earlier imports')">
      <x-list-panel :items="$viewModel->imports()">
        <x-slot:empty>
          <x-empty-state :title="__('Nothing imported yet')">
            <x-slot:icon>
              <x-icon name="file" :size="30" :stroke-width="1.4" />
            </x-slot:icon>
          </x-empty-state>
        </x-slot:empty>

        @foreach ($viewModel->imports() as $import)
          <a href="{{ $import['url'] }}" class="flex flex-wrap items-center gap-3 border-b border-hairline px-4 py-3 last:border-b-0 hover:bg-hover focus-ring-inset">
            <span class="text-sm font-medium text-ink">{{ $import['source'] }}</span>

            <x-badge :tone="$import['tone']">{{ $import['status'] }}</x-badge>

            <x-timestamp :at="$import['created_at']" class="ms-auto text-xs text-muted">{{ $import['created_at']->diffForHumans() }}</x-timestamp>
          </a>
        @endforeach
      </x-list-panel>
    </x-page-section>
  </div>
</x-settings.page>
