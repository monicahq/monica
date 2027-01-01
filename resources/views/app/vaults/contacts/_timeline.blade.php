{{-- The timeline of a contact: their life events and group joins and departures, newest first, by year. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var \App\ViewModels\Vaults\ContactTimelineBlock $timeline
  @var \App\ViewModels\Vaults\LifeEventFormBlock $form
--}}
<div id="contact-timeline-rows" x-merge="append" class="flex flex-col gap-6">
  @if ($timeline->holdsNothing())
    <x-panel :flush="true">
      <x-empty-state :title="$timeline->emptyTitle()">
        <x-slot:icon><x-icon name="timeline" :size="28" :stroke-width="1.5" /></x-slot:icon>
        {{ $timeline->emptyLine() }}
      </x-empty-state>
    </x-panel>
  @endif

  @foreach ($timeline->years() as $year)
    <div class="flex flex-col gap-2">
      @if ($year['showsHeading'])
        <h3 class="flex items-baseline gap-2.5 ps-10">
          <span class="text-card-title text-ink">{{ $year['year'] }}</span>
          <span class="text-xs text-muted">{{ $year['countLabel'] }}</span>
        </h3>
      @endif

      <ol class="relative flex list-none flex-col before:absolute before:top-5 before:bottom-5 before:start-3.75 before:w-px before:bg-hairline">
        @foreach ($year['entries'] as $entry)
          <li class="relative grid grid-cols-[2rem_minmax(0,1fr)] gap-x-4 py-2">
            <span class="relative flex size-8 rounded-full bg-card" aria-hidden="true">
              <span class="flex size-full items-center justify-center rounded-full border {{ $entry['tint'] }}">
                <x-icon :name="$entry['icon']" :size="15" />
              </span>
            </span>

            @if ($entry['kind'] === 'membership')
              <div class="group -ms-2.5 flex min-w-0 items-start gap-2 rounded-lg border border-transparent px-2.5 pt-1.5 pb-2 transition-colors motion-reduce:transition-none focus-within:border-hairline focus-within:bg-card hover:border-hairline hover:bg-card">
                <div class="flex min-w-0 flex-1 flex-col gap-0.5">
                  <p class="flex flex-wrap items-baseline gap-x-2 gap-y-1 text-base">
                    <span class="font-medium text-ink">{{ $entry['title'] }}</span>
                    <span class="text-sm text-muted">· {{ $entry['date'] }}</span>
                  </p>

                  @if ($entry['details'] !== [])
                    <p class="text-sm text-pretty text-muted">{{ implode(' · ', $entry['details']) }}</p>
                  @endif
                </div>

                <div class="flex shrink-0 transition-opacity motion-reduce:transition-none opacity-0 group-focus-within:opacity-100 group-hover:opacity-100 pointer-coarse:opacity-100">
                  <x-button.ghost :href="$entry['editUrl']" data-turbo="true" size="small" aria-label="{{ __('Edit :name', ['name' => $entry['title']]) }}">{{ __('Edit') }}</x-button.ghost>
                </div>
              </div>
            @elseif ($entry['isEditing'])
              <div class="min-w-0">
                @include('app.vaults.contacts._life-event-panel', ['form' => $form])
              </div>
            @else
              <div @if ($entry['isJustAdded'] || $entry['isEdited']) tabindex="-1" x-autofocus @endif class="group -ms-2.5 flex min-w-0 flex-col rounded-lg border px-2.5 pt-1.5 pb-2 transition-colors motion-reduce:transition-none border-transparent focus-within:border-hairline focus-within:bg-card hover:border-hairline hover:bg-card">
                <div class="flex items-start gap-2">
                  <div class="flex min-w-0 flex-1 flex-col gap-0.5">
                    <p class="flex flex-wrap items-baseline gap-x-2 gap-y-1 text-base">
                      <span class="font-medium text-ink">{{ $entry['title'] }}</span>
                      <span class="text-sm text-muted">· {{ $entry['date'] }}</span>

                      @if ($entry['time'] !== null)
                        <span class="text-sm text-muted">· {{ $entry['time'] }}</span>
                      @endif

                      @if ($entry['isJustAdded'])
                        <x-badge>{{ __('Just added') }}</x-badge>
                      @endif

                      @if ($entry['isEdited'])
                        <x-badge>{{ __('Edited') }}</x-badge>
                      @endif
                    </p>

                    @if ($entry['details'] !== [])
                      <p class="text-sm text-pretty text-muted">{{ implode(' · ', $entry['details']) }}</p>
                    @endif

                    @if ($entry['narrative'])
                      <p class="text-sm text-pretty whitespace-pre-line text-muted">{{ $entry['narrative'] }}</p>
                    @endif

                    @if ($entry['with'] !== [] || $entry['userWasThere'])
                      @php
                        $names = collect($entry['with'])
                          ->map(fn (array $person): string => $person['url'] === null
                            ? e($person['name'])
                            : '<a href="'.e($person['url']).'" data-turbo="true" class="font-medium text-link underline decoration-hairline-strong underline-offset-2 hover:decoration-ink">'.e($person['name']).'</a>')
                          ->implode(e(__(', ')));

                        $line = match (true) {
                          $entry['with'] === [] => e(__('With you')),
                          $entry['userWasThere'] => __('With :names and you', ['names' => $names]),
                          default => __('With :names', ['names' => $names]),
                        };
                      @endphp

                      <p class="text-sm text-muted">{!! $line !!}</p>
                    @endif

                    @if (($entry['group'] ?? null) !== null)
                      <p class="text-sm text-muted">
                        {{ __('Recorded on the group') }}
                        <a href="{{ $entry['group']['url'] }}" data-turbo="true" class="rounded-xs font-medium focus-ring text-link underline decoration-hairline-strong underline-offset-2 hover:decoration-ink">{{ $entry['group']['name'] }}</a>
                      </p>
                    @endif
                  </div>

                  <div class="flex shrink-0 gap-0.5 transition-opacity motion-reduce:transition-none opacity-0 group-focus-within:opacity-100 group-hover:opacity-100 pointer-coarse:opacity-100">
                    <x-button.ghost :href="$entry['editUrl']" size="small" x-target="contact-timeline" aria-label="{{ __('Edit :name', ['name' => $entry['title']]) }}">{{ __('Edit') }}</x-button.ghost>

                    <x-button.ghost
                      type="button"
                      size="small"
                      data-destroy-url="{{ $entry['destroyUrl'] }}"
                      data-delete-line="{{ $entry['deleteLine'] }}"
                      @click="$dispatch('confirm-life-event-deletion', { url: $el.dataset.destroyUrl, line: $el.dataset.deleteLine })"
                      tone="danger"
                      aria-label="{{ __('Delete :name', ['name' => $entry['title']]) }}"
                    >{{ __('Delete') }}</x-button.ghost>
                  </div>
                </div>
              </div>
            @endif
          </li>
        @endforeach
      </ol>
    </div>
  @endforeach
</div>

<div id="contact-timeline-pagination">
  @if ($timeline->nextPageUrl())
    <x-link :href="$timeline->nextPageUrl()" x-target="contact-timeline-rows contact-timeline-pagination">{{ __('Load more') }}</x-link>
  @endif
</div>

@unless ($timeline->holdsNothing())
  <div x-data="{ deletion: { url: '', line: '' } }" class="contents">
    <x-modal.warning
      :title="__('Delete this life event?')"
      :confirm="__('Delete life event')"
      x-bind:action="deletion.url"
      x-target="contact-timeline"
    >
      <x-slot:trigger>
        <span hidden x-on:confirm-life-event-deletion.window="deletion = $event.detail; open = true"></span>
      </x-slot:trigger>

      <p x-text="deletion.line"></p>
    </x-modal.warning>
  </div>
@endunless
