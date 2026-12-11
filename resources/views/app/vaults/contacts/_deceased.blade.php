{{-- The lines of the actions menu that mark a contact as deceased, change the date and remove the status. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Vaults\ContactDeceasedBlock $deceased --}}
@php
  $item = 'flex w-full cursor-pointer items-center gap-2.5 min-h-8 rounded-md px-2.5 text-start font-sans text-base text-ink transition-colors hover:bg-hover focus-ring-inset';
  $dialog = old('deceased_dialog');
  $reminders = ! $deceased->isDeceased() && $deceased->refusal() === null ? $deceased->reminders() : [];
  $base = $deceased->state();
  $state = [
      ...$base,
      'current' => in_array($dialog, ['mark', 'edit'], true)
          ? collect($base['current'])->map(fn (?int $part, string $name) => old($name, $part))->all()
          : $base['current'],
      'choices' => collect($reminders)->mapWithKeys(function (array $reminder): array {
          $default = $reminder['suspendsByDefault'] ? 'suspend' : 'keep';
          $choice = old('reminders.'.$reminder['uuid'], $default);

          return [$reminder['uuid'] => in_array($choice, ['keep', 'suspend'], true) ? $choice : $default];
      })->all(),
      'lifeEvent' => (bool) old('life_event', false),
      'lifeEventType' => old('life_event_type', ''),
      'lifeEventsUrl' => $deceased->lifeEventsUrl(),
      'existingEventPrefix' => \App\Http\Controllers\App\Vaults\ContactDeceasedController::EXISTING_EVENT_PREFIX,
      'remembrance' => (bool) old('remembrance', false),
      'text' => [
          'fourDigits' => __('Enter the year with four digits.'),
          'monthForDay' => __('Choose a month to go with the day.'),
          'yearForMonth' => __('Add a year to go with the month.'),
          'daysInMonth' => collect([28, 29, 30, 31])->mapWithKeys(fn (int $count): array => [$count => trans_choice(':month has :count day.|:month has :count days.', $count, ['month' => ':month'])])->all(),
          'future' => __('The date of death cannot be in the future.'),
          'beforeBirth' => __('The date of death cannot be before the date of birth.'),
          'noDate' => __('No date. :name will be shown as “Deceased”.', ['name' => $deceased->name()]),
          'yearUnknown' => __('year unknown'),
          'age' => __('Age'),
          'remembranceOn' => __('Remind me every year on :date'),
          'remembranceLater' => __('Remind me every year on the anniversary'),
      ],
  ];
  $failed = $errors->any();
@endphp

<hr class="-mx-1 my-1 border-hairline" />

