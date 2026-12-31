{{-- The front of the marketplace: everything published, and the ways of narrowing it down. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Marketplace\MarketplaceViewModel $viewModel --}}
<x-marketplace-layout
  :title="__('Marketplace')"
  :description="__('Discover templates and sections built by the community. Everything you install becomes your own private, editable copy.')"
>
  <header class="flex flex-col gap-2.5">
    <h1 class="text-page-title text-ink">{{ __('Marketplace') }}</h1>

    <p class="max-w-prose text-base text-pretty text-body">
      {{ __('Discover templates and sections built by the community. Everything you install becomes your own private, editable copy.') }}
    </p>

    <p class="mt-1 flex w-fit items-center gap-2.5 rounded-md border border-hairline border-s-2 border-s-ink bg-canvas px-3.5 py-2.5 text-sm font-semibold text-ink">
      <x-icon name="lock" :size="17" :stroke-width="1.5" class="shrink-0 text-body" />

      {{ __('Install a private copy. Change it however you want. Updates are always optional.') }}
    </p>
  </header>

  @include('app.marketplace._statistics', ['statistics' => $viewModel->statistics()])

  {{-- Filtering replaces the control that asked for it: focus goes back to its copy, and the count is read out. --}}
  <p
    x-data="{ controlId: '' }"
    @ajax:merge.window="if ($event.target.id === 'listings') controlId = document.activeElement.id"
    @ajax:merged.window="
      if ($event.target.id === 'listings') {
        const control = document.getElementById(controlId)
        control?.focus()
        control?.setSelectionRange?.(control.value.length, control.value.length)
        $el.textContent = ''
        $nextTick(() => $el.textContent = document.getElementById('listings-count').textContent)
      }
    "
    aria-live="polite"
    class="sr-only"
  ></p>

  <div id="listings" x-merge="replace" class="flex flex-col gap-8">
    <section class="flex flex-col gap-3.5">
      <form
        id="marketplace-filters"
        method="get"
        action="{{ route('marketplace.index') }}"
        x-target="listings"
        class="flex items-end gap-2.5"
      >
        <div class="flex-1">
          <x-input
            id="query"
            name="query"
            :value="$viewModel->query()"
            :placeholder="__('Search templates and sections')"
            :aria-label="__('Search the catalogue')"
          />
        </div>

        <x-button.secondary id="search">{{ __('Search') }}</x-button.secondary>
      </form>

      <div class="flex flex-wrap items-center gap-2">
        @foreach ($viewModel->types() as $chip)
          <x-chip
            :id="'type-'.$chip['key']"
            :href="$chip['href']"
            :selected="$chip['isCurrent']"
            :icon="$chip['icon']"
            :count="$chip['count']"
            x-target="listings"
          >
            {{ $chip['label'] }}
          </x-chip>
        @endforeach
      </div>
    </section>

    <section class="flex flex-col gap-3">
      <div class="flex items-baseline gap-2.5">
        <h2 class="text-section-title text-ink">{{ __('Categories') }}</h2>

        <span class="text-xs text-muted">{{ __('Ours to maintain, and nothing is filed twice') }}</span>
      </div>

      <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($viewModel->categories() as $category)
          <a
            id="category-{{ $category['key'] }}"
            href="{{ $category['href'] }}"
            x-target="listings"
            @if ($category['isCurrent']) aria-current="true" @endif
            @class([
              'flex items-start gap-3 rounded-lg border p-3.5 no-underline ',
              'transition duration-(--duration-fast) ease-out',
              'hover:bg-hover ',
              'focus-ring',
              'border-ink bg-card' => $category['isCurrent'],
              'border-hairline bg-canvas' => ! $category['isCurrent'],
            ])
          >
            <span class="flex size-8 shrink-0 items-center justify-center rounded-sm bg-card text-muted">
              <x-icon :name="$category['icon']" :size="18" :stroke-width="1.5" />
            </span>

            <span class="flex min-w-0 flex-col gap-0.5">
              <span class="text-sm font-semibold text-ink">{{ $category['name'] }}</span>
              <span class="text-xs text-pretty text-muted">{{ $category['description'] }}</span>
              <span class="mt-0.5 text-xs text-ink-soft">{{ $category['countLabel'] }}</span>
            </span>
          </a>
        @endforeach
      </div>
    </section>

    <section class="flex flex-col gap-3.5">
      <div class="flex flex-wrap items-end gap-x-4 gap-y-3">
        <div>
          <h2 id="listings-count" class="text-section-title text-ink">{{ $viewModel->resultsTitle() }}</h2>

          <p class="mt-0.5 text-xs text-muted">{{ $viewModel->resultsDescription() }}</p>
        </div>

        <div class="ms-auto flex flex-wrap items-center gap-2.5">
          <x-select
            id="locale"
            name="locale"
            form="marketplace-filters"
            size="small"
            :label="__('Language')"
            inline
            class="w-56"
          >
            <option value="">{{ __('Any language') }}</option>

            @foreach ($viewModel->locales() as $option)
              <option value="{{ $option['value'] }}" @selected($option['value'] === $viewModel->locale())>{{ $option['label'] }}</option>
            @endforeach
          </x-select>

          <x-select
            id="sort"
            name="sort"
            form="marketplace-filters"
            size="small"
            :label="__('Sort')"
            inline
            class="w-56"
          >
            @foreach ($viewModel->sorts() as $option)
              <option value="{{ $option['value'] }}" @selected($option['value'] === $viewModel->sort())>{{ $option['label'] }}</option>
            @endforeach
          </x-select>

          <x-button.secondary id="apply" form="marketplace-filters" size="small">{{ __('Apply') }}</x-button.secondary>
        </div>
      </div>

      <input type="hidden" name="type" form="marketplace-filters" value="{{ $viewModel->type() }}" />
      <input type="hidden" name="category" form="marketplace-filters" value="{{ $viewModel->category() }}" />

      @if (count($viewModel->listings()) === 0)
        <x-panel :flush="true">
          <x-empty-state
            :title="$viewModel->isCatalogueEmpty() ? __('The catalogue is empty') : __('Nothing matches')"
          >
            <x-slot:icon><x-icon name="gift" :size="30" :stroke-width="1.4" /></x-slot:icon>

            @if ($viewModel->isCatalogueEmpty())
              {{ __('Nothing has been published yet. The templates and sections people build here appear in this catalogue once they are shared and moderated.') }}
            @else
              {{ __('Nothing published matches all of those at once. Widen the search, or remove one of the filters.') }}
            @endif
          </x-empty-state>
        </x-panel>
      @else
        <div id="listings-grid" x-merge="append" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
          @foreach ($viewModel->listings() as $listing)
            @include('app.marketplace._card', ['listing' => $listing])
          @endforeach
        </div>

        <div id="listings-pager" class="flex justify-center pt-1.5">
          @if ($viewModel->hasMore())
            <x-button.secondary :href="$viewModel->nextPageUrl()" x-target="listings-grid listings-pager">
              {{ $viewModel->showMoreLabel() }}

              <x-icon name="chevron-down" :size="16" :stroke-width="1.5" />
            </x-button.secondary>
          @endif
        </div>
      @endif
    </section>
  </div>

  <section class="flex flex-col items-start gap-3.5 rounded-lg border border-hairline bg-canvas px-5 py-4.5 sm:flex-row sm:items-start">
    <span class="flex size-8 shrink-0 items-center justify-center rounded-sm bg-card text-muted" aria-hidden="true">
      <x-icon name="plus" :size="18" :stroke-width="1.6" />
    </span>

    <div class="flex min-w-0 flex-col gap-0.5">
      <p class="text-sm font-semibold text-ink">{{ __('Built something worth sharing?') }}</p>

      <p class="max-w-prose text-sm text-pretty text-body">
        {{ __('Open a template or a section and choose to share it on the marketplace. You keep your own copy, and other people get theirs.') }}
      </p>
    </div>

    <div class="shrink-0 sm:ms-auto">
      @auth
        <x-button.secondary :href="route('settings.templates.index')" data-turbo="true" size="small">
          {{ __('Your templates') }}
        </x-button.secondary>
      @else
        @if ($viewModel->registrationIsEnabled())
          <x-button.secondary :href="route('auth.register.new')" size="small">
            {{ __('Create an account') }}
          </x-button.secondary>
        @endif
      @endauth
    </div>
  </section>
</x-marketplace-layout>
