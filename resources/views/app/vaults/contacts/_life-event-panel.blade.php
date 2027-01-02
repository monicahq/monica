{{-- The panel recording a life event, inline or as its own page: choose what happened, then fill it in. --}}
{{--
  SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var \App\ViewModels\Vaults\LifeEventFormBlock $form
  @var string|null $exitUrl
--}}
@php
  $oldType = $form->oldType();
  $suggestedTypes = $form->suggestedTypes();
  $presenceLine = $form->userWasThere()
      ? __('Yes, I took part in this :type', ['type' => mb_strtolower($oldType->name ?? '')])
      : __('No, someone told me about it');
  $row = 'focus-ring-inset flex w-full items-center gap-3 border-b border-hairline px-5 py-2.5 text-start text-sm last:border-b-0 hover:bg-hover';
  $line = 'grid gap-2 border-b border-hairline-soft px-4 py-3.5 sm:grid-cols-[140px_minmax(0,1fr)] sm:gap-4';
  $label = 'text-[13px] font-medium text-ink';
  $typeHeading = $exitUrl === null ? 'h3' : 'h2';
  $sectionHeading = $exitUrl === null ? 'h4' : 'h2';
  $groupHeading = $suggestedTypes === [] ? $sectionHeading : ($exitUrl === null ? 'h5' : 'h3');
  $person = 'inline-flex h-7.5 items-center gap-1.5 rounded-full border border-hairline text-[13px] font-medium text-ink';
@endphp

