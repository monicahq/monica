{{-- One section of the dashboard side column: its heading opens or closes it, and the choice is kept. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var array{key: string, label: string, people: list<array{name: string, avatarUrl: string|null, url: string|null, line: string|null, isUrgent: bool}>, emptyLine: string, viewAllUrl: string|null, isExpanded: bool, toggleUrl: string, isWarning: bool}|null $section --}}
@if ($section === null)
  {{-- The last rhythm may have disappeared since this dashboard was opened. --}}
  <section id="dashboard-section-{{ $sectionKey }}" hidden></section>
@else
  @php
    $sectionId = "dashboard-section-{$section['key']}";
    $listId = "dashboard-section-{$section['key']}-people";
    $wasToggled = $wasToggled ?? (session('dashboardSectionToggled') === $section['key']);
  @endphp
  <section id="{{ $sectionId }}" class="flex flex-col gap-2">
    <div class="flex items-center gap-2">
      <x-form method="put" :action="$section['toggleUrl']" x-target="{{ $sectionId }}" class="min-w-0 flex-1 dim-when-busy">
        <input type="hidden" name="expanded" value="{{ $section['isExpanded'] ? '0' : '1' }}" />

        <h2 class="text-sm font-semibold text-ink">
          <button
            type="submit"
            aria-expanded="{{ $section['isExpanded'] ? 'true' : 'false' }}"
            @if ($section['isExpanded']) aria-controls="{{ $listId }}" @endif
            @if ($wasToggled) x-autofocus @endif
            class="flex w-full cursor-pointer items-center gap-1.5 rounded-xs py-0.5 pe-1 text-start focus-ring"
          >
            <x-icon
              name="chevron-down"
              :size="14"
              @class(['shrink-0 text-muted transition-transform duration-(--duration-fast) motion-reduce:transition-none', '-rotate-90 rtl:rotate-90' => ! $section['isExpanded']])
            />

            <span>{{ $section['label'] }}</span>
          </button>
        </h2>
      </x-form>

      @if ($section['viewAllUrl'] !== null)
        <x-link :href="$section['viewAllUrl']" class="shrink-0 text-sm" :aria-label="__('View all: :section', ['section' => $section['label']])">{{ __('View all') }}</x-link>
      @endif
    </div>

    @if ($section['isExpanded'])
      <div id="{{ $listId }}">
        @if ($section['people'] === [])
          <p class="text-sm text-pretty text-muted">{{ $section['emptyLine'] }}</p>
        @else
          <ul @class([
            'flex flex-col overflow-hidden rounded-lg',
            'border border-warning-edge bg-warning-tint' => $section['isWarning'],
          ])>
            @foreach ($section['people'] as $person)
              <li class="border-t border-hairline-soft first:border-t-0">
                @if ($person['url'] !== null)
                  <a href="{{ $person['url'] }}" data-turbo="true" class="flex items-center gap-2.5 rounded-md px-2.5 py-2 text-ink no-underline transition-colors duration-(--duration-fast) hover:bg-hover focus-ring-inset">
                @else
                  <span class="flex items-center gap-2.5 px-2.5 py-2">
                @endif
                    <x-contact-avatar :name="$person['name']" :url="$person['avatarUrl']" :size="28" alt="" />

                    <span class="flex min-w-0 flex-col">
                      <span class="truncate text-sm font-semibold text-ink">{{ $person['name'] }}</span>

                      @if ($person['line'] !== null)
                        <span @class(['truncate text-sm', 'text-warning' => $person['isUrgent'], 'text-muted' => ! $person['isUrgent']])>{{ $person['line'] }}</span>
                      @endif
                    </span>
                @if ($person['url'] !== null)
                  </a>
                @else
                  </span>
                @endif
              </li>
            @endforeach
          </ul>
        @endif
      </div>
    @endif
  </section>
@endif
