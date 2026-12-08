{{-- The people of one vault it may be time to reconnect with, in three views. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Vaults\VaultKeepInTouchViewModel $viewModel --}}
<x-shell :title="$viewModel->title()">
  <x-slot:breadcrumb>
    <x-breadcrumb.vault :vault="$viewModel->vault()" :items="[['label' => __('Keep in touch')],]" />
  </x-slot:breadcrumb>

  <x-slot:sidebar>
    <x-vault.sidebar :user="$viewModel->user()" :vault="$viewModel->vault()" current="keep-in-touch" />
  </x-slot:sidebar>

  <x-page-header :title="$viewModel->title()" :description="__('People you might want to reconnect with, at the rhythm you chose for each of them.')">
    <x-slot:actions>
      <x-help
        :label="__('Help about Keep in touch')"
        :title="__('Where do these suggestions come from?')"
        guide="life-events.keep-in-touch#how-the-next-moment-is-worked-out"
      >{{ __('Each person here has a rhythm, set from their page. Monica counts it from Last in touch, the latest life event you were part of, so recording a life event moves them out of this list on its own.') }}</x-help>
    </x-slot:actions>
  </x-page-header>

  <div id="keep-in-touch-tabs" x-merge="replace" class="flex flex-col gap-3">
    @unless ($viewModel->holdsNoRhythm())
      <p class="text-sm text-muted">{{ implode(' · ', $viewModel->summary()) }}</p>
    @endunless

    <x-tabs>
      @foreach ($viewModel->tabs() as $tab)
        <x-tabs.item
          :href="$tab['url']"
          :selected="$tab['selected']"
          :count="$tab['count']"
          :count-label="$tab['countLabel']"
          data-turbo="true"
        >{{ $tab['label'] }}</x-tabs.item>
      @endforeach
    </x-tabs>

    <x-error :messages="$errors->get('until')" role="alert" />
  </div>

  <x-list-panel
    :items="$viewModel->rows()->getCollection()"
    id="keep-in-touch-list"
    merge="replace"
    :paginator="$viewModel->rows()"
    :size="$viewModel->size()"
    :default="$viewModel->defaultSize()"
  >
    <x-slot:empty>
      <x-empty-state :title="$viewModel->emptyTitle()">
        <x-slot:icon>
          <x-icon name="reload" :size="30" :stroke-width="1.4" />
        </x-slot:icon>

        {{ $viewModel->emptyLine() }}

        @if ($viewModel->holdsNoRhythm())
          <x-slot:action>
            <x-button :href="$viewModel->peopleUrl()" data-turbo="true" size="small">{{ __('Open your people') }}</x-button>
          </x-slot:action>
        @endif
      </x-empty-state>
    </x-slot:empty>

    <ul>
      @foreach ($viewModel->rows() as $row)
        @include('app.vaults.keep-in-touch._row', [
          'row' => $row,
          'view' => $viewModel->view(),
          'frequencies' => $viewModel->frequencies(),
        ])
      @endforeach
    </ul>
  </x-list-panel>
</x-shell>
