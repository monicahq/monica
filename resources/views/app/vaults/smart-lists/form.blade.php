{{-- The screen where a smart list is written: its details, the templates it reads and its conditions. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Vaults\SmartListBuilderViewModel $viewModel --}}
@php
  $vault = $viewModel->vault();
  $control = 'h-8 min-w-0 rounded-md border border-hairline-strong bg-input px-2.5 font-sans text-[16px] text-ink transition duration-(--duration-fast) ease-out hover:border-muted-soft focus-ring-field sm:text-sm';
  $builder = [
    'tree' => $viewModel->tree(),
    'catalogue' => $viewModel->catalogue(),
    'scope' => $viewModel->templateIds() === null ? 'all' : 'some',
    'contactChoicesUrl' => route('smartLists.contactChoices.index', $vault),
    'chosenRecordNames' => $viewModel->chosenRecordNames(),
    'hasOldInput' => session()->hasOldInput('definition'),
    'templateIds' => $viewModel->templateIds() ?? [],
    'issues' => $viewModel->issues(),
    'icon' => $viewModel->icon(),
    'colour' => $viewModel->colour(),
    'wordings' => [
      'discardChanges' => __('Leave without saving your changes?'),
      'unavailableRecord' => __('Unavailable record'),
      'conditionAdded' => __('Condition added.'),
      'groupAdded' => __('Group added.'),
      'duplicated' => __('Copied.'),
      'movedUp' => __('Moved up.'),
      'movedDown' => __('Moved down.'),
      'removed' => __('Removed.'),
      'unknownField' => __('A field no template holds any more'),
    ],
  ];
