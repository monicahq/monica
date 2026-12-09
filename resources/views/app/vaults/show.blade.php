{{-- One vault, opened: what happened lately, what needs doing, and the people who matter, one view each. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Vaults\VaultDashboardViewModel $viewModel --}}
@php
  $vault = $viewModel->vault();
  $tile = $viewModel->tile();
  $ceiling = $viewModel->ceilingMessage();
  $currentView = $viewModel->currentView();
  $lifeEventForm = $currentView === 'timeline' ? $viewModel->lifeEventForm() : null;
  $row = 'flex items-center gap-3 border-b border-hairline-soft px-4 py-2.5 text-base text-ink no-underline transition-colors duration-(--duration-fast) last:border-b-0 hover:bg-hover focus-ring-inset';
@endphp
<x-shell :title="$viewModel->title()" full-width>
  <x-slot:breadcrumb>
    <x-breadcrumb.vault :vault="$vault" />
  </x-slot:breadcrumb>

  <x-slot:sidebar>
    <x-vault.sidebar :user="$viewModel->user()" :vault="$vault" current="dashboard" />
  </x-slot:sidebar>

  <header class="flex flex-wrap items-start justify-between gap-x-6 gap-y-4">
    <div class="flex min-w-0 flex-col gap-3">
      <div class="flex items-center gap-3">
        <span
          aria-hidden="true"
          class="flex size-9 shrink-0 items-center justify-center rounded-lg font-semibold"
          style="color: {{ $tile['colour'] }}; background: {{ $tile['tint'] }}"
        >{{ $tile['initial'] }}</span>

        <h1 class="text-page-title text-balance text-ink">{{ $vault->name }}</h1>
      </div>

      @if ($viewModel->description())
        <p class="max-w-prose text-base text-pretty text-body">{{ $viewModel->description() }}</p>
      @endif

      <ul class="flex flex-wrap gap-x-6 gap-y-2 text-sm text-body">
        @foreach ($viewModel->figures() as $figure)
          <li>{{ $figure }}</li>
        @endforeach
      </ul>
    </div>

    <x-button
      :href="$ceiling === null ? $viewModel->newContactUrl() : null"
      type="button"
      :aria-disabled="$ceiling !== null ? 'true' : null"
      :aria-describedby="$ceiling !== null ? 'contact-ceiling' : null"
      data-turbo="true"
      size="small"
      class="max-sm:w-full"
    >
      <x-slot:icon>
        <x-icon name="plus" :size="16" :stroke-width="1.6" />
      </x-slot:icon>

      {{ __('Add somebody') }}
    </x-button>
  </header>

  @if ($ceiling !== null)
    <x-paywall-prompt :message="$ceiling" id="contact-ceiling" />
  @endif

  <section id="contact-timeline" x-merge="replace" class="mt-4 flex flex-col gap-5">
    <div
      @if ($lifeEventForm !== null)
        x-data="lifeEventPanel(@js($lifeEventForm->projection()))"
        data-life-event-panel
      @endif
      class="flex flex-col gap-5"
    >
      <div class="flex flex-wrap items-start gap-x-8 gap-y-6">
        <div class="flex max-w-60 min-w-0 flex-[1_1_13.75rem] flex-col gap-2 max-sm:max-w-none">
          <x-caption id="dashboard-views-title" class="px-2">{{ __('Views') }}</x-caption>

          <x-tabs orientation="vertical" aria-labelledby="dashboard-views-title">
            @foreach ($viewModel->tabs() as $tab)
              <x-tabs.item
                :href="$tab['url']"
                :icon="$tab['icon']"
                :count="$tab['count']"
                :selected="$tab['selected']"
                data-turbo="true"
              >{{ $tab['label'] }}</x-tabs.item>
            @endforeach
          </x-tabs>
        </div>

        <div class="flex min-w-0 flex-[999_1_35rem] flex-col">
          @if ($currentView === 'attention')
            <div class="flex flex-col gap-5">
              <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-3">
                <h2 class="text-section-title text-ink">{{ __('Needs your attention') }}</h2>

                <x-link :href="$viewModel->attention()->remindersUrl()" :turbo="true" class="text-sm">{{ __('All reminders') }}</x-link>
              </div>

              @include('app.vaults._attention-dates', ['attention' => $viewModel->attention(), 'showsAllReminders' => false])
            </div>
          @elseif ($currentView === 'keep-in-touch')
            @php
              $keepInTouch = $viewModel->keepInTouchList();
            @endphp

            <div class="@container flex flex-col gap-5">
              <div class="flex min-w-0 flex-col gap-1">
                <div class="flex items-center gap-1.5">
                  <h2 class="text-section-title text-ink">{{ __('Keep in touch') }}</h2>

                  <x-help
                    :label="__('Help about Keep in touch')"
                    :title="__('Where do these suggestions come from?')"
                    guide="life-events.keep-in-touch#how-the-next-moment-is-worked-out"
                  >{{ __('Each person here has a rhythm, set from their page. Monica counts it from Last in touch, the latest life event you were part of, so recording a life event moves them out of this list on its own.') }}</x-help>
                </div>

                <p class="text-sm text-pretty text-muted">{{ __('People you might want to reconnect with, at the rhythm you chose for each of them.') }}</p>

                <x-link :href="$keepInTouch->boardUrl()" class="self-start text-sm">{{ __('See them by rhythm') }}</x-link>
              </div>

              <div id="keep-in-touch-tabs" x-merge="replace" class="flex flex-col gap-3">
                <x-tabs>
                  @foreach ($keepInTouch->tabs() as $tab)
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
                :items="$keepInTouch->rows()->getCollection()"
                id="keep-in-touch-list"
                merge="replace"
                :clip="false"
                :paginator="$keepInTouch->rows()"
                :size="$keepInTouch->size()"
                :default="$keepInTouch->defaultSize()"
              >
                <x-slot:empty>
                  <x-empty-state :title="$keepInTouch->emptyTitle()">
                    <x-slot:icon>
                      <x-icon name="reload" :size="30" :stroke-width="1.4" />
                    </x-slot:icon>

                    {{ $keepInTouch->emptyLine() }}

                    @if ($keepInTouch->holdsNoRhythm())
                      <x-slot:action>
                        <x-button :href="$keepInTouch->peopleUrl()" data-turbo="true" size="small">{{ __('Open your people') }}</x-button>
                      </x-slot:action>
                    @endif
                  </x-empty-state>
                </x-slot:empty>

                <div aria-hidden="true" class="hidden grid-cols-[minmax(0,2.2fr)_minmax(0,1.4fr)_minmax(0,1.4fr)_16.5rem] gap-4 rounded-t-lg border-b border-hairline bg-card px-4 py-2.5 @3xl:grid">
                  <x-caption tone="muted">{{ __('Person') }}</x-caption>
                  <x-caption tone="muted">{{ __('Last in touch') }}</x-caption>
                  <x-caption tone="muted">{{ __('Next suggested') }}</x-caption>
                  <span></span>
                </div>

                <ul>
                  @foreach ($keepInTouch->rows() as $keepInTouchRow)
                    @include('app.vaults.keep-in-touch._row', [
                      'row' => $keepInTouchRow,
                      'view' => $keepInTouch->view(),
                      'frequencies' => $keepInTouch->frequencies(),
                    ])
                  @endforeach
                </ul>
              </x-list-panel>
            </div>
          @elseif ($currentView === 'favourites')
            @php
              $favourites = $viewModel->favourites();
            @endphp

            <div class="flex flex-col gap-3">
              <h2 class="text-section-title text-ink">{{ __('Favourite people') }}</h2>

              <p class="text-sm text-pretty text-muted">{{ __('People you marked as a favourite on their page, one step away.') }}</p>

              <x-panel :flush="true">
                @if ($favourites === [])
                  <x-empty-state :title="__('Nobody here yet')">
                    {{ __('Mark somebody as a favourite on their page and they stay here, one step away.') }}
                  </x-empty-state>
                @else
                  <ul>
                    @foreach ($favourites as $person)
                      <li>
                        <a href="{{ $person['url'] }}" data-turbo="true" class="{{ $row }}">
                          <x-contact-avatar :name="$person['name']" :url="$person['avatarUrl']" :size="32" alt="" />

                          <span class="min-w-0 flex-1 truncate font-semibold">{{ $person['name'] }}</span>

                          <x-icon name="star-filled" :size="16" class="shrink-0 text-muted" />
                        </a>
                      </li>
                    @endforeach
                  </ul>
                @endif

                @if ($viewModel->moreFavouritesUrl() !== null)
                  <x-slot:footer>
                    <x-link :href="$viewModel->moreFavouritesUrl()" :turbo="true">{{ __('All favourites') }}</x-link>
                  </x-slot:footer>
                @endif
              </x-panel>
            </div>
          @elseif ($currentView === 'recent')
            @php
              $recentlyViewed = $viewModel->recentlyViewed();
            @endphp

            <div class="flex flex-col gap-3">
              <h2 class="text-section-title text-ink">{{ __('Recently viewed') }}</h2>

              <p class="text-sm text-pretty text-muted">{{ __('The last people whose page you opened in this vault.') }}</p>

              <x-panel :flush="true">
                @if ($recentlyViewed === [])
                  <x-empty-state :title="__('Nobody opened yet')">
                    {{ __('The people you look up appear here, the latest first.') }}
                  </x-empty-state>
                @else
                  <ul>
                    @foreach ($recentlyViewed as $person)
                      <li>
                        <a href="{{ $person['url'] }}" data-turbo="true" class="{{ $row }}">
                          <x-contact-avatar :name="$person['name']" :url="$person['avatarUrl']" :size="32" alt="" />

                          <span class="min-w-0 flex-1 truncate font-semibold">{{ $person['name'] }}</span>

                          <span class="shrink-0 text-sm text-muted">{{ $person['when'] }}</span>
                        </a>
                      </li>
                    @endforeach
                  </ul>
                @endif
              </x-panel>
            </div>
          @else
            <div class="flex flex-col gap-5">
              <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-3">
                <h2 class="text-section-title text-ink">{{ __('Timeline') }}</h2>

                @if ($lifeEventForm !== null)
                  <x-button.secondary
                    type="button"
                    size="small"
                    x-ref="addButton"
                    x-on:click="show()"
                    x-bind:aria-expanded="open ? 'true' : 'false'"
                    :aria-controls="$lifeEventForm->isRendered() ? 'life-event-panel' : null"
                    x-bind:disabled="open"
                    class="max-sm:w-full"
                  >
                    <x-slot:icon><x-icon name="plus" :size="16" /></x-slot:icon>
                    {{ __('Add a life event') }}
                  </x-button.secondary>
                @endif
              </div>

              @if ($lifeEventForm?->isRendered())
                @include('app.vaults.contacts._life-event-panel', ['form' => $lifeEventForm])
              @endif

              @include('app.vaults._timeline', ['timeline' => $viewModel->timeline()])
            </div>
          @endif
        </div>
      </div>
    </div>
  </section>
</x-shell>