<div id="life-event-panel" x-show="open" x-cloak class="rounded-lg border border-hairline bg-canvas shadow-panel">
  <x-form
    :method="$form->method()"
    :action="$form->action()"
    upload
    :x-target="$exitUrl === null ? 'contact-timeline' : null"
    :x-on:keydown.escape="$exitUrl === null ? 'cancel($el)' : null"
  >
    <input type="hidden" name="life_event_type_id" x-bind:value="type ? type.id : ''" />

    @if ($form->choosesSubject())
      <input type="hidden" name="contact_id" x-bind:value="subject ? subject.id : ''" />
    @endif

    <div class="flex flex-wrap items-center gap-3 border-b border-hairline p-5" x-show="step !== 'details'">
      <div class="flex min-w-0 flex-col">
        @if ($exitUrl === null)
          <h3 class="text-card-title text-ink">{{ $form->title() }}</h3>
        @endif

        <p class="text-xs text-muted" x-show="step === 'pick'">{{ $form->captions()['pick'] }}</p>
        <p class="text-xs text-muted" x-show="step === 'details'" x-cloak>{{ $form->captions()['details'] }}</p>
      </div>

      <div class="ms-auto w-60 max-w-full" x-show="step === 'pick'">
        <x-input
          type="search"
          id="life-event-type-search"
          size="small"
          :placeholder="__('Search every type')"
          aria-label="{{ __('Search every life event type') }}"
          x-model="query"
          x-on:keydown.enter.prevent
          autocomplete="off"
        />
      </div>

      @if ($exitUrl === null)
        <button type="button" x-on:click="cancel($el)" class="focus-ring ms-auto flex size-8 items-center justify-center rounded-md text-muted hover:bg-hover hover:text-ink" aria-label="{{ __('Close') }}">
          <x-icon name="close" :size="16" />
        </button>
      @endif
    </div>

    <div x-show="step === 'pick'">
      <div x-show="changing" x-cloak class="flex items-start gap-2.5 border-b border-hairline p-5 text-sm text-body">
        <span class="pt-0.5 text-muted" aria-hidden="true"><x-icon name="info" :size="15" /></span>
        <p><span x-text="copy.keep"></span> <span x-text="dropNote"></span></p>
      </div>

      @if ($form->typeCount() === 0)
        <p class="p-5 text-sm text-pretty text-muted">
          {{ __('There is no life event type to choose from yet.') }}
          <x-link :href="$form->settingsUrl()">{{ __('Add one in the settings.') }}</x-link>
        </p>
      @else
        <div x-show="! searching">
          @if ($suggestedTypes !== [])
            <div class="border-b border-hairline p-5">
              <{{ $sectionHeading }} id="life-event-suggested-types" class="pb-3"><x-caption tone="muted">{{ __('Suggestions') }}</x-caption></{{ $sectionHeading }}>

              <ul class="grid list-none grid-cols-[repeat(auto-fit,minmax(6rem,1fr))] gap-2" aria-labelledby="life-event-suggested-types">
                @foreach ($suggestedTypes as $type)
                  <li class="flex">
                    <button
                      type="button"
                      x-on:click="pick({{ $type['id'] }}, @js($type['name']), @js($type['categoryName']), @js($type['fieldsUrl']))"
                      class="focus-ring flex w-full flex-col items-center gap-2 rounded-lg border border-hairline bg-card px-2 py-3 text-center text-sm font-medium text-ink hover:bg-hover"
                    >
                      <x-section-mark :icon="$type['icon']" :colour="$type['colour']" />
                      <span class="min-w-0 text-balance break-words">{{ $type['name'] }}</span>
                      <span x-show="changing && type && type.id === {{ $type['id'] }}" x-cloak><x-badge>{{ __('Current') }}</x-badge></span>
                    </button>
                  </li>
                @endforeach
              </ul>
            </div>

            <{{ $sectionHeading }} class="border-b border-hairline">
              <button
                type="button"
                x-on:click="catalogueOpen = ! catalogueOpen"
                x-bind:aria-expanded="catalogueOpen ? 'true' : 'false'"
                aria-controls="life-event-catalogue"
                class="focus-ring-inset flex w-full items-center gap-2 px-5 py-3.5 text-start text-sm font-medium text-ink hover:bg-hover"
              >
                <span class="min-w-0 flex-1">{{ __('All types') }}</span>
                <span class="text-muted transition-transform motion-reduce:transition-none" x-bind:class="catalogueOpen ? 'rotate-90 rtl:-rotate-90' : ''" aria-hidden="true"><x-icon name="chevron-right" :size="16" /></span>
              </button>
            </{{ $sectionHeading }}>
          @endif

          <div id="life-event-catalogue" @if ($suggestedTypes !== []) x-show="catalogueOpen" @endif class="flex flex-wrap items-stretch">
            <div class="flex flex-[1_1_11rem] flex-col gap-0.5 border-e border-hairline bg-card px-3 py-5 max-sm:hidden">
              <x-caption tone="muted" class="px-2 pb-2">{{ __('Categories') }}</x-caption>

              @foreach ($form->categories() as $category)
                <button
                  type="button"
                  x-on:click="category = {{ $category['id'] }}"
                  x-bind:aria-current="category === {{ $category['id'] }} ? 'true' : null"
                  class="focus-ring flex w-full items-center gap-2 rounded-md px-2 py-1.5 text-start text-sm text-body hover:bg-hover aria-current:bg-hover aria-current:font-medium aria-current:text-ink"
                >
                  <span class="min-w-0 flex-1">{{ $category['name'] }}</span>
                  <span class="text-xs text-muted tabular-nums">{{ $category['typeCount'] }}</span>
                </button>
              @endforeach
            </div>

            <div class="flex min-w-0 flex-[2_1_17rem] flex-col">
              @foreach ($form->categories() as $category)
                <div x-bind:class="category === {{ $category['id'] }} ? '' : 'sm:hidden'">
                  <{{ $groupHeading }} class="px-5 pt-5 pb-2"><x-caption tone="muted">{{ __('Types in :category', ['category' => $category['name']]) }}</x-caption></{{ $groupHeading }}>

                  <div class="border-t border-hairline">
                    @forelse ($category['types'] as $type)
                      <button type="button" x-on:click="pick({{ $type['id'] }}, @js($type['name']), @js($type['categoryName']), @js($type['fieldsUrl']))" class="{{ $row }}">
                        <x-section-mark :icon="$type['icon']" :colour="$type['colour']" />
                        <span class="min-w-0 flex-1 font-medium text-ink">{{ $type['name'] }}</span>
                        <span x-show="changing && type && type.id === {{ $type['id'] }}" x-cloak><x-badge>{{ __('Current') }}</x-badge></span>
                        <span class="text-muted" aria-hidden="true"><x-icon name="chevron-right" :size="16" /></span>
                      </button>
                    @empty
                      <p class="px-5 py-3 text-sm text-muted">{{ __('No type in this category yet.') }}</p>
                    @endforelse
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        </div>

        <div x-show="searching" x-cloak>
          <p class="px-5 pt-5 pb-2" aria-live="polite">
            <x-caption x-text="resultHeading"></x-caption>
          </p>

          <div class="border-t border-hairline">
            @foreach ($form->categories() as $category)
              @foreach ($category['types'] as $type)
                <button
                  type="button"
                  x-show="matches(@js($type['name']), @js($type['categoryName']))"
                  x-on:click="pick({{ $type['id'] }}, @js($type['name']), @js($type['categoryName']), @js($type['fieldsUrl']))"
                  class="{{ $row }}"
                >
                  <x-section-mark :icon="$type['icon']" :colour="$type['colour']" />
                  <span class="flex min-w-0 flex-1 flex-col">
                    <span class="font-medium text-ink">{{ $type['name'] }}</span>
                    <span class="text-sm text-muted">{{ $type['categoryName'] }}</span>
                  </span>
                  <span class="text-muted" aria-hidden="true"><x-icon name="chevron-right" :size="16" /></span>
                </button>
              @endforeach
            @endforeach
          </div>

          <div x-show="resultCount === 0" class="flex flex-col items-center gap-1.5 border-t border-hairline px-5 py-8 text-center">
            <p class="text-card-title text-ink" x-text="noMatchLine"></p>
            <p class="max-w-95 text-sm text-pretty text-muted">{{ __('Try a shorter word, or add the type in Settings. It will show up here straight away.') }}</p>
          </div>
        </div>
      @endif

      <div class="flex justify-end border-t border-hairline p-5">
        <x-link :href="$form->settingsUrl()" class="text-sm">{{ __('Manage life event types') }}</x-link>
      </div>
    </div>

    <div x-show="step === 'details'" x-cloak>
      <div class="flex items-center gap-3 rounded-t-[7px] border-b border-hairline p-4" x-bind:class="type ? type.faintTint : ''">
        @foreach ($form->categories() as $category)
          @foreach ($category['types'] as $type)
            <x-section-mark :icon="$type['icon']" :colour="$type['colour']" :size="36" x-show="type && type.id === {{ $type['id'] }}" x-cloak />
          @endforeach
        @endforeach

        <div class="flex min-w-0 flex-1 flex-col">
          <span class="text-[12.5px] font-medium" x-bind:class="type ? type.ink : ''" x-text="type ? type.categoryName : ''"></span>
          <{{ $typeHeading }} class="text-[15px] font-semibold tracking-[-0.01em] text-ink" x-text="type ? type.name : ''">{{ $oldType?->name }}</{{ $typeHeading }}>
        </div>

        <x-button.secondary type="button" size="small" x-on:click="changeType($el)">{{ __('Change type') }}</x-button.secondary>
      </div>

      @if ($errors->hasAny(['life_event_type_id', 'participants', 'participants.*', 'fields', 'user_was_there']))
        <div class="border-b border-hairline-soft px-4 py-3.5">
          <x-notice tone="danger">
            {{ $errors->first('life_event_type_id') ?: $errors->first('participants') ?: $errors->first('participants.*') ?: $errors->first('fields') ?: $errors->first('user_was_there') }}
          </x-notice>
        </div>
      @endif

      <div class="flex flex-col">
        <div class="{{ $line }}">
          <label for="life-event-date" class="{{ $label }} sm:pt-2">{{ __('When') }}</label>

          <div class="flex flex-col gap-1.5">
            <div class="flex h-9 max-w-60 items-center gap-2 rounded-md border bg-input px-3 text-[13.5px] focus-within:border-focus focus-within:ring-[3px] focus-within:ring-focus-ring/20 {{ $errors->has('happened_on') ? 'border-error' : 'border-hairline-strong' }}">
              <x-icon-button :label="__('Pick a date')" icon="calendar" data-user-date-picker hidden />
              <input
                type="date"
                id="life-event-date"
                name="happened_on"
                x-model="date"
                class="min-w-0 flex-1 bg-transparent text-ink outline-none"
                @if ($errors->has('happened_on')) aria-invalid="true" aria-describedby="life-event-date-error" @endif
              />
              <span x-show="date === today" class="text-[12.5px] text-muted">{{ __('Today') }}</span>
            </div>

            <x-error id="life-event-date-error" :messages="$errors->get('happened_on')" />

            <x-life-event-end-date id="life-event-end-date" :value="$form->endDate()" :error="$errors->get('ended_on')" />
          </div>
        </div>

        <div class="{{ $line }} items-center transition-colors duration-(--duration-slow) ease-[cubic-bezier(0.22,1,0.36,1)]" x-bind:class="userWasThere ? 'bg-success-tint' : ''">
          <span class="flex items-center gap-1.5">
            <label id="user-was-there-label" for="user-was-there" class="flex items-center gap-2 {{ $label }}">
              <span class="size-2 rounded-full bg-success" aria-hidden="true"></span>
              {{ __('I was there') }}
            </label>

            <x-help
              :label="__('Help about “I was there”')"
              :title="__('What does “I was there” change?')"
              guide="customise.life-event-types#last-in-touch"
            >{{ __('A life event you were there for moves Last in touch on the pages of the people in it. Its type decides whether this starts on. Leave it off for something you were told about.') }}</x-help>
          </span>

          @if ($form->presenceRefusal() !== null)
            <span class="flex flex-col gap-1">
              <label for="user-was-there" class="flex w-fit items-center gap-3">
                <x-switch id="user-was-there" name="user_was_there" size="small" tone="success" :checked="true" x-model="userWasThere" aria-labelledby="user-was-there-label" aria-disabled="true" aria-describedby="user-was-there-reason" x-on:click.prevent="" />
                <span class="text-[13.5px] font-medium text-success" x-text="presenceLine">{{ $presenceLine }}</span>
              </label>
              <span id="user-was-there-reason" class="text-[13px] text-muted">{{ $form->presenceRefusal() }}</span>
            </span>
          @else
            <label for="user-was-there" class="flex w-fit cursor-pointer items-center gap-3">
              <x-switch id="user-was-there" name="user_was_there" size="small" tone="success" :checked="$form->userWasThere()" x-model="userWasThere" x-on:change="presenceTouched = true" aria-labelledby="user-was-there-label" />
              <span class="text-[13.5px] font-medium" x-bind:class="userWasThere ? 'text-success' : 'text-body'" x-text="presenceLine">{{ $presenceLine }}</span>
            </label>
          @endif
        </div>

        <div class="{{ $line }}">
          <span class="{{ $label }} sm:pt-1.5">{{ __('Who else was there') }}</span>

          <div class="flex flex-col gap-2">
            <div class="flex flex-wrap items-center gap-2">
              <span class="{{ $person }} ps-1 {{ $form->choosesSubject() ? 'pe-1' : 'pe-2.5' }}" x-show="subject">
                <span class="flex size-5.5 items-center justify-center rounded-full bg-hover text-[11px] font-semibold text-ink" aria-hidden="true" x-text="subject ? subject.name.charAt(0) : ''">{{ mb_substr($form->contactName(), 0, 1) }}</span>
                <span x-text="subject ? subject.name : ''">{{ $form->contactName() }}</span>

                @if ($form->choosesSubject())
                  <button type="button" x-on:click="removeSubject()" x-bind:aria-label="subject ? copy.remove.replace(':name', subject.name) : ''" class="focus-ring flex size-6 items-center justify-center rounded-full text-muted hover:bg-hover hover:text-ink">
                    <x-icon name="close" :size="14" />
                  </button>
                @endif
              </span>

              <template x-for="person in people" x-bind:key="person.id">
                <span class="{{ $person }} pe-1 ps-2.5">
                  <input type="hidden" name="participants[]" x-bind:value="person.id" />
                  <span x-text="person.name"></span>
                  <button type="button" x-on:click="remove(person.id)" x-bind:aria-label="copy.remove.replace(':name', person.name)" class="focus-ring flex size-6 items-center justify-center rounded-full text-muted hover:bg-hover hover:text-ink">
                    <x-icon name="close" :size="14" />
                  </button>
                </span>
              </template>

              <button type="button" x-ref="addPersonButton" x-show="! adding" x-on:click="startAdding()" class="focus-ring inline-flex h-7.5 cursor-pointer items-center gap-1.5 rounded-full border border-dashed border-hairline-strong px-3 text-[13px] font-medium text-body hover:bg-hover hover:text-ink">
                <x-icon name="plus" :size="14" />
                {{ __('Add someone') }}
              </button>
            </div>

            <div x-show="adding" x-cloak x-on:keydown.escape.stop="adding = false; $nextTick(() => $refs.addPersonButton.focus())" class="flex max-w-90 flex-col gap-1.5">
              <div class="flex gap-2">
                <x-input
                  type="search"
                  id="life-event-person-search"
                  size="small"
                  :placeholder="__('Search the people in this vault')"
                  aria-label="{{ __('Search the people in this vault') }}"
                  x-model="personQuery"
                  x-on:input.debounce.400ms="searchPeople()"
                  x-on:keydown.enter.prevent="searchPeople()"
                  autocomplete="off"
                />

                <x-button.ghost type="button" size="small" x-on:click="adding = false">{{ __('Done') }}</x-button.ghost>
              </div>

              <div id="life-event-candidates" x-merge="replace" aria-live="polite" class="dim-when-busy"></div>
            </div>
          </div>
        </div>

        <x-meeting-mode
          type-id="type ? type.id : 0"
          :labels="\App\Helpers\MeetingMode::labels()"
          :error="$errors->get('is_in_person')"
          class="border-b border-hairline-soft px-4 py-3.5"
        />

        @foreach ($form->pieces() as $piece => $copy)
          <fieldset
            data-piece="{{ $piece }}"
            x-show="isOpen('{{ $piece }}')"
            x-bind:disabled="! isOpen('{{ $piece }}')"
            x-cloak
            class="{{ $line }} transition-colors duration-(--duration-slow) ease-[cubic-bezier(0.22,1,0.36,1)]"
            x-bind:class="flashing === '{{ $piece }}' ? 'bg-card' : ''"
          >
            <span class="flex flex-col gap-0.5 sm:pt-2">
              <label for="life-event-{{ $piece }}" class="{{ $label }}">{{ $copy['label'] }}</label>

              @if ($copy['hint'])
                <span id="life-event-{{ $piece }}-hint" class="text-[12.5px] text-muted">{{ $copy['hint'] }}</span>
              @endif
            </span>

            <div class="flex items-start gap-2">
              <div class="flex min-w-0 flex-1 flex-col gap-1.5">
                @if ($piece === 'narrative')
                  <x-textarea id="life-event-narrative" name="narrative" :value="$form->pieceValue('narrative')" :placeholder="__('Anything worth remembering')" :error="$errors->get('narrative')" />
                @elseif ($piece === 'duration_in_minutes')
                  <div class="flex items-center gap-2">
                    <div class="w-18">
                      <x-input type="number" id="life-event-duration_in_minutes" name="" inputmode="numeric" min="1" x-model="durationAmount" :error="$errors->get('duration_in_minutes')" />
                    </div>

                    <input type="hidden" name="duration_in_minutes" x-bind:value="durationInMinutes" />

                    <fieldset class="flex gap-0.5 rounded-md border border-hairline bg-card p-0.5">
                      <legend class="sr-only">{{ __('Unit of the duration') }}</legend>

                      @foreach (['minutes' => __('minutes'), 'hours' => __('hours'), 'days' => __('days')] as $unit => $unitLabel)
                        <label class="flex h-7 cursor-pointer items-center rounded-sm border border-transparent px-2.5 text-[13px] font-medium text-muted has-checked:border-primary has-checked:bg-primary has-checked:text-on-primary has-focus-visible:ring-[3px] has-focus-visible:ring-focus-ring/45">
                          <input type="radio" class="sr-only" name="duration_unit" value="{{ $unit }}" x-model="durationUnit" />
                          {{ $unitLabel }}
                        </label>
                      @endforeach
                    </fieldset>
                  </div>
                @else
                  <x-input
                    :id="'life-event-'.$piece"
                    :name="$piece"
                    :value="$form->pieceValue($piece)"
                    :placeholder="$piece === 'title' ? __('One line, as it would read on the timeline') : __('A town, an address, a venue')"
                    :error="$errors->get($piece)"
                    :aria-describedby="$copy['hint'] && ! $errors->has($piece) ? 'life-event-'.$piece.'-hint' : null"
                  />
                @endif
              </div>

              <x-button.ghost type="button" size="small" x-on:click="closePiece('{{ $piece }}')" aria-label="{{ __('Remove :name', ['name' => $copy['label']]) }}" class="mt-0.5">
                <x-icon name="close" :size="14" />
              </x-button.ghost>
            </div>
          </fieldset>
        @endforeach

        @include('app.vaults.contacts._life-event-fields', [
          'lifeEventType' => $oldType,
          'fields' => $oldType ? $form->fieldsOf($oldType) : [],
          'vault' => $form->vault(),
          'pieces' => $form->pieces(),
        ])
      </div>

      <div class="flex flex-wrap items-center justify-between gap-3 rounded-b-[7px] border-t border-hairline bg-card px-4 py-3">
        @if ($exitUrl === null)
          <x-button.secondary type="button" x-on:click="cancel($el)">{{ __('Cancel') }}</x-button.secondary>
        @else
          <x-button.secondary :href="$exitUrl">{{ __('Cancel') }}</x-button.secondary>
        @endif

        <x-button x-bind:disabled="! date || (! subject && ! userWasThere)">
          @unless ($form->isEditing())
            <x-slot:icon><x-icon name="plus" :size="16" /></x-slot:icon>
          @endunless
          {{ $form->submitLabel() }}
        </x-button>
      </div>
    </div>
  </x-form>
</div>
