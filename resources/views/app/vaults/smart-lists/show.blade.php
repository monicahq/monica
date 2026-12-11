{{-- The people a smart list gathers, on the table People draws. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Vaults\SmartListViewModel $viewModel --}}
@php
  $vault = $viewModel->vault();
  $smartList = $viewModel->smartList();
  $people = $viewModel->people();
@endphp
<x-shell :title="$viewModel->title()" wide>
  <x-slot:breadcrumb>
    <x-breadcrumb.vault :vault="$vault" :items="[['label' => __('Smart lists'), 'url' => route('smartLists.index', $vault)], ['label' => $viewModel->title()]]" />
  </x-slot:breadcrumb>

  <x-slot:sidebar>
    <x-vault.sidebar :user="$viewModel->user()" :vault="$vault" :current="'smart-list-'.$smartList->uuid" />
  </x-slot:sidebar>

  <x-page-header :title="$viewModel->title()" :description="$viewModel->description()">
    <x-slot:actions>
      <x-button :href="$viewModel->editUrl()" type="button" variant="secondary" size="small" data-turbo="false">
        {{ __('Edit conditions') }}
      </x-button>

      <x-actions-menu :label="__('More actions for this smart list')">
        <x-actions-menu.item :href="route('smartLists.position.index', $vault)">{{ __('Reorder smart lists') }}</x-actions-menu.item>

        <x-form method="post" :action="$viewModel->duplicateUrl()">
          <x-actions-menu.item type="submit">{{ __('Duplicate') }}</x-actions-menu.item>
        </x-form>

        <x-modal.warning
          :title="__('Delete “:name”?', ['name' => $viewModel->title()])"
          :confirm="__('Delete the smart list')"
          :cancel="__('Keep it')"
          :action="$viewModel->destroyUrl()"
          method="delete"
        >
          <x-slot:trigger>
            <x-actions-menu.item type="button" @click="open = true">{{ __('Delete') }}</x-actions-menu.item>
          </x-slot:trigger>

          <p>{{ __('Only the list and its conditions are deleted. Nobody it gathers is touched.') }}</p>

          <p>{{ __('This cannot be undone.') }}</p>
        </x-modal.warning>
      </x-actions-menu>
    </x-slot:actions>
  </x-page-header>

  @if ($viewModel->isOnHold())
    <x-notice tone="warning" icon="warning" :title="__('This list is on hold')">
      @foreach ($viewModel->onHoldReasons() as $reason)
        <p>{{ $reason }}</p>
      @endforeach

      <x-slot:action>
        <x-button.secondary :href="$viewModel->editUrl()" size="small" data-turbo="false">{{ __('Review conditions') }}</x-button.secondary>
      </x-slot:action>
    </x-notice>
  @elseif ($viewModel->timedOut())
    <x-notice tone="warning" icon="warning">{{ __('These conditions took too long to compute. Try fewer, or narrower, conditions.') }}</x-notice>
  @endif

  <div
    id="contacts"
    x-merge="replace"
    x-data="contactSelection(@js(['locale' => str_replace('_', '-', app()->getLocale()), 'wordings' => $people->selectionWordings(), 'nothingSelected' => __('Nothing selected'), 'limit' => $people->selectionLimit(), 'limitLine' => $people->selectionLimitLine()]))"
    @keydown.escape="escape()"
    class="flex flex-col gap-3.5"
  >
    <p class="sr-only" aria-live="polite" x-text="announcement"></p>

    <x-contact-bulk-actions
      :vault="$vault"
      :menu-categories="$people->menuCategories()"
      :category-change-url="$people->categoryChangeUrl()"
      :selection-limit-line="$people->selectionLimitLine()"
      :category-change="$people->categoryChange()"
      :return-to="$smartList->uuid"
    >
      <div x-show="count === 0" class="flex flex-wrap items-center justify-between gap-x-6 gap-y-3">
        <p class="text-sm text-muted">{{ $viewModel->countLine() }}</p>

        <div class="ms-auto flex min-w-0 items-center justify-end gap-2 max-sm:w-full">
          <details class="relative" @keydown.escape.stop="if ($el.open) { $el.open = false; $el.querySelector('summary').focus() }" @focusout="if (! $el.contains($event.relatedTarget)) { $el.open = false }">
            <summary class="flex h-8 cursor-pointer list-none items-center gap-1.5 rounded-md border border-hairline-strong bg-canvas px-2.5 text-sm text-ink shadow-control focus-ring [&::-webkit-details-marker]:hidden">
              <x-icon name="layers" :size="15" :stroke-width="1.5" />
              {{ __('Columns') }}
            </summary>

            <x-form method="put" :action="$viewModel->viewUrl()" class="absolute top-[calc(100%+0.375rem)] end-0 z-40 flex w-64 max-w-[calc(100vw-2rem)] max-sm:start-0 max-sm:end-auto flex-col gap-2 rounded-lg border border-hairline bg-canvas p-3 shadow-pop">
              <fieldset class="flex flex-col gap-1.5">
                <legend class="mb-1 text-label text-ink">{{ __('Show columns') }}</legend>

                @foreach ($viewModel->columnChoices() as $column)
                  <label class="flex items-center gap-2 text-sm text-ink">
                    <input type="checkbox" name="shown_column_ids[]" value="{{ $column['id'] }}" @checked($column['isShown']) class="focus-ring" />
                    {{ $column['label'] }}
                  </label>
                @endforeach
              </fieldset>

              <input type="hidden" name="sort" value="{{ $viewModel->sort() }}" />
              <input type="hidden" name="direction" value="{{ $viewModel->direction() }}" />

              <x-button type="submit" size="small">{{ __('Save for this list') }}</x-button>
            </x-form>
          </details>

          <form method="get" action="{{ $viewModel->searchUrl() }}" x-target.push="contacts" role="search" class="min-w-0 flex-1 sm:w-72 sm:flex-none">
            <input type="hidden" name="sort" value="{{ $viewModel->sort() }}" />
            <input type="hidden" name="direction" value="{{ $viewModel->direction() }}" />

            <x-input
              type="search"
              id="query"
              size="small"
              :value="$viewModel->query()"
              :placeholder="__('Search names and nicknames')"
              :aria-label="__('Search the people in this list')"
              class="w-full"
            />
          </form>
        </div>
      </div>
    </x-contact-bulk-actions>

    <x-panel :flush="true">
      @if ($viewModel->holdsNobody())
        <div class="flex min-h-60 flex-col items-center justify-center gap-3.5 px-8 py-12 text-center">
          <p class="text-section-title text-ink">{{ $viewModel->isOnHold() ? __('Results are on hold') : __('Nobody matches, yet') }}</p>

          <p class="max-w-reading-narrow text-base text-pretty text-muted">
            {{ $viewModel->query() !== '' ? __('Try a shorter search.') : __('People join this list by themselves as soon as they meet its conditions.') }}
          </p>
        </div>
      @else
        <div class="overflow-x-auto">
          <table class="w-full min-w-190 border-collapse text-start">
            <caption class="sr-only">{{ $viewModel->title() }}</caption>

            <x-contact-table-head :headings="$viewModel->headings()" />

            <tbody id="contact-rows">
              @include('app.vaults.contacts._groups', ['viewModel' => $viewModel])
            </tbody>
          </table>
        </div>

        <x-slot:footer id="pagination" class="flex flex-wrap items-center gap-3">
          <x-pagination :paginator="$viewModel->contacts()" :size="$viewModel->size()" :default="$viewModel->defaultSize()" target="contacts" class="grow" />
        </x-slot:footer>
      @endif
    </x-panel>
  </div>
</x-shell>