@if (! $deceased->isDeceased())
  @if ($deceased->refusal() !== null)
    <p id="contact-deceased-refusal" class="px-2.5 py-1.5 text-xs text-pretty text-muted">{{ $deceased->refusal() }}</p>

    <button type="button" role="menuitem" aria-disabled="true" aria-describedby="contact-deceased-refusal" class="{{ $item }} cursor-default text-muted hover:bg-transparent">
      {{ __('Mark as deceased') }}
    </button>
  @else
    <x-modal.form
      :title="__('Mark :name as deceased', ['name' => $deceased->name()])"
      :description="__('Nothing about :name is deleted. You decide what happens to their reminders.', ['name' => $deceased->name()])"
      :confirm="__('Mark as deceased')"
      :action="$deceased->url()"
      :open="$failed && $dialog === 'mark'"
      size="large"
      return-focus-to-menu
    >
      <x-slot:trigger>
        <button type="button" role="menuitem" aria-haspopup="dialog" @click="open = true; menuOpen = false" class="{{ $item }}">
          {{ __('Mark as deceased') }}
        </button>
      </x-slot:trigger>

      <div x-data="deceasedDialog(@js($state))" class="flex flex-col gap-6">
        <input type="hidden" name="deceased_dialog" value="mark" />

        <x-error id="contact-deceased-error" :messages="$errors->get('deceased')" />

        @include('app.vaults.contacts._deceased-date', ['deceased' => $deceased, 'prefix' => 'contact-deceased'])

        <x-error id="contact-deceased-reminders-error" :messages="$errors->get('reminders')" role="alert" />

        @if ($reminders !== [])
          <section class="flex flex-col gap-3" aria-labelledby="contact-deceased-reminders">
            <div class="flex flex-wrap items-start justify-between gap-2">
              <div class="flex flex-col gap-1">
                <div class="flex items-center gap-1.5">
                  <h2 id="contact-deceased-reminders" class="text-sm font-semibold text-ink">{{ __('Reminders') }}</h2>
                  <x-help
                    :label="__('Help about reminders of a deceased contact')"
                    :title="__('Which reminders are suspended?')"
                    guide="contacts.deceased#what-happens-to-reminders"
                  >{{ __('Only the birthday reminder is suspended unless you keep it. Every other reminder is kept unless you suspend it, since Monica never guesses what a reminder means. Keep in touch is paused on its own, and comes back if you remove the status.') }}</x-help>
                </div>
                <p class="text-sm text-pretty text-muted">{{ __('Choose what happens to each reminder about :name. Suspended reminders are kept and can be reactivated.', ['name' => $deceased->name()]) }}</p>
              </div>

              <div class="flex gap-2">
                <x-button.secondary type="button" size="small" @click="chooseAll('keep')">{{ __('Keep all') }}</x-button.secondary>
                <x-button.secondary type="button" size="small" @click="chooseAll('suspend')">{{ __('Suspend all') }}</x-button.secondary>
              </div>
            </div>

            <ul class="flex flex-col divide-y divide-hairline rounded-md border border-hairline">
              @foreach ($reminders as $reminder)
                <li class="flex flex-wrap items-center justify-between gap-3 px-3.5 py-3">
                  <div class="flex min-w-0 flex-col gap-0.5">
                    <p class="text-base text-ink">{{ $reminder['title'] }}</p>
                    <p class="text-sm text-muted">{{ $reminder['kind'] }} · {{ $reminder['detail'] }}</p>

                    @if ($reminder['suspendsByDefault'])
                      <p class="text-xs text-pretty text-muted">{{ __('Suspended by default. Keep it to be reminded of their birthday as a remembrance.') }}</p>
                    @endif
                  </div>

                  <fieldset class="flex shrink-0 gap-1 rounded-md border border-hairline-strong p-0.5">
                    <legend class="sr-only">{{ __('What happens to :name', ['name' => $reminder['title']]) }}</legend>

                    @foreach (['keep' => __('Keep'), 'suspend' => __('Suspend')] as $choice => $label)
                      <label class="cursor-pointer rounded-sm px-2.5 py-1 text-sm text-muted has-checked:bg-hover has-checked:font-semibold has-checked:text-ink has-focus-visible:ring-[3px] has-focus-visible:ring-focus-ring/45">
                        <input type="radio" name="reminders[{{ $reminder['uuid'] }}]" value="{{ $choice }}" x-model="choices['{{ $reminder['uuid'] }}']" class="sr-only" />
                        {{ $label }}
                      </label>
                    @endforeach
                  </fieldset>
                </li>
              @endforeach
            </ul>
          </section>
        @endif

        @if ($deceased->rhythmLine() !== null)
          <p class="rounded-md bg-sunken px-3.5 py-3 text-sm text-pretty text-body">{{ $deceased->rhythmLine() }}</p>
        @endif

        <section class="flex flex-col gap-3" aria-labelledby="contact-deceased-life-event">
          <h2 id="contact-deceased-life-event" class="sr-only">{{ __('Life event') }}</h2>
          <x-error id="contact-deceased-life-event-error" :messages="$errors->get('life_event')" role="alert" />

          <label for="contact-deceased-life-event-toggle" class="flex cursor-pointer items-start gap-2.5">
            <input type="checkbox" id="contact-deceased-life-event-toggle" name="life_event" value="1" x-model="lifeEvent" x-bind:disabled="! allowsLifeEvent" aria-describedby="contact-deceased-life-event-help" class="mt-1 size-4 accent-primary" />

            <span class="flex flex-col gap-0.5">
              <span class="text-base text-ink">{{ __('Record the death as a life event') }}</span>
              <span id="contact-deceased-life-event-help" class="text-sm text-muted">
                <span x-show="allowsLifeEvent">{{ __('Optional. Uses the date of death. Last in touch is not changed.') }}</span>
                <span x-show="! allowsLifeEvent">{{ __('Needs at least the year of death, like any life event.') }}</span>
              </span>
            </span>
          </label>

          <fieldset
            x-show="lifeEvent && allowsLifeEvent"
            x-bind:disabled="! (lifeEvent && allowsLifeEvent)"
            x-effect="if (lifeEvent && allowsLifeEvent) loadLifeEvents()"
            class="flex flex-col gap-3 ps-6.5"
          >
            <p x-show="loadingLifeEvents" role="status" class="text-sm text-muted">{{ __('Loading…') }}</p>

            <p x-show="failedToLoadLifeEvents" role="alert" class="text-sm text-error">
              {{ __('The request could not be completed.') }}
              <x-button.secondary type="button" size="small" @click="loadLifeEvents(true)">{{ __('Try again') }}</x-button.secondary>
            </p>

            <x-select id="contact-deceased-life-event-type" name="life_event_type" :label="__('Life event')" x-model="lifeEventType" x-ref="lifeEventChoice" :error="$errors->get('life_event_type')" size="small">
              <option value="">{{ __('Choose') }}</option>
              <optgroup label="{{ __('Life event types') }}">
                @foreach ($deceased->lifeEventTypes() as $type)
                  <option value="{{ $type['uuid'] }}">{{ $type['name'] }}</option>
                @endforeach
                <option value="{{ \App\Http\Controllers\App\Vaults\ContactDeceasedController::NEW_TYPE }}">{{ __('A new type…') }}</option>
              </optgroup>
              <optgroup label="{{ __('Life events') }}" x-bind:disabled="lifeEvents.length === 0">
                <template x-for="event in lifeEvents" :key="event.uuid">
                  <option x-bind:value="existingEventPrefix + event.uuid" x-text="event.name"></option>
                </template>
              </optgroup>
            </x-select>

            <div x-show="lifeEventType === @js(\App\Http\Controllers\App\Vaults\ContactDeceasedController::NEW_TYPE)">
              <x-input id="contact-deceased-life-event-type-name" name="life_event_type_name" :label="__('New type name')" :value="old('life_event_type_name')" :error="$errors->get('life_event_type_name')" size="small" />
            </div>
          </fieldset>
        </section>

        <section class="flex flex-col gap-1" aria-labelledby="contact-deceased-remembrance">
          <h2 id="contact-deceased-remembrance" class="sr-only">{{ __('Remembrance') }}</h2>
          <x-error id="contact-deceased-remembrance-error" :messages="$errors->get('remembrance')" role="alert" />

          <label for="contact-deceased-remembrance-toggle" class="flex cursor-pointer items-start gap-2.5">
            <input type="checkbox" id="contact-deceased-remembrance-toggle" name="remembrance" value="1" x-model="remembrance" x-bind:disabled="! allowsRemembrance" aria-describedby="contact-deceased-remembrance-help" class="mt-1 size-4 accent-primary" />

            <span class="flex flex-col gap-0.5">
              <span class="text-base text-ink" x-text="remembranceLabel"></span>
              <span id="contact-deceased-remembrance-help" class="text-sm text-muted">
                <span x-show="allowsRemembrance">{{ __('A reminder on the anniversary of :name’s death.', ['name' => $deceased->name()]) }}</span>
                <span x-show="! allowsRemembrance">{{ __('Available once you know the day and month.') }}</span>
              </span>
            </span>
          </label>
        </section>

        <p class="text-sm text-pretty text-body">{{ __(':name’s information, relationships and history stay as they are. You can edit the date or remove this status at any time.', ['name' => $deceased->name()]) }}</p>

        <p class="text-xs text-muted">{{ __('All changes are applied together.') }}</p>
      </div>
    </x-modal.form>
  @endif
