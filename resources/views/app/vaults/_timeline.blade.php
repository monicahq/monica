{{-- The vault's life events on the dashboard, one period at a time, narrowed by the filters above it. --}}
{{-- The overview draws the upcoming section over the past one; every other slice draws alone. --}}
{{--
  SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Vaults\DashboardTimelineBlock $timeline --}}
<section
  id="dashboard-timeline"
  aria-labelledby="dashboard-timeline-name dashboard-timeline-title"
  x-data
  x-on:ajax:merged.self="document.activeElement === document.body && document.getElementById('dashboard-timeline-title')?.focus()"
>
  <span id="dashboard-timeline-name" class="sr-only">{{ __('Timeline') }}</span>

  @if ($timeline->holdsNothing())
    <h2 id="dashboard-timeline-title" class="sr-only">{{ __('Nothing on the timeline yet') }}</h2>

    <x-panel :flush="true">
      <x-empty-state :title="__('Nothing on the timeline yet')">
        <x-slot:icon><x-icon name="timeline" :size="28" :stroke-width="1.5" /></x-slot:icon>
        {{ __('Life events written about anybody in this vault land here.') }}
      </x-empty-state>
    </x-panel>
  @else
    <div class="flex min-w-0 flex-col gap-4">
      <form
        method="get"
        action="{{ $timeline->filterUrl() }}"
        x-target.push.nofocus="dashboard-timeline"
        x-on:record-chosen="$nextTick(() => $el.requestSubmit())"
        class="flex flex-col gap-2"
      >
        <div class="grid gap-2 sm:grid-cols-3">
          <x-select
            id="dashboard-timeline-period"
            name="slice"
            size="small"
            aria-label="{{ __('Period') }}"
            x-on:change="$el.form.requestSubmit()"
          >
            @foreach ($timeline->index() as $slice)
              @continue($slice['isYear'])
              <option value="{{ $slice['slice'] }}" @selected($slice['isCurrent'])>{{ $slice['label'] }} · {{ trans_choice(':count entry|:count entries', $slice['count']) }}</option>
            @endforeach

            @if (collect($timeline->index())->contains('isYear', true))
              <optgroup label="{{ __('Years') }}">
                @foreach ($timeline->index() as $slice)
                  @continue(! $slice['isYear'])
                  <option value="{{ $slice['slice'] }}" @selected($slice['isCurrent'])>{{ $slice['label'] }} · {{ trans_choice(':count entry|:count entries', $slice['count']) }}</option>
                @endforeach
              </optgroup>
            @endif
          </x-select>

          <x-record-picker
            name="contact"
            id="dashboard-timeline-contact"
            :url="$timeline->contactSearchUrl()"
            :label="__('With')"
            :placeholder="__('With anyone')"
            :chosen="$timeline->contactChoice()['uuid'] ?? null"
            :chosen-name="$timeline->contactChoice()['name'] ?? null"
            :compact="true"
          />

          <x-select
            id="dashboard-timeline-type"
            name="type"
            size="small"
            aria-label="{{ __('Event type') }}"
            x-on:change="$el.form.requestSubmit()"
          >
            <option value="">{{ __('All event types') }}</option>
            @foreach ($timeline->typeOptions() as $category)
              <optgroup label="{{ $category['category'] }}">
                @foreach ($category['types'] as $type)
                  <option value="{{ $type['uuid'] }}" @selected($type['isSelected'])>{{ $type['name'] }}</option>
                @endforeach
              </optgroup>
            @endforeach
          </x-select>
        </div>

        <noscript>
          <x-button.secondary type="submit" size="small">{{ __('Filter') }}</x-button.secondary>
        </noscript>

        @if ($timeline->isFiltered())
          <x-link :href="$timeline->clearFiltersUrl()" x-target.push.nofocus="dashboard-timeline" class="self-start px-1 text-sm">{{ __('Clear filters') }}</x-link>
        @endif
      </form>

      @if ($timeline->isOverview())
        @php($upcoming = $timeline->overviewUpcoming())

        <p aria-live="polite" class="sr-only">{{ $timeline->announcement() }}</p>

        @if ($upcoming === null && ! $timeline->overviewShowsPast())
          <h2 id="dashboard-timeline-title" tabindex="-1" class="sr-only">{{ __('Nothing matches here') }}</h2>

          <div class="flex flex-col gap-1 py-6">
            <p class="text-base font-semibold text-ink">{{ __('Nothing matches here') }}</p>
            <p class="text-sm text-body">{{ __('No life event in this period fits the filters. Choose another period: the counts beside each one show where they are.') }}</p>
          </div>
        @else
          @if ($upcoming !== null)
            <section aria-labelledby="dashboard-timeline-title" class="flex min-w-0 flex-col gap-2">
              <h2 id="dashboard-timeline-title" tabindex="-1" class="flex items-baseline gap-2.5 rounded-xs focus-ring">
                <span class="text-xl font-semibold tracking-tight text-ink">{{ __('Upcoming') }}</span>
                <span class="text-sm font-normal text-muted">{{ $upcoming['countLabel'] }}</span>
              </h2>

              <div class="grid grid-cols-[fit-content(5.5rem)_2rem_minmax(0,1fr)] gap-x-2.5 gap-y-2 sm:gap-x-3.5">
                @include('app.vaults._timeline-months', ['months' => $upcoming['months'], 'idPrefix' => 'dashboard-timeline-upcoming', 'page' => 1])
              </div>

              @if ($upcoming['viewAllUrl'] !== null)
                <x-link :href="$upcoming['viewAllUrl']" x-target.push.nofocus="dashboard-timeline" class="self-start px-1 text-sm">{{ $upcoming['viewAllLabel'] }}</x-link>
              @endif
            </section>
          @endif

          @if ($timeline->overviewShowsPast())
            <section aria-labelledby="{{ $upcoming === null ? 'dashboard-timeline-title' : 'dashboard-timeline-past-title' }}" class="flex min-w-0 flex-col gap-2">
              <h2
                @if ($upcoming === null) id="dashboard-timeline-title" tabindex="-1" @else id="dashboard-timeline-past-title" @endif
                class="flex items-baseline gap-2.5 rounded-xs focus-ring"
              >
                <span class="text-xl font-semibold tracking-tight text-ink">{{ $timeline->title() }}</span>
                <span class="text-sm font-normal text-muted">{{ $timeline->countLabel() }}</span>
              </h2>

              @if ($timeline->isEmptySlice())
                <div class="flex flex-col gap-1 py-6">
                  <p class="text-base font-semibold text-ink">{{ __('Nothing matches here') }}</p>
                  <p class="text-sm text-body">{{ __('No life event in this period fits the filters. Choose another period: the counts beside each one show where they are.') }}</p>
                </div>
              @else
                <x-load-more
                  rows-id="dashboard-timeline-rows"
                  footer-id="dashboard-timeline-more"
                  :next-page-url="$timeline->nextPageUrl()"
                  :shows-end="$timeline->page() > 1"
                  :count="collect($timeline->months())->sum(fn (array $month): int => count($month['entries']))"
                  rows-class="grid grid-cols-[fit-content(5.5rem)_2rem_minmax(0,1fr)] gap-x-2.5 gap-y-2 sm:gap-x-3.5"
                >
                  @include('app.vaults._timeline-months', ['months' => $timeline->months(), 'idPrefix' => 'dashboard-timeline-past', 'page' => $timeline->page()])
                </x-load-more>
              @endif
            </section>
          @endif
        @endif
      @else
        <h2 id="dashboard-timeline-title" tabindex="-1" class="flex items-baseline gap-2.5 rounded-xs focus-ring">
          <span class="text-xl font-semibold tracking-tight text-ink">{{ $timeline->title() }}</span>
          <span class="text-sm font-normal text-muted">{{ $timeline->countLabel() }}</span>
        </h2>

        <p aria-live="polite" class="sr-only">{{ $timeline->announcement() }}</p>

        @if ($timeline->isEmptySlice())
          <div class="flex flex-col gap-1 py-6">
            <p class="text-base font-semibold text-ink">{{ __('Nothing matches here') }}</p>
            <p class="text-sm text-body">{{ __('No life event in this period fits the filters. Choose another period: the counts beside each one show where they are.') }}</p>
          </div>
        @else
          <x-load-more
            rows-id="dashboard-timeline-rows"
            footer-id="dashboard-timeline-more"
            :next-page-url="$timeline->nextPageUrl()"
            :shows-end="$timeline->page() > 1"
            :count="collect($timeline->months())->sum(fn (array $month): int => count($month['entries']))"
            rows-class="grid grid-cols-[fit-content(5.5rem)_2rem_minmax(0,1fr)] gap-x-2.5 gap-y-2 sm:gap-x-3.5"
          >
            @include('app.vaults._timeline-months', ['months' => $timeline->months(), 'idPrefix' => 'dashboard-timeline', 'page' => $timeline->page()])
          </x-load-more>
        @endif
      @endif

      @if ($timeline->newer() !== null || $timeline->older() !== null)
        <div class="flex justify-between gap-3 border-t border-hairline-soft pt-4">
          @if ($timeline->newer() !== null)
            <x-button.secondary :href="$timeline->newer()['url']" x-target.push.nofocus="dashboard-timeline" size="small">{{ $timeline->newer()['label'] }}</x-button.secondary>
          @else
            <span></span>
          @endif

          @if ($timeline->older() !== null)
            <x-button.secondary :href="$timeline->older()['url']" x-target.push.nofocus="dashboard-timeline" size="small">{{ $timeline->older()['label'] }}</x-button.secondary>
          @endif
        </div>
      @endif
    </div>
  @endif
</section>
