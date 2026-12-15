{{-- Taking the data of an account's vaults out as a file, and the exports made before. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Settings\Account\Transfer\AccountExportsViewModel $viewModel --}}
<x-settings.page :title="__('Export')" :user="$viewModel->user()" current="export">
  <x-modal.confirm-password
    :offers-password="$viewModel->credentials()->offersPassword()"
    :offers-passkey="$viewModel->credentials()->offersPasskey()"
    :description="__('An export holds everything in your vaults, so we ask for a credential first. You will not be asked again for a little while.')"
  />

  <div class="flex flex-col gap-7">
    <x-page-header
      :title="__('Export')"
      :description="__('One file holding the contacts, entities, relationships, life events, reminders and files of the vaults you choose, with the templates they use. It can be downloaded for seven days.')"
      class="max-w-prose"
    />

    <x-panel>
      <x-form method="post" :action="$viewModel->exportUrl()" class="flex flex-col gap-4">
        <x-select id="export-vault" name="vault" :label="__('What to export')" :error="$errors->get('vault')">
          <option value="">{{ __('Every vault') }}</option>
          @foreach ($viewModel->vaults() as $vault)
            <option value="{{ $vault['id'] }}" @selected((string) old('vault') === (string) $vault['id'])>{{ $vault['name'] }}</option>
          @endforeach
        </x-select>

        <x-notice tone="warning" :title="__('The file is not encrypted')">
          {{ __('It holds everything in the vaults you choose, sensitive fields included. Anybody who gets hold of it can read all of it, so keep it somewhere only you can reach.') }}
        </x-notice>

        <div id="export-actions" class="flex flex-wrap items-center gap-3.5">
          @if ($viewModel->exportRefusal() !== null)
            <x-button type="button" aria-disabled="true" aria-describedby="export-busy-reason">{{ __('Prepare the export') }}</x-button>

            <p id="export-busy-reason" class="max-w-reading-narrow text-xs text-pretty text-muted">{{ $viewModel->exportRefusal() }}</p>
          @else
            <x-button @click.prevent="$dispatch('confirm-password', { form: $el.form })">{{ __('Prepare the export') }}</x-button>
          @endif
        </div>
      </x-form>
    </x-panel>

    <x-page-section :title="__('Earlier exports')">
      <div id="exports">
        @if ($viewModel->isPreparingAnExport())
          <div x-data="{ timer: null, init() { this.timer = setInterval(() => this.$ajax('{{ $viewModel->refreshUrl() }}', { target: 'exports export-actions' }), 4000) }, destroy() { clearInterval(this.timer) } }"></div>
        @endif

        <x-list-panel :items="$viewModel->exports()">
          <x-slot:empty>
            <x-empty-state :title="__('Nothing exported yet')">
              <x-slot:icon>
                <x-icon name="file" :size="30" :stroke-width="1.4" />
              </x-slot:icon>
            </x-empty-state>
          </x-slot:empty>

          @foreach ($viewModel->exports() as $export)
            <div class="flex flex-wrap items-center gap-3 border-b border-hairline px-4 py-3 last:border-b-0">
              <span class="text-sm font-medium text-ink">{{ $export['vaults'] }}</span>

              <x-badge :tone="$export['tone']" :id="'export-'.$loop->index.'-status'">{{ $export['status'] }}</x-badge>

              @if ($export['size'] !== null)
                <span class="text-xs text-muted">{{ $export['size'] }}</span>
              @endif

              <span class="ms-auto flex flex-wrap items-center gap-3">
                @if ($export['download_url'] !== null)
                  <x-timestamp :at="$export['expires_at']" class="text-xs text-muted">{{ __('Available until :date', ['date' => $export['expires_at']->isoFormat('LL')]) }}</x-timestamp>

                  <form method="get" action="{{ $export['download_url'] }}">
                    <x-button.ghost size="small" @click.prevent="$dispatch('confirm-password', { form: $el.form })">{{ __('Download') }}</x-button.ghost>
                  </form>
                @else
                  <x-timestamp :at="$export['created_at']" class="text-xs text-muted">{{ $export['created_at']->diffForHumans() }}</x-timestamp>

                  <x-button.ghost size="small" type="button" aria-disabled="true" :aria-describedby="'export-'.$loop->index.'-status'">{{ __('Download') }}</x-button.ghost>
                @endif
              </span>
            </div>
          @endforeach
        </x-list-panel>
      </div>
    </x-page-section>
  </div>
</x-settings.page>
