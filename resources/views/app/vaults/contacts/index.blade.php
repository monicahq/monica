{{-- Everybody in one vault, on one list. --}}
{{--
  SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Vaults\ContactsViewModel $viewModel --}}
@php
  $vault = $viewModel->vault();
  $ceiling = $viewModel->ceilingMessage();
  $filterMenus = array_filter([
    ['key' => 'scope', 'title' => __('Show'), 'icon' => 'people', 'menu' => $viewModel->scopeMenu()],
    ['key' => 'status', 'title' => __('Status'), 'icon' => 'heart', 'menu' => $viewModel->lifeStateMenu()],
    ['key' => 'category', 'title' => __('Category'), 'icon' => 'tag', 'menu' => $viewModel->categoryMenu()],
    ['key' => 'group', 'title' => __('Group'), 'icon' => 'family', 'menu' => $viewModel->groupMenu()],
  ], fn (array $filterMenu): bool => $filterMenu['menu'] !== null);
  $menuCategories = $viewModel->menuCategories();
  $categoryChange = $viewModel->categoryChange();
@endphp
<x-shell :title="$viewModel->title()" wide>
  <x-slot:breadcrumb>
    <x-breadcrumb.vault :vault="$vault" :items="[['label' => __('People')]]" />
  </x-slot:breadcrumb>

  <x-slot:sidebar>
    <x-vault.sidebar :user="$viewModel->user()" :vault="$vault" current="contacts" />
  </x-slot:sidebar>

  <header class="flex flex-wrap items-start justify-between gap-x-6 gap-y-4">
    <h1 class="min-w-0 text-page-title text-ink">{{ $viewModel->title() }}</h1>

    <div class="flex items-center gap-2">
      <x-button
        :href="$ceiling === null ? $viewModel->newContactUrl() : null"
        type="button"
        :aria-disabled="$ceiling !== null ? 'true' : null"
        :aria-describedby="$ceiling !== null ? 'contact-ceiling' : null"
        data-turbo="true"
        size="small"
      >
        <x-slot:icon>
          <x-icon name="plus" :size="16" :stroke-width="1.6" />
        </x-slot:icon>

        {{ __('Add somebody') }}
      </x-button>

      <x-actions-menu :label="__('More actions for people')">
        <x-actions-menu.item :href="route('contacts.statistics.index', $vault)" data-turbo="true">
          {{ __('Statistics') }}
        </x-actions-menu.item>
        <x-actions-menu.item :href="route('vaults.duplicates.index', $vault)" data-turbo="true">
          {{ __('Manage duplicates') }}
        </x-actions-menu.item>
        <x-actions-menu.item :href="route('contacts.imports.new', $vault)" data-turbo="true">
          {{ __('Import a vCard file') }}
        </x-actions-menu.item>
      </x-actions-menu>
    </div>
  </header>

  @if ($ceiling !== null)
    <x-paywall-prompt :message="$ceiling" id="contact-ceiling" />
  @endif

  <div
    id="contacts"
    x-merge="replace"
    x-data="contactSelection(@js(['locale' => str_replace('_', '-', app()->getLocale()), 'wordings' => $viewModel->selectionWordings(), 'nothingSelected' => __('Nothing selected'), 'limit' => $viewModel->selectionLimit(), 'limitLine' => $viewModel->selectionLimitLine()]))"
    @keydown.escape="escape()"
    @ajax:before="leaveMenu($event)"
    @ajax:merge.self="keepFocus($event)"
    class="flex flex-col gap-3.5 dim-when-busy"
  >
    <p class="sr-only" aria-live="polite" x-text="announcement"></p>

    <x-contact-bulk-actions
      :vault="$vault"
      :menu-categories="$menuCategories"
      :category-change-url="$viewModel->categoryChangeUrl()"
      :selection-limit-line="$viewModel->selectionLimitLine()"
      :category-change="$categoryChange"
    >
      <div x-show="count === 0" class="flex flex-col gap-3.5">
        <div class="flex flex-wrap items-center gap-2">
          @foreach ($filterMenus as $filterMenu)
            <x-actions-menu :label="$filterMenu['title']" :text="$filterMenu['menu']['label']" width="filter" align="left" trigger-id="contact-filter-trigger-{{ $filterMenu['key'] }}">
              <x-slot:glyph>
                <x-icon :name="$filterMenu['icon']" :size="15" :stroke-width="1.5" class="shrink-0 text-muted max-sm:hidden" />
              </x-slot:glyph>

              <div role="group" aria-labelledby="contact-filter-{{ $filterMenu['key'] }}">
                <x-caption tone="muted" id="contact-filter-{{ $filterMenu['key'] }}" class="block px-2.5 pt-2 pb-1.5">{{ $filterMenu['title'] }}</x-caption>

                @foreach ($filterMenu['menu']['entries'] as $entry)
                  <x-actions-menu.item :href="$entry['url']" :checked="$entry['checked']" x-target.push="contacts">
                    <span class="min-w-0 flex-1 truncate">{{ $entry['label'] }}</span>

                    @if ($entry['count'] !== null)
                      <span class="text-xs text-muted tabular-nums">{{ $entry['count'] }}</span>
                    @endif

                    <span @class(['flex w-4 shrink-0 justify-center', 'invisible' => ! $entry['checked']]) aria-hidden="true">
                      <x-icon name="check" :size="15" :stroke-width="2" />
                    </span>
                  </x-actions-menu.item>
                @endforeach
              </div>
            </x-actions-menu>
          @endforeach

          @if ($viewModel->hasFilters())
            <x-button :href="$viewModel->clearUrl()" type="button" variant="ghost" size="small" x-target.push="contacts">{{ __('Clear') }}</x-button>
          @endif

          <div class="flex min-w-0 items-center gap-2 max-sm:w-full sm:ms-auto sm:max-w-80 sm:min-w-48 sm:flex-1">
            <x-icon-button :href="$viewModel->customiseUrl()" icon="layers" :label="__('Customise view')" align="right" data-turbo="true" />

            <form method="get" action="{{ $viewModel->searchUrl() }}" x-target.push="contacts" role="search" class="min-w-0 flex-1">
              <input type="hidden" name="sort" value="{{ $viewModel->sort() }}" />
              <input type="hidden" name="direction" value="{{ $viewModel->direction() }}" />
              @if ($viewModel->size() !== $viewModel->defaultSize())
                <input type="hidden" name="size" value="{{ $viewModel->size() }}" />
              @endif
              @foreach ($viewModel->categoryIds() as $categoryId)
                <input type="hidden" name="categories[]" value="{{ $categoryId }}" />
              @endforeach
              @foreach ($viewModel->groupUuids() as $groupUuid)
                <input type="hidden" name="groups[]" value="{{ $groupUuid }}" />
              @endforeach
              @if ($viewModel->lifeState() !== null)
                <input type="hidden" name="deceased" value="{{ $viewModel->lifeState() }}" />
              @endif
              @foreach ($viewModel->templateFilterParameters() as $parameter => $value)
                @if ($value !== null)
                  <input type="hidden" name="{{ $parameter }}" value="{{ $value }}" />
                @endif
              @endforeach

              <x-input
                type="search"
                id="query"
                size="small"
                :value="$viewModel->query()"
                :placeholder="__('Search names and nicknames')"
                :aria-label="__('Search the people in this vault')"
                class="w-full"
              />
            </form>
          </div>
        </div>

        @if ($viewModel->templateChips() !== [])
          <div class="flex flex-wrap items-center gap-2" aria-label="{{ __('Filters') }}" role="group">
            @foreach ($viewModel->templateChips() as $chip)
              <x-chip :href="$chip['url']" x-target.push="contacts">
                {{ $chip['label'] }}
                <span class="sr-only">{{ __('Remove this filter') }}</span>
                <x-icon name="close" :size="12" aria-hidden="true" />
              </x-chip>
            @endforeach

            <x-link :href="$viewModel->clearFiltersUrl()" x-target.push="contacts" class="text-sm focus-ring">{{ __('Clear filters') }}</x-link>
          </div>
        @endif
      </div>
    </x-contact-bulk-actions>

    @if ($viewModel->resultLine() !== '')
      <p class="text-sm text-pretty text-muted">{{ $viewModel->resultLine() }}</p>
    @endif

    <x-panel :flush="true">
      @if ($viewModel->vaultIsEmpty())
        <x-empty-state :title="__('Nobody here yet')">
          <x-slot:icon>
            <x-icon name="people" :size="30" :stroke-width="1.4" />
          </x-slot:icon>

          {{ $viewModel->emptyLine() }}

          <x-slot:action>
            <x-button
              :href="$ceiling === null ? $viewModel->newContactUrl() : null"
              type="button"
              :aria-disabled="$ceiling !== null ? 'true' : null"
              :aria-describedby="$ceiling !== null ? 'contact-ceiling' : null"
              data-turbo="true"
            >
              <x-slot:icon>
                <x-icon name="plus" :size="18" :stroke-width="1.6" />
              </x-slot:icon>

              {{ __('Add somebody') }}
            </x-button>
          </x-slot:action>
        </x-empty-state>
      @elseif ($viewModel->noResults())
        <div class="flex min-h-60 flex-col items-center justify-center gap-3.5 px-8 py-12 text-center">
          <p class="text-section-title text-ink">{{ __('Nothing matches') }}</p>

          <p class="max-w-reading-narrow text-base text-pretty text-muted">{{ __('Try a shorter search, or another filter above.') }}</p>
        </div>
      @else
        <div class="overflow-x-auto">
          <x-contact-table :caption="__('People')" :headings="$viewModel->headings()">
            @include('app.vaults.contacts._groups', ['viewModel' => $viewModel])
          </x-contact-table>
        </div>

        <x-slot:footer id="pagination" class="flex flex-wrap items-center gap-3">
          <x-pagination :paginator="$viewModel->contacts()" :size="$viewModel->size()" :default="$viewModel->defaultSize()" target="contacts" class="grow" />

          <x-button.secondary
            :href="$ceiling === null ? $viewModel->newContactUrl() : null"
            type="button"
            :aria-disabled="$ceiling !== null ? 'true' : null"
            :aria-describedby="$ceiling !== null ? 'contact-ceiling' : null"
            data-turbo="true"
            size="small"
            class="ms-auto"
          >
            <x-slot:icon>
              <x-icon name="plus" :size="16" :stroke-width="1.6" />
            </x-slot:icon>

            {{ __('Add somebody') }}
          </x-button.secondary>
        </x-slot:footer>
      @endif
    </x-panel>
  </div>
</x-shell>