@else
  @php
    $editState = [...$state, 'choices' => [], 'lifeEvent' => false, 'remembrance' => false];
    $restorable = $deceased->restorable();
  @endphp

  <x-modal.form
    :title="__('Edit death information')"
    :description="__('Change or clear the date of :name’s death.', ['name' => $deceased->name()])"
    :confirm="__('Save changes')"
    method="put"
    :action="$deceased->updateUrl()"
    :open="$failed && $dialog === 'edit'"
    return-focus-to-menu
  >
    <x-slot:trigger>
      <button type="button" role="menuitem" aria-haspopup="dialog" @click="open = true; menuOpen = false" class="{{ $item }}">
        {{ __('Edit death information') }}
      </button>
    </x-slot:trigger>

    <div x-data="deceasedDialog(@js($editState))" class="flex flex-col gap-4">
      <input type="hidden" name="deceased_dialog" value="edit" />

      @include('app.vaults.contacts._deceased-date', ['deceased' => $deceased, 'prefix' => 'contact-death'])

      @if ($deceased->hasActiveRemembrance())
        <p class="text-sm text-pretty text-muted">
          <span x-show="allowsRemembrance">{{ __('The anniversary reminder moves with the date.') }}</span>
          <span x-show="! allowsRemembrance">{{ __('The anniversary reminder needs a day and month. Without them it will not recur.') }}</span>
        </p>
      @endif

      <p class="text-sm text-pretty text-muted">{{ __('A life event already on the timeline keeps its own date. Edit it from the timeline if it should change.') }}</p>
    </div>
  </x-modal.form>

  <x-modal.form
    :title="__('Remove deceased status?')"
    :description="__(':name will be shown as living again. Keep in touch comes back with its previous setting.', ['name' => $deceased->name()])"
    :confirm="__('Remove deceased status')"
    method="delete"
    :action="$deceased->destroyUrl()"
    :open="$failed && $dialog === 'remove'"
    return-focus-to-menu
  >
    <x-slot:trigger>
      <button type="button" role="menuitem" aria-haspopup="dialog" @click="open = true; menuOpen = false" class="{{ $item }}">
        {{ __('Remove deceased status') }}
      </button>
    </x-slot:trigger>

    <input type="hidden" name="deceased_dialog" value="remove" />
    <x-error id="contact-deceased-remove-error" :messages="$errors->all()" role="alert" />

    <fieldset class="flex flex-col gap-2.5">
      <legend class="mb-1 text-sm font-semibold text-ink">{{ __('Reminders suspended when :name was marked as deceased', ['name' => $deceased->name()]) }}</legend>

      @forelse ($restorable as $reminder)
        <x-checkbox :id="'contact-deceased-restore-'.$reminder['uuid']" name="restore[]" :value="$reminder['uuid']" :checked="$dialog !== 'remove' || in_array($reminder['uuid'], (array) old('restore', []), true)">
          {{ __('Reactivate “:name”', ['name' => $reminder['title']]) }}
          <span class="block text-sm text-muted">{{ $reminder['detail'] }}</span>
        </x-checkbox>
      @empty
        <p class="text-sm text-muted">{{ __('None. Every reminder was kept.') }}</p>
      @endforelse

      <p class="text-sm text-pretty text-muted">{{ __('Reminders you suspended for another reason stay suspended.') }}</p>
    </fieldset>

    @if ($deceased->hasActiveRemembrance())
      <x-checkbox id="contact-deceased-suspend-remembrance" name="suspend_remembrance" :checked="$dialog !== 'remove' || (bool) old('suspend_remembrance')">
        {{ __('Suspend the reminder on the anniversary of :name’s death', ['name' => $deceased->name()]) }}
        <span class="block text-sm text-muted">{{ __('It stays in their reminders and can be reactivated.') }}</span>
      </x-checkbox>
    @endif

    <p class="text-sm text-pretty text-muted">{{ __('Life events, relationships and history are not changed.') }}</p>
  </x-modal.form>
@endif
