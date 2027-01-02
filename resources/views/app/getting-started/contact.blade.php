{{-- Who a step of the getting started guide is about, before its form opens. --}}
{{--
  SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\GettingStarted\GettingStartedContactViewModel $viewModel --}}
<x-shell :title="$viewModel->title()">
  <x-slot:breadcrumb>
    <x-breadcrumb.vault :vault="$viewModel->vault()" :items="[['label' => $viewModel->title()]]" />
  </x-slot:breadcrumb>

  <x-slot:sidebar>
    <x-vault.sidebar :user="$viewModel->user()" :vault="$viewModel->vault()" current="contacts" />
  </x-slot:sidebar>

  <x-page-header :title="$viewModel->title()" :description="__('Choose somebody, and their form opens.')">
    <x-slot:actions>
      <x-button.secondary :href="$viewModel->newContactUrl()" data-turbo="true">{{ __('Add somebody') }}</x-button.secondary>
    </x-slot:actions>
  </x-page-header>

  <div class="flex flex-col gap-4">
    <form method="get" action="{{ $viewModel->searchUrl() }}" role="search" x-data x-target.nofocus="getting-started-contacts" class="max-w-105">
      <x-input
        type="search"
        id="getting-started-query"
        name="query"
        :value="$viewModel->query()"
        :label="__('Search by name')"
        x-on:input.debounce.400ms="$el.form.requestSubmit()"
        aria-controls="getting-started-contacts"
        autocomplete="off"
      />
    </form>

    <div id="getting-started-contacts" aria-live="polite" class="dim-when-busy">
      <x-panel :flush="true">
        @forelse ($viewModel->contacts() as $contact)
          <x-row :href="$contact['url']" :title="$contact['name']" :description="$contact['isMe'] ? __('This is you') : null">
            <x-slot:leading>
              <x-contact-avatar :name="$contact['name']" :size="32" />
            </x-slot:leading>
          </x-row>
        @empty
          <p class="px-4 py-3.5 text-sm text-muted">{{ $viewModel->noContactsLine() }}</p>
        @endforelse
      </x-panel>
    </div>
  </div>
</x-shell>