@endphp
<x-shell :title="$viewModel->title()" wide>
  <x-slot:breadcrumb>
    <x-breadcrumb.vault :vault="$vault" :items="[['label' => __('Smart lists'), 'url' => route('smartLists.index', $vault)], ['label' => $viewModel->title()]]" />
  </x-slot:breadcrumb>

  <x-slot:sidebar>
    <x-vault.sidebar :user="$viewModel->user()" :vault="$vault" :current="$viewModel->smartList() === null ? 'smart-lists-new' : 'smart-list-'.$viewModel->smartList()->uuid" />
  </x-slot:sidebar>

  <x-page-header :title="$viewModel->title()" :description="__('Describe who belongs here and the list keeps itself up to date as your contacts change. The preview under the conditions follows every change.')" />

  <div
    x-data="smartListBuilder(@js($builder))"
    data-smart-list-builder
    @smart-list-issues.window="receivePreview($event.detail)"
    @beforeunload.window="guardUnload($event)"
    @turbo:before-visit.document="guardVisit($event)"
    @pageshow.window="submitting = false"
    class="flex flex-col gap-8"
  >
    <p class="sr-only" aria-live="polite" x-text="announcement"></p>

    <x-form id="smart-list-form" x-ref="form" @submit="submitting = true" :method="$viewModel->formMethod()" :action="$viewModel->formAction()" class="flex flex-col gap-8">
      <input type="hidden" name="definition" :value="definition" value="{{ json_encode($viewModel->tree()) }}" />
      <input type="hidden" name="template_scope" :value="scope" value="{{ $builder['scope'] }}" />

      <x-page-section :title="__('Details')">
        <div class="flex flex-wrap items-start gap-x-6 gap-y-4">
          <x-mark-picker
            id="smart-list-mark"
            layout="split"
            :glyphs="$viewModel->icons()"
            :colours="$viewModel->colours()"
            :icon="$viewModel->icon()"
            :colour="$viewModel->colour()"
          />

          <div class="flex min-w-65 flex-1 basis-80 flex-col gap-4.5">
            <x-input
              id="name"
              :value="$viewModel->name()"
              :label="__('Name')"
              :placeholder="__('Friends to call')"
              :error="$errors->get('name')"
              maxlength="255"
              required
            />

            <x-textarea
              id="description"
              :label="__('Description')"
              optional
              :rows="2"
              :value="$viewModel->description()"
              :error="$errors->get('description')"
            />
          </div>
        </div>
      </x-page-section>

      <x-page-section :title="__('Which contacts to look at')">
        <fieldset class="flex flex-col gap-3">
          <legend class="sr-only">{{ __('Which contacts to look at') }}</legend>

          <label class="flex items-start gap-2.5">
            <input type="radio" name="template_scope_choice" value="all" x-model="scope" class="mt-1 focus-ring" />
            <span>
              <span class="block text-base text-ink">{{ __('All templates') }}</span>
              <span class="block text-sm text-muted">{{ __('Everybody in the vault, whatever their template, including templates added later.') }}</span>
            </span>
          </label>

          <label class="flex items-start gap-2.5">
            <input type="radio" name="template_scope_choice" value="some" x-model="scope" class="mt-1 focus-ring" />
            <span>
              <span class="block text-base text-ink">{{ __('Only some templates') }}</span>
              <span class="block text-sm text-muted">{{ __('The field picker then only offers their fields.') }}</span>
            </span>
          </label>

          <div x-show="scope === 'some'" x-cloak class="ms-7 flex flex-col gap-2" role="group" aria-label="{{ __('Choose templates') }}">
            @foreach ($viewModel->templates() as $template)
              <label class="flex items-center gap-2.5 text-base text-ink">
                <input type="checkbox" name="template_ids[]" value="{{ $template['id'] }}" x-model="templateIds" @checked($template['isChosen']) class="focus-ring" />
                <span>{{ $template['name'] }}</span>
                <span class="text-sm text-muted">{{ trans_choice(':count person|:count people', $template['count']) }}</span>
              </label>
            @endforeach
          </div>

          <x-error :messages="$errors->get('template_ids')" />
        </fieldset>
      </x-page-section>

      <x-page-section :title="__('Conditions')" :description="__('Conditions in different rows may be met by different entries of a repeated field, such as two jobs.')">
        <x-slot:help>
          <x-help
            :label="__('Help about conditions')"
            :title="__('What happens when a value is unknown?')"
            guide="contacts.smart-lists#how-conditions-work"
          >{{ __('A condition only matches a value Monica knows, so City is not Montreal leaves out somebody with no city. To find people whose value is missing, use has no known value.') }}</x-help>
        </x-slot:help>
        <ul role="list" class="flex flex-col gap-2">
          <template x-for="row in rows" :key="row.key">
            <li :data-row="row.key" :style="`margin-inline-start: ${row.depth * 1.25}rem`">
              <template x-if="row.type === 'group'">
                <div class="flex flex-wrap items-center gap-2 text-sm text-body">
                  <label :for="`smart-list-match-${row.key}`">{{ __('Match') }}</label>
                  <select :id="`smart-list-match-${row.key}`" x-model="row.node.match" :aria-describedby="issueOf(row.path) ? issueId(row.path) : null" class="{{ $control }}">
                    <option value="all">{{ __('all of these conditions') }}</option>
                    <option value="any">{{ __('any of these conditions') }}</option>
                  </select>

                  <template x-if="row.path.length > 0">
                    <span class="ms-auto flex items-center gap-1">
                      <button type="button" @click="move(row.path, -1, $el)" :disabled="isFirst(row.path)" class="rounded-xs p-1 text-muted hover:text-ink disabled:opacity-40 focus-ring" aria-label="{{ __('Move this group up') }}"><x-icon name="chevron-up" :size="15" /></button>
                      <button type="button" @click="move(row.path, 1, $el)" :disabled="isLast(row.path)" class="rounded-xs p-1 text-muted hover:text-ink disabled:opacity-40 focus-ring" aria-label="{{ __('Move this group down') }}"><x-icon name="chevron-down" :size="15" /></button>
                      <button type="button" @click="duplicate(row.path)" class="rounded-xs p-1 text-muted hover:text-ink focus-ring" aria-label="{{ __('Copy this group') }}"><x-icon name="plus" :size="15" /></button>
                      <button type="button" @click="remove(row.path, $el)" class="rounded-xs p-1 text-muted hover:text-ink focus-ring" aria-label="{{ __('Remove this group') }}"><x-icon name="close" :size="15" /></button>
                    </span>
                  </template>
                </div>
              </template>

              <template x-if="row.type === 'condition'">
                <div class="flex flex-col gap-1.5">
                  <div
                    role="group"
                    :aria-label="@js(__('Condition :number', ['number' => '__n__'])).replace('__n__', row.path.map((index) => index + 1).join('.'))"
                    :aria-describedby="issueOf(row.path) ? issueId(row.path) : null"
                    class="flex flex-wrap items-center gap-2 rounded-md border border-hairline bg-canvas p-2.5"
                  >
                    <select
                      :value="row.node.criterion ?? ''"
                      @change="chooseCriterion(row.node, $event.target.value)"
                      :aria-describedby="issueOf(row.path) ? issueId(row.path) : null"
                      :aria-invalid="issueOf(row.path)?.kind === 'invalid' ? 'true' : null"
                      aria-label="{{ __('What the condition asks about') }}" class="{{ $control }}">
                      <option value="">{{ __('Choose…') }}</option>
                      <template x-for="criterion in catalogue.criteria" :key="criterion.id">
                        <option :value="criterion.id" :selected="row.node.criterion === criterion.id" x-text="criterion.label"></option>
                      </template>
                    </select>

                    <template x-if="row.node.criterion === 'field'">
                      <span class="flex flex-wrap items-center gap-1.5">
                        <template x-for="(identity, index) in row.node.fields" :key="index">
                          <span class="inline-flex items-center gap-1 rounded-sm bg-card px-2 py-0.5 text-sm text-ink">
                            <span x-text="fieldLabel(identity)"></span>
                            <button type="button" @click="removeField(row.node, index)" class="-m-1 rounded-xs p-1 text-muted hover:text-ink focus-ring" :aria-label="@js(__('Remove :field', ['field' => '__f__'])).replace('__f__', fieldLabel(identity))"><x-icon name="close" :size="12" /></button>
                          </span>
                        </template>

                        <span x-data="{ chosen: '' }" class="flex items-center gap-1.5">
                        <select x-model="chosen" :aria-label="row.node.fields.length === 0 ? @js(__('Choose a field')) : @js(__('Add another field of the same kind'))" class="{{ $control }}">
                          <option value="" x-text="row.node.fields.length === 0 ? @js(__('Choose a field…')) : @js(__('Or another field…'))"></option>
                          <template x-for="field in fieldChoices(row.node)" :key="`${field.identity.section}:${field.identity.parent}:${field.identity.key}:${field.identity.type}`">
                            <option
                              :value="`${field.identity.section}:${field.identity.parent ?? ''}:${field.identity.key}:${field.identity.type}`"
                              x-text="`${field.section} › ${field.parent_label === null ? '' : field.parent_label + ' › '}${field.label}${field.historical_only ? ' ' + @js(__('(older versions only)')) : ''}`"
                            ></option>
                          </template>
                        </select>
                        <x-button type="button" variant="secondary" size="small" x-bind:disabled="chosen === ''" @click="addField(row.node, chosen); chosen = ''">{{ __('Add the field') }}</x-button>
                        </span>
                      </span>
                    </template>

                    <template x-if="operators(row.node).length > 0">
                      <select :value="row.node.operator ?? ''" @change="chooseOperator(row.node, $event.target.value)" aria-label="{{ __('How to compare') }}" class="{{ $control }}">
                        <option value="">{{ __('Choose…') }}</option>
                        <template x-for="operator in operators(row.node)" :key="operator.id">
                          <option :value="operator.id" :selected="row.node.operator === operator.id" x-text="operator.label"></option>
                        </template>
                      </select>
                    </template>

                    <template x-if="asksForAddressPart(row.node)">
                      <select x-model="row.node.parameters.part" aria-label="{{ __('Which part of the address') }}" class="{{ $control }}">
                        <option value="">{{ __('Choose…') }}</option>
                        @foreach ($viewModel->addressParts() as $part => $partName)
                          <option value="{{ $part }}">{{ $partName }}</option>
                        @endforeach
                      </select>
                    </template>

                    <template x-if="row.node.criterion === 'relationship' && row.node.operator !== null">
                      <span class="flex flex-wrap items-center gap-1.5">
                        <select x-model="row.node.parameters.type" aria-label="{{ __('Relationship type') }}" class="{{ $control }}">
                          <option value="">{{ __('Any type') }}</option>
                          <template x-for="type in catalogue.domains.relationship_types" :key="type.id">
                            <option :value="type.id" :selected="row.node.parameters.type === type.id" x-text="type.name"></option>
                          </template>
                        </select>

                        <template x-if="! isSymmetric(row.node)">
                          <select x-model="row.node.parameters.role" aria-label="{{ __('Which way round') }}" class="{{ $control }}">
                            <option value="">{{ __('Either way round') }}</option>
                            <option value="a">{{ __('Holding the first role') }}</option>
                            <option value="b">{{ __('Holding the second role') }}</option>
                          </select>
                        </template>

                        <div @record-chosen.stop="chooseRecord(row.node, $event.detail, true)">
                          @include('app.vaults.smart-lists._record-picker', [
                            'projection' => 'recordPickerOptions(row, true)',
                            'label' => __('With whom'),
                            'placeholder' => __('With anybody'),
                          ])
                        </div>

                        <select x-model="row.node.parameters.status" aria-label="{{ __('Status') }}" class="{{ $control }}">
                          <option value="">{{ __('Current or ended') }}</option>
                          <template x-for="status in catalogue.domains.relationship_statuses" :key="status.id">
                            <option :value="status.id" :selected="row.node.parameters.status === status.id" x-text="status.name"></option>
                          </template>
                        </select>
                      </span>
                    </template>

                    <template x-if="row.node.criterion === 'life_event' && row.node.operator !== null">
                      <span class="flex flex-wrap items-center gap-1.5 text-sm text-body">
                        <select x-model="row.node.parameters.type" aria-label="{{ __('Life event type') }}" class="{{ $control }}">
                          <option value="">{{ __('Any type') }}</option>
                          <template x-for="type in catalogue.domains.life_event_types" :key="type.id">
                            <option :value="type.id" :selected="row.node.parameters.type === type.id" x-text="type.name"></option>
                          </template>
                        </select>

                        <select x-model="row.node.parameters.category" aria-label="{{ __('Life event category') }}" class="{{ $control }}">
                          <option value="">{{ __('Any category') }}</option>
                          <template x-for="category in catalogue.domains.life_event_categories" :key="category.id">
                            <option :value="category.id" :selected="row.node.parameters.category === category.id" x-text="category.name"></option>
                          </template>
                        </select>

                        <input type="date" x-model="row.node.parameters.from" aria-label="{{ __('From') }}" class="{{ $control }}" />
                        <input type="date" x-model="row.node.parameters.to" aria-label="{{ __('To') }}" class="{{ $control }}" />
                      </span>
                    </template>

                    <template x-if="valueKind(row.node) === 'text'">
                      <input type="text" x-model="row.node.value" maxlength="255" aria-label="{{ __('Value') }}" class="{{ $control }} w-48" />
                    </template>

                    <template x-if="valueKind(row.node) === 'number'">
                      <input type="number" step="any" x-model.number="row.node.value" aria-label="{{ __('Value') }}" class="{{ $control }} w-28" />
                    </template>

                    <template x-if="valueKind(row.node) === 'number_range'">
                      <span class="flex items-center gap-1.5 text-sm text-body">
                        <input type="number" step="any" x-model.number="row.node.value[0]" aria-label="{{ __('From') }}" class="{{ $control }} w-24" />
                        <span aria-hidden="true">{{ __('and') }}</span>
                        <input type="number" step="any" x-model.number="row.node.value[1]" aria-label="{{ __('To') }}" class="{{ $control }} w-24" />
                      </span>
                    </template>

                    <template x-if="valueKind(row.node) === 'date'">
                      <input type="date" x-model="row.node.value" aria-label="{{ __('Date') }}" class="{{ $control }}" />
                    </template>

                    <template x-if="valueKind(row.node) === 'date_range'">
                      <span class="flex items-center gap-1.5 text-sm text-body">
                        <input type="date" x-model="row.node.value[0]" aria-label="{{ __('From') }}" class="{{ $control }}" />
                        <span aria-hidden="true">{{ __('and') }}</span>
                        <input type="date" x-model="row.node.value[1]" aria-label="{{ __('To') }}" class="{{ $control }}" />
                      </span>
                    </template>

                    <template x-if="valueKind(row.node) === 'month'">
                      <select x-model.number="row.node.value" aria-label="{{ __('Month') }}" class="{{ $control }}">
                        <option value="">{{ __('Choose…') }}</option>
                        @foreach ($viewModel->months() as $month)
                          <option value="{{ $month['id'] }}">{{ $month['name'] }}</option>
                        @endforeach
                      </select>
                    </template>

                    <template x-if="valueKind(row.node) === 'duration'">
                      <span class="flex items-center gap-1.5">
                        <input type="number" min="1" max="1000" x-model.number="row.node.value.amount" aria-label="{{ __('How many') }}" class="{{ $control }} w-20" />
                        <select x-model="row.node.value.unit" aria-label="{{ __('Unit') }}" class="{{ $control }}">
                          <option value="days">{{ __('days') }}</option>
                          <option value="weeks">{{ __('weeks') }}</option>
                          <option value="months">{{ __('months') }}</option>
                          <option value="years">{{ __('years') }}</option>
                        </select>
                      </span>
                    </template>

                    <template x-if="valueKind(row.node) === 'record' && relationChoicesUrl(row.node)">
                      <div @record-chosen.stop="chooseRecord(row.node, $event.detail)">
                        @include('app.vaults.smart-lists._record-picker', [
                          'projection' => 'recordPickerOptions(row)',
                          'label' => __('Value'),
                          'placeholder' => __('Type a name'),
                        ])
                      </div>
                    </template>

                    <template x-if="valueKind(row.node) === 'item'">
                      <select x-model="row.node.value" aria-label="{{ __('Value') }}" class="{{ $control }}">
                        <option value="">{{ __('Choose…') }}</option>
                        <template x-for="choice in choices(row.node)" :key="choice.id">
                          <option :value="choice.id" :selected="String(row.node.value) === String(choice.id)" x-text="choice.name"></option>
                        </template>
                      </select>
                    </template>

                    <template x-if="valueKind(row.node) === 'items'">
                      <span role="group" aria-label="{{ __('Values') }}" class="flex flex-wrap items-center gap-x-3 gap-y-1">
                        <template x-for="choice in choices(row.node)" :key="choice.id">
                          <label class="flex items-center gap-1.5 text-sm text-ink">
                            <input type="checkbox" :checked="hasItem(row.node, choice.id)" @change="toggleItem(row.node, choice.id)" class="focus-ring" />
                            <span x-text="choice.name"></span>
                          </label>
                        </template>
                      </span>
                    </template>

                    <span class="ms-auto flex items-center gap-1">
                      <button type="button" @click="move(row.path, -1, $el)" :disabled="isFirst(row.path)" class="rounded-xs p-1 text-muted hover:text-ink disabled:opacity-40 focus-ring" aria-label="{{ __('Move this condition up') }}"><x-icon name="chevron-up" :size="15" /></button>
                      <button type="button" @click="move(row.path, 1, $el)" :disabled="isLast(row.path)" class="rounded-xs p-1 text-muted hover:text-ink disabled:opacity-40 focus-ring" aria-label="{{ __('Move this condition down') }}"><x-icon name="chevron-down" :size="15" /></button>
                      <button type="button" @click="duplicate(row.path)" class="rounded-xs p-1 text-muted hover:text-ink focus-ring" aria-label="{{ __('Copy this condition') }}"><x-icon name="plus" :size="15" /></button>
                      <button type="button" @click="remove(row.path, $el)" class="rounded-xs p-1 text-muted hover:text-ink focus-ring" aria-label="{{ __('Remove this condition') }}"><x-icon name="close" :size="15" /></button>
                    </span>
                  </div>

                  <p
                    x-show="issueOf(row.path) !== null"
                    :id="issueId(row.path)"
                    :class="issueOf(row.path)?.kind === 'invalid' ? 'text-error' : 'text-muted'"
                    class="flex items-center gap-1 text-xs"
                  >
                    <span x-show="issueOf(row.path)?.kind === 'invalid'" class="flex"><x-icon name="warning" :size="12" :label="__('Needs correcting')" /></span>
                    <span x-text="issueOf(row.path)?.reason"></span>
                  </p>

                  <p x-show="isNegative(row.node)" class="text-xs text-muted">{{ __('With several fields, a negative comparison matches when any one of them does not match. To ask that none match, give each field its own condition in a group matching all.') }}</p>
                </div>
              </template>

              <template x-if="row.type === 'end'">
                <div class="flex flex-col gap-1.5">
                  <p x-show="issueOf(row.path) !== null" :id="issueId(row.path)" :class="issueOf(row.path)?.kind === 'invalid' ? 'text-error' : 'text-muted'" class="text-xs" x-text="issueOf(row.path)?.reason"></p>

                  <span class="flex flex-wrap items-center gap-2">
                    <x-button type="button" variant="secondary" size="small" @click="addCondition(row.path, $el)">{{ __('Add a condition') }}</x-button>
                    <template x-if="canAddGroup(row)">
                      <x-button type="button" variant="ghost" size="small" @click="addGroup(row.path, $el)">{{ __('Add a group') }}</x-button>
                    </template>
                  </span>
                </div>
              </template>
            </li>
          </template>
        </ul>

        <x-error :messages="$errors->get('definition')" />
      </x-page-section>

      <div class="flex flex-wrap items-center justify-end gap-2.5 border-t border-hairline pt-5">
        <x-button.secondary :href="$viewModel->cancelUrl()" data-turbo="true">{{ __('Cancel') }}</x-button.secondary>
        <x-button>{{ __('Save the smart list') }}</x-button>
      </div>
    </x-form>

    <x-form method="query" :action="$viewModel->previewUrl()" x-ref="preview" class="hidden" aria-hidden="true">
      <input type="hidden" name="definition" :value="definition" />
      <input type="hidden" name="template_scope" :value="scope" />
      <template x-for="id in templateIds" :key="id">
        <input type="hidden" name="template_ids[]" :value="id" />
      </template>
    </x-form>

    <x-page-section :title="__('Preview')">
      <p x-show="updating" x-cloak class="text-sm text-muted">{{ __('Updating the preview. What shows below may be out of date.') }}</p>

      <p x-show="previewFailed" x-cloak role="status" class="text-sm text-error">{{ __('The preview could not be updated. What shows below may be out of date.') }}</p>

      @include('app.vaults.smart-lists._preview', ['viewModel' => $viewModel])
    </x-page-section>
  </div>
</x-shell>
