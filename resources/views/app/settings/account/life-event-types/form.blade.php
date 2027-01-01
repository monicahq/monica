{{-- The form that adds a nature a life event can be recorded as, and the same form that changes one. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Settings\Account\LifeEventTypes\LifeEventTypeFormViewModel $viewModel --}}
@php
  $blocks = $viewModel->blocks();
  $families = $viewModel->fieldTypeFamilies();
  $marks = $viewModel->fieldTypeMarks();
  $settingsByType = $viewModel->settingsByFieldType();
  $choiceTypes = $viewModel->typesOfferingChoices();
  $editor = ['families' => $families, 'marks' => $marks, 'settingsByType' => $settingsByType, 'choiceTypes' => $choiceTypes];
  $blank = ['reference' => '__ref__', 'key' => null, 'group' => '', 'label' => '', 'type' => 'text', 'isRequired' => false, 'helpText' => '', 'settings' => [], 'choices' => []];
@endphp
<x-settings.page
  :title="$viewModel->title()"
  :user="$viewModel->user()"
  current="life-event-types"
  :back-href="$viewModel->backUrl()"
  :back-label="__('Back to life event types')"
>
  <x-slot:footer>
    <div class="flex w-full flex-wrap items-center justify-end gap-3">
      <x-button.secondary :href="$viewModel->backUrl()" data-turbo="true">{{ __('Cancel') }}</x-button.secondary>

      <x-button type="submit" form="life-event-type-form">{{ $viewModel->submitLabel() }}</x-button>
    </div>
  </x-slot:footer>

  <header class="flex flex-col gap-2">
    <div class="flex flex-wrap items-center gap-x-4 gap-y-3">
      <h1 class="text-page-title text-ink">{{ $viewModel->title() }}</h1>

      @if ($viewModel->isSystem())
        <x-badge tone="info">{{ __('Supplied') }}</x-badge>
      @endif

      {{-- Outside the form, so it names the form it belongs to, the way the footer's submit button does. --}}
      <div
        x-data="{ active: @js($viewModel->isActive()) }"
        class="flex shrink-0 items-center gap-2.5 sm:ms-auto"
      >
        <input type="hidden" name="is_active" value="0" form="life-event-type-form" />

        <label for="is_active" class="flex cursor-pointer items-center">
          <x-switch
            id="is_active"
            form="life-event-type-form"
            :checked="$viewModel->isActive()"
            :aria-label="__('Offered when recording')"
            :title="$viewModel->availabilityHelp()"
            aria-describedby="life-event-type-availability"
            x-model="active"
          />
        </label>

        <span
          class="text-sm font-medium text-ink"
          x-text="active ? @js(__('Offered when recording')) : @js(__('Not offered when recording'))"
        >{{ $viewModel->isActive() ? __('Offered when recording') : __('Not offered when recording') }}</span>
      </div>
    </div>

    <p class="max-w-reading text-base text-pretty text-body">{{ $viewModel->description() }}</p>

    <p id="life-event-type-availability" class="sr-only">{{ $viewModel->availabilityHelp() }}</p>
  </header>

  <div x-data="{ icon: @js($viewModel->icon()), colour: @js($viewModel->colour()), open: false, typed: @js($viewModel->name()) }">
  <x-form
    id="life-event-type-form"
    :method="$viewModel->method()"
    :action="$viewModel->action()"
    class="flex flex-col gap-8"
  >
    {{-- No panel here, as the design has none: x-panel is overflow-hidden and would clip the two pickers. --}}
    <x-page-section :title="__('Name and category')">
        <div class="flex flex-wrap items-start gap-x-6 gap-y-4">
          <x-mark-picker
            id="life-event-type-mark"
            layout="split"
            :glyphs="$viewModel->glyphs()"
            :colours="$viewModel->colours()"
            :icon="$viewModel->icon()"
            :colour="$viewModel->colour()"
          />

          <div class="flex min-w-65 flex-1 basis-80 flex-col gap-4.5">
          <div class="grid gap-4.5 sm:grid-cols-2">
            <x-input
              id="name"
              :value="$viewModel->name()"
              :label="__('Name')"
              :placeholder="__('Coffee')"
              :error="$errors->get('name')"
              maxlength="255"
              required
              x-model="typed"
            />

            <x-select
              id="life_event_category_id"
              :label="__('Category')"
              :error="$errors->get('life_event_category_id')"
              required
            >
              @foreach ($viewModel->categories() as $option)
                <option value="{{ $option['id'] }}" @selected($option['id'] === $viewModel->categoryId())>{{ $option['label'] }}</option>
              @endforeach
            </x-select>
          </div>

          <x-input
            id="description"
            :value="$viewModel->descriptionValue()"
            :label="__('Description')"
            :optional="true"
            :placeholder="__('A short coffee, in person')"
            :help="__('Shown under the name when two types could be confused.')"
            :error="$errors->get('description')"
            maxlength="255"
          />
          </div>
        </div>
    </x-page-section>

    <x-page-section :title="__('Interaction')">
      <x-slot:help>
        <x-help
          :label="__('Help about Last in touch')"
          :title="__('What is Last in touch?')"
          guide="customise.life-event-types#last-in-touch"
        >{{ __('Every contact page shows Last in touch: the last time you saw or spoke to that person. Monica takes it from the life events you record with them where “I was there” is on. This switch only decides whether it starts on.') }}</x-help>
      </x-slot:help>

      <div class="flex max-w-130 flex-col gap-0.5">
        <input type="hidden" name="updates_last_in_touch" value="0" />

        <label for="updates_last_in_touch" class="flex cursor-pointer items-center gap-3.5">
          <x-switch
            id="updates_last_in_touch"
            :checked="$viewModel->updatesLastInTouch()"
            aria-describedby="updates-last-in-touch-help"
          />

          <span class="text-base font-semibold text-ink">{{ __('“I was there” starts on') }}</span>
        </label>

        <p id="updates-last-in-touch-help" class="ps-13.5 text-sm text-pretty text-muted">{{ __('When you record this life event, “I was there” is already on, so its date becomes Last in touch for the people in it. You can still turn it off each time.') }}</p>
      </div>

      <div class="mt-5 max-w-130">
        <x-select
          id="is_in_person"
          name="is_in_person"
          :label="__('Does this usually happen in person?')"
          :help="__('You can change this when recording an event.')"
        >
          @foreach ($viewModel->inPersonChoices() as $value => $label)
            <option value="{{ $value }}" @selected($viewModel->inPersonChoice() === $value)>{{ $label }}</option>
          @endforeach
        </x-select>
      </div>
    </x-page-section>

    {{-- The component sits on the section so that "Add a group", which the heading row holds, is inside the editor. --}}
    <x-page-section :title="__('Fields')" x-data="lifeEventTypeFields" data-field-editor>
      <x-slot:actions>
        <x-button.secondary type="button" size="small" @click="addBlock($el)">
          <x-icon name="layers" :size="15" :stroke-width="1.6" />

          {{ __('Add a block') }}
        </x-button.secondary>
      </x-slot:actions>

      <div class="flex flex-col gap-3">
        <x-error :messages="$errors->get('groups.*.name')" />
        <x-error :messages="$errors->get('fields.*.label')" />
        <x-error :messages="$errors->get('fields.*.type')" />

        <output x-text="announcement" aria-live="polite" class="sr-only"></output>

        <div data-blocks class="flex flex-col gap-3">
          @foreach ($blocks as $block)
            @include('app.settings.account.life-event-types._block', array_merge($editor, ['block' => $block]))
          @endforeach
        </div>

        <template data-block-template>
          @include('app.settings.account.life-event-types._block', array_merge($editor, [
            'block' => ['reference' => '__ref__', 'placementId' => null, 'name' => '', 'isGroup' => true, 'fields' => []],
          ]))
        </template>

        <template data-field-template>
          @include('app.settings.account.life-event-types._field', array_merge($editor, ['field' => $blank]))
        </template>

        <template data-choice-template>
          @include('app.settings.account.life-event-types._choice', ['reference' => '__ref__', 'choice' => ''])
        </template>

        {{-- A row is drawn with the icon and the settings of its own kind only. Those of another kind are copied from here the first time it is picked. --}}
        @foreach ($marks as $kind => $mark)
          <template data-mark-template="{{ $kind }}">
            <span data-kind="{{ $kind }}" x-show="type === @js($kind)" class="flex">
              <x-icon :name="$mark" :size="15" :stroke-width="1.5" />
            </span>
          </template>
        @endforeach

        @foreach ($settingsByType as $kind => $settings)
          @continue($settings === [])

          <template data-settings-template="{{ $kind }}">
            @include('app.settings.account.life-event-types._settings', [
              'reference' => '__ref__',
              'kind' => $kind,
              'settings' => $settings,
              'values' => [],
              'chosen' => true,
            ])
          </template>
        @endforeach
      </div>
    </x-page-section>

  </x-form>
  </div>

  @if ($viewModel->isEdit())
    <x-page-section :title="__('Removing this type')">
      @if ($viewModel->canDelete())
        <x-delete-section :title="__('Delete this type')">
          <p>{{ __('No life event is recorded with this type, so it can be deleted for good.') }}</p>

          <x-slot:trigger>
            <x-delete-action
              :title="__('Delete “:name”?', ['name' => $viewModel->title()])"
              :confirm="__('Delete the type')"
              :action="$viewModel->deleteAction()"
              :label="__('Delete this type')"
              variant="danger"
            >
              <p>{{ __('No life event is recorded with this type, so nothing you have written will change.') }}</p>
            </x-delete-action>
          </x-slot:trigger>
        </x-delete-section>
      @else
        {{-- The control stays and says why it refuses. --}}
        <x-delete-section :title="__('Delete this type')">
          <p id="life-event-type-delete-reason">{{ $viewModel->deleteRefusal() }}</p>

          <x-slot:trigger>
            <x-button.danger type="button" aria-disabled="true" aria-describedby="life-event-type-delete-reason">
              {{ __('Delete this type') }}
            </x-button.danger>
          </x-slot:trigger>
        </x-delete-section>
      @endif
    </x-page-section>
  @endif
</x-settings.page>
