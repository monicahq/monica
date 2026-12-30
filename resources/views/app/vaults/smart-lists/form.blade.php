{{-- The screen where a smart list is written: its details, the templates it reads and its conditions. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Vaults\SmartListBuilderViewModel $viewModel --}}
@php
  $vault = $viewModel->vault();
  $control = 'h-9 min-w-0 rounded-md border border-hairline-strong bg-input px-3 font-sans text-[16px] text-ink transition duration-(--duration-fast) ease-out hover:border-muted-soft focus-ring-field sm:text-base';
  $select = 'h-9 w-full min-w-0 appearance-none rounded-md border border-hairline-strong bg-input ps-3 pe-8.5 font-sans text-[16px] text-ink transition duration-(--duration-fast) ease-out hover:border-muted-soft focus-ring-field sm:text-base aria-[invalid=true]:border-error';
  $chevron = 'pointer-events-none absolute top-1/2 end-3 -translate-y-1/2 text-muted';
  $rowButton = 'flex size-8 shrink-0 cursor-pointer items-center justify-center rounded-md text-body transition-colors duration-(--duration-fast) ease-out hover:bg-hover hover:text-ink disabled:pointer-events-none disabled:opacity-50 focus-ring';
  $segment = 'h-6.5 cursor-pointer rounded-xs px-2.5 font-sans text-[13px] font-medium transition-colors duration-(--duration-fast) ease-out focus-ring';
  $colourNames = collect($viewModel->colours())->mapWithKeys(fn (array $option): array => [$option['value'] => $option['label']])->all();
  $builder = [
    'tree' => $viewModel->tree(),
    'catalogue' => $viewModel->catalogue(),
    'scope' => $viewModel->templateIds() === null ? 'all' : 'some',
    'contactChoicesUrl' => route('smartLists.contactChoices.index', $vault),
    'chosenRecordNames' => $viewModel->chosenRecordNames(),
    'hasOldInput' => session()->hasOldInput('definition'),
    'refused' => $errors->has('definition'),
    'templateIds' => $viewModel->templateIds() ?? [],
    'issues' => $viewModel->issues(),
    'name' => $viewModel->name(),
    'icon' => $viewModel->icon(),
    'colour' => $viewModel->colour(),
    'reach' => $viewModel->reachLine(),
    'wordings' => [
      'discardChanges' => __('Leave without saving your changes?'),
      'unavailableRecord' => __('Unavailable record'),
      'conditionAdded' => __('Condition added.'),
      'groupAdded' => __('Group added.'),
      'movedUp' => __('Moved up.'),
      'movedDown' => __('Moved down.'),
      'removed' => __('Removed.'),
      'unknownField' => __('A field no template holds any more'),
      'where' => __('Where'),
      'and' => __('and'),
      'or' => __('or'),
      'nameFirst' => __('Give the list a name to save it.'),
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

  <div
    x-data="smartListBuilder(@js($builder))"
    data-smart-list-builder
    @smart-list-issues.window="receivePreview($event.detail)"
    @beforeunload.window="guardUnload($event)"
    @turbo:before-visit.document="guardVisit($event)"
    @pageshow.window="submitting = false"
    class="mx-auto flex w-full max-w-310 flex-col gap-8 pt-2"
  >
    <p class="sr-only" aria-live="polite" x-text="announcement"></p>

    <header class="flex items-center gap-4.5">
      <span
        class="flex size-13 shrink-0 items-center justify-center rounded-lg text-white transition-colors duration-(--duration-slow) ease-out"
        style="background-color: {{ $viewModel->colour() }}"
        :style="`background-color: ${colour}`"
        aria-hidden="true"
      >
        @foreach ($viewModel->icons() as $glyph)
          <span x-show="icon === @js($glyph)" @if ($viewModel->icon() !== $glyph) style="display: none" @endif class="flex">
            <x-icon :name="$glyph" :size="26" :stroke-width="1.5" />
          </span>
        @endforeach
      </span>

      <div class="flex min-w-0 flex-col gap-1">
        <div class="flex items-center gap-2">
          <h1 class="text-page-title text-balance text-ink" x-text="name.trim() || @js($viewModel->title())">{{ $viewModel->name() !== '' ? $viewModel->name() : $viewModel->title() }}</h1>
          <x-help
            :label="__('Help about smart lists')"
            :title="__('What is a smart list?')"
            guide="contacts.smart-lists"
          >{{ __("A smart list automatically gathers people based on conditions you choose. Unlike a regular group, you don't need to add or remove anyone manually.") }}</x-help>
        </div>
        <p class="max-w-[68ch] text-base text-pretty text-body">{{ __('Create a list of people based on conditions you choose. Monica automatically adds or removes people as they match or stop matching those conditions.') }}</p>
      </div>
    </header>

    <div class="flex flex-wrap items-start gap-7">
      <x-form id="smart-list-form" x-ref="form" @submit="submitting = true" :method="$viewModel->formMethod()" :action="$viewModel->formAction()" class="flex min-w-0 flex-[999_1_560px] flex-col gap-5">
        <input type="hidden" name="definition" :value="definition" value="{{ json_encode($viewModel->tree()) }}" />
        <input type="hidden" name="template_scope" :value="scope" value="{{ $builder['scope'] }}" />
        <input type="hidden" name="icon" :value="icon" value="{{ $viewModel->icon() }}" />
        <input type="hidden" name="colour" :value="colour" value="{{ $viewModel->colour() }}" />

        <x-panel flush>
          <div class="flex min-h-12 items-center gap-3 border-b border-hairline px-4 py-3.5">
            <span class="flex size-7 shrink-0 items-center justify-center rounded-md border border-hairline bg-card text-body" aria-hidden="true">
              <x-icon name="tag" :size="15" :stroke-width="1.5" />
            </span>

            <div class="min-w-0">
              <h2 class="text-card-title text-ink">{{ __('Details') }}</h2>
            </div>
          </div>

          <div class="flex flex-col gap-5 p-5">
            <x-input
              id="name"
              :value="$viewModel->name()"
              :label="__('Name')"
              :placeholder="__('Friends to call')"
              :error="$errors->get('name')"
              x-model="name"
              maxlength="255"
              required
            />

            <div class="flex flex-wrap gap-x-8 gap-y-5">
              <div class="flex flex-col gap-1.5">
                <span class="text-label text-ink">{{ __('Icon') }}</span>

                <div role="group" aria-label="{{ __('Icon') }}" class="flex flex-wrap gap-1.5">
                  @foreach ($viewModel->icons() as $glyph)
                    <button
                      type="button"
                      aria-label="{{ $glyph }}"
                      aria-pressed="{{ $viewModel->icon() === $glyph ? 'true' : 'false' }}"
                      :aria-pressed="icon === @js($glyph) ? 'true' : 'false'"
                      @click="icon = @js($glyph)"
                      class="flex size-8.5 cursor-pointer items-center justify-center rounded-md border border-hairline bg-canvas text-body transition-colors duration-(--duration-fast) aria-pressed:border-ink aria-pressed:bg-hover aria-pressed:text-ink focus-ring"
                    >
                      <x-icon :name="$glyph" :size="16" :stroke-width="1.5" />
                    </button>
                  @endforeach
                </div>
              </div>

              <div class="flex flex-col gap-1.5">
                <span class="flex items-baseline gap-1.5 text-label text-ink">
                  {{ __('Colour') }}
                  <span class="font-normal text-muted" x-text="@js($colourNames)[colour] ?? ''">{{ $colourNames[$viewModel->colour()] ?? '' }}</span>
                </span>

                <div role="group" aria-label="{{ __('Colour') }}" class="flex flex-wrap gap-2 pt-0.75">
                  @foreach ($viewModel->colours() as $option)
                    <button
                      type="button"
                      aria-label="{{ $option['label'] }}"
                      aria-pressed="{{ $viewModel->colour() === $option['value'] ? 'true' : 'false' }}"
                      :aria-pressed="colour === @js($option['value']) ? 'true' : 'false'"
                      @click="colour = @js($option['value'])"
                      class="size-7 cursor-pointer rounded-md border-2 border-transparent aria-pressed:border-ink aria-pressed:shadow-[inset_0_0_0_2px_var(--color-canvas)] focus-ring"
                      style="background-color: {{ $option['swatch'] }}"
                    ></button>
                  @endforeach
                </div>
              </div>
            </div>

            <x-textarea
              id="description"
              :label="__('Description')"
              optional
              :rows="2"
              :placeholder="__('People I want to hear from more than once a season.')"
              :value="$viewModel->description()"
              :error="$errors->get('description')"
            />
          </div>
        </x-panel>

        <x-panel flush>
          <div class="flex min-h-12 items-center gap-3 border-b border-hairline px-4 py-3.5">
            <span class="flex size-7 shrink-0 items-center justify-center rounded-md border border-hairline bg-card text-body" aria-hidden="true">
              <x-icon name="people" :size="15" :stroke-width="1.5" />
            </span>

            <div class="min-w-0">
              <h2 class="text-card-title text-ink">{{ __('Which contacts to look at') }}</h2>
            </div>
          </div>

          <fieldset class="flex flex-col gap-3.5 p-5">
            <legend class="sr-only">{{ __('Which contacts to look at') }}</legend>

            <div class="grid grid-cols-[repeat(auto-fit,minmax(240px,1fr))] gap-2.5">
              @foreach (['all' => [__('All templates'), __('Everybody in the vault, whatever their template, including templates added later.')], 'some' => [__('Only some templates'), __('The field picker then only offers their fields.')]] as $choice => [$choiceTitle, $choiceDescription])
                <label class="flex w-full cursor-pointer items-start gap-2.75 rounded-md border border-hairline bg-canvas p-3.5 text-start text-base text-ink transition-colors duration-(--duration-fast) ease-out hover:bg-hover has-checked:border-hairline-strong has-checked:bg-hover has-focus-visible:ring-[3px] has-focus-visible:ring-focus-ring/45">
                  <input type="radio" name="template_scope_choice" value="{{ $choice }}" x-model="scope" @checked($builder['scope'] === $choice) class="peer sr-only" />

                  <span aria-hidden="true" class="mt-0.5 flex size-4 shrink-0 items-center justify-center rounded-full border-[1.5px] border-hairline-strong bg-canvas text-transparent transition-colors duration-(--duration-fast) ease-out peer-checked:border-ink peer-checked:bg-ink peer-checked:text-page">
                    <span class="size-1.5 rounded-full bg-current"></span>
                  </span>

                  <span class="flex flex-col gap-0.5">
                    <span class="font-semibold text-ink">{{ $choiceTitle }}</span>
                    <span class="text-sm text-pretty text-muted">{{ $choiceDescription }}</span>
                  </span>
                </label>
              @endforeach
            </div>

            <div x-show="scope === 'some'" @if ($builder['scope'] !== 'some') style="display: none" @endif class="flex flex-col gap-2">
              <span id="smart-list-templates" class="text-label text-ink">{{ __('Templates') }}</span>

              <div role="group" aria-labelledby="smart-list-templates" class="flex flex-wrap gap-2">
                <template x-for="id in missingTemplateIds" :key="id">
                  <button type="button" class="flex items-center gap-1 text-sm text-error focus-ring" @click="toggleTemplate(id)">
                    {{ __('Deleted') }} (<span x-text="id.slice(0, 8)"></span>)
                    <span class="underline">{{ __('Remove') }}</span>
                  </button>
                </template>

                @foreach ($viewModel->templates() as $template)
                  <x-chip
                    :selected="$template['isChosen']"
                    :count="$template['count']"
                    x-bind:aria-pressed="templateIds.includes('{{ $template['id'] }}') ? 'true' : 'false'"
                    @click="toggleTemplate('{{ $template['id'] }}')"
                  >
                    <span x-show="templateIds.includes('{{ $template['id'] }}')" @if (! $template['isChosen']) style="display: none" @endif class="flex">
                      <x-icon name="check" :size="14" :stroke-width="1.6" />
                    </span>

                    {{ $template['name'] }}
                  </x-chip>
                @endforeach
              </div>

              <template x-if="scope === 'some'">
                <span>
                  <template x-for="id in templateIds" :key="id">
                    <input type="hidden" name="template_ids[]" :value="id" />
                  </template>
                </span>
              </template>
            </div>

            <x-error :messages="$errors->get('template_ids')" />
          </fieldset>
        </x-panel>

        <x-panel flush>
          <div class="flex min-h-12 items-center gap-3 border-b border-hairline px-4 py-3.5">
            <span class="flex size-7 shrink-0 items-center justify-center rounded-md border border-hairline bg-card text-body" aria-hidden="true">
              <x-icon name="layers" :size="15" :stroke-width="1.5" />
            </span>

            <div class="min-w-0 flex-1">
              <h2 class="text-card-title text-ink">{{ __('Conditions') }}</h2>
              <p class="text-sm text-pretty text-muted">{{ __('Conditions in different rows may be met by different entries of a repeated field, such as two jobs.') }}</p>
            </div>

            <x-help
              :label="__('Help about conditions')"
              :title="__('What happens when a value is unknown?')"
              guide="contacts.smart-lists#how-conditions-work"
            >{{ __('A condition only matches a value Monica knows, so City is not Montreal leaves out somebody with no city. To find people whose value is missing, use has no known value.') }}</x-help>
          </div>

          <div class="flex flex-col gap-4 p-5">
            <div role="group" aria-label="{{ __('Include people who match') }}" class="flex flex-wrap items-center gap-2.5 text-base text-body">
              <span aria-hidden="true">{{ __('Include people who match') }}</span>

              <span class="inline-flex gap-0.5 rounded-md border border-hairline bg-card p-0.75">
                @foreach (['all' => __('all'), 'any' => __('any')] as $match => $matchLabel)
                  <button
                    type="button"
                    :aria-pressed="tree.match === @js($match) ? 'true' : 'false'"
                    @click="tree.match = @js($match)"
                    :class="tree.match === @js($match) ? 'bg-canvas text-ink shadow-nav-active' : 'bg-transparent text-muted'"
                    class="{{ $segment }}"
                  >{{ $matchLabel }}</button>
                @endforeach
              </span>

              <span aria-hidden="true">{{ __('of these conditions') }}</span>
            </div>

            <div class="flex flex-col overflow-hidden rounded-lg border border-hairline">
              <ul role="list" class="flex flex-col">
                <template x-for="(row, index) in rows.filter((candidate) => candidate.path.length > 0)" :key="row.key">
                  <li
                    :data-row="row.key"
                    :class="index === 0 ? '' : 'border-t border-hairline-soft'"
                    :style="`padding-inline-start: ${(row.depth - 1) * 1.5}rem`"
                    class="bg-canvas"
                  >
                    <template x-if="row.type === 'group'">
                      <div class="flex flex-wrap items-center gap-2 p-3 text-sm text-body">
                        <span class="w-13 shrink-0 pe-1 text-end text-xs font-medium text-muted" x-text="joiner(row)"></span>

                        <span role="group" :aria-label="@js(__('Match'))" class="flex flex-wrap items-center gap-2">
                          <span aria-hidden="true">{{ __('Match') }}</span>

                          <span class="inline-flex gap-0.5 rounded-md border border-hairline bg-card p-0.75">
                            @foreach (['all' => __('all'), 'any' => __('any')] as $match => $matchLabel)
                              <button
                                type="button"
                                :aria-pressed="row.node.match === @js($match) ? 'true' : 'false'"
                                @click="row.node.match = @js($match)"
                                :class="row.node.match === @js($match) ? 'bg-canvas text-ink shadow-nav-active' : 'bg-transparent text-muted'"
                                class="{{ $segment }}"
                              >{{ $matchLabel }}</button>
                            @endforeach
                          </span>

                          <span aria-hidden="true">{{ __('of these conditions') }}</span>
                        </span>

                        <span class="ms-auto flex gap-0.5">
                          <button type="button" @click="move(row.path, -1, $el)" :disabled="isFirst(row.path)" class="{{ $rowButton }}" aria-label="{{ __('Move this group up') }}"><x-icon name="chevron-up" :size="16" /></button>
                          <button type="button" @click="move(row.path, 1, $el)" :disabled="isLast(row.path)" class="{{ $rowButton }}" aria-label="{{ __('Move this group down') }}"><x-icon name="chevron-down" :size="16" /></button>
                          <button type="button" @click="remove(row.path, $el)" class="{{ $rowButton }}" aria-label="{{ __('Remove this group') }}"><x-icon name="close" :size="16" /></button>
                        </span>
                      </div>
                    </template>

                    <template x-if="row.type === 'condition'">
                      <div class="flex flex-col">
                        <div
                          role="group"
                          :aria-label="@js(__('Condition :number', ['number' => '__n__'])).replace('__n__', row.path.map((index) => index + 1).join('.'))"
                          :aria-describedby="issueOf(row.path) ? issueId(row.path) : null"
                          class="flex flex-wrap items-center gap-2 p-3"
                        >
                          <span class="w-13 shrink-0 pe-1 text-end text-xs font-medium text-muted" x-text="joiner(row)"></span>

                          <span class="relative flex min-w-37.5 flex-[1_1_160px]">
                            <select
                              :value="row.node.criterion ?? ''"
                              @change="chooseCriterion(row.node, $event.target.value)"
                              :aria-describedby="issueOf(row.path) ? issueId(row.path) : null"
                              :aria-invalid="issueOf(row.path)?.kind === 'invalid' ? 'true' : null"
                              aria-label="{{ __('What the condition asks about') }}" class="{{ $select }}">
                              <option value="">{{ __('Choose…') }}</option>
                              <template x-for="criterion in catalogue.criteria" :key="criterion.id">
                                <option :value="criterion.id" :selected="row.node.criterion === criterion.id" x-text="criterion.label"></option>
                              </template>
                            </select>
                            <x-icon name="chevron-down" :size="16" :stroke-width="1.5" class="{{ $chevron }}" />
                          </span>

                          <template x-if="row.node.criterion === 'field'">
                            <span class="flex flex-wrap items-center gap-1.5">
                              <template x-for="(identity, index) in row.node.fields" :key="index">
                                <span class="inline-flex items-center gap-1 rounded-sm bg-card px-2 py-0.5 text-sm text-ink">
                                  <span x-text="fieldLabel(identity)"></span>
                                  <button type="button" @click="removeField(row.node, index)" class="-m-1 rounded-xs p-1 text-muted hover:text-ink focus-ring" :aria-label="@js(__('Remove :field', ['field' => '__f__'])).replace('__f__', fieldLabel(identity))"><x-icon name="close" :size="12" /></button>
                                </span>
                              </template>

                              <span x-data="{ chosen: '' }" class="flex items-center gap-1.5">
                                <span class="relative flex">
                                  <select x-model="chosen" :aria-label="row.node.fields.length === 0 ? @js(__('Choose a field')) : @js(__('Add another field of the same kind'))" class="{{ $select }}">
                                    <option value="" x-text="row.node.fields.length === 0 ? @js(__('Choose a field…')) : @js(__('Or another field…'))"></option>
                                    <template x-for="field in fieldChoices(row.node)" :key="`${field.identity.section}:${field.identity.parent}:${field.identity.key}:${field.identity.type}`">
                                      <option
                                        :value="`${field.identity.section}:${field.identity.parent ?? ''}:${field.identity.key}:${field.identity.type}`"
                                        x-text="`${field.section} › ${field.parent_label === null ? '' : field.parent_label + ' › '}${field.label}${field.historical_only ? ' ' + @js(__('(older versions only)')) : ''}`"
                                      ></option>
                                    </template>
                                  </select>
                                  <x-icon name="chevron-down" :size="16" :stroke-width="1.5" class="{{ $chevron }}" />
                                </span>
                                <x-button type="button" variant="secondary" size="small" x-bind:disabled="chosen === ''" @click="addField(row.node, chosen); chosen = ''">{{ __('Add the field') }}</x-button>
                              </span>
                            </span>
                          </template>

                          <template x-if="operators(row.node).length > 0">
                            <span class="relative flex min-w-30">
                              <select :value="row.node.operator ?? ''" @change="chooseOperator(row.node, $event.target.value)" aria-label="{{ __('How to compare') }}" class="{{ $select }}">
                                <option value="">{{ __('Choose…') }}</option>
                                <template x-for="operator in operators(row.node)" :key="operator.id">
                                  <option :value="operator.id" :selected="row.node.operator === operator.id" x-text="operator.label"></option>
                                </template>
                              </select>
                              <x-icon name="chevron-down" :size="16" :stroke-width="1.5" class="{{ $chevron }}" />
                            </span>
                          </template>

                          <template x-if="asksForAddressPart(row.node)">
                            <span class="relative flex">
                              <select x-model="row.node.parameters.part" aria-label="{{ __('Which part of the address') }}" class="{{ $select }}">
                                <option value="">{{ __('Choose…') }}</option>
                                @foreach ($viewModel->addressParts() as $part => $partName)
                                  <option value="{{ $part }}">{{ $partName }}</option>
                                @endforeach
                              </select>
                              <x-icon name="chevron-down" :size="16" :stroke-width="1.5" class="{{ $chevron }}" />
                            </span>
                          </template>

                          <template x-if="row.node.criterion === 'relationship' && row.node.operator !== null">
                            <span class="flex flex-wrap items-center gap-1.5">
                              <span class="relative flex">
                                <select :value="row.node.parameters.type ?? ''" @change="chooseRelationshipType(row.node, $event.target.value)" aria-label="{{ __('Relationship type') }}" class="{{ $select }}">
                                  <option value="">{{ __('Any type') }}</option>
                                  <template x-for="type in catalogue.domains.relationship_types" :key="type.id">
                                    <option :value="type.id" :selected="row.node.parameters.type === type.id" x-text="type.name"></option>
                                  </template>
                                </select>
                                <x-icon name="chevron-down" :size="16" :stroke-width="1.5" class="{{ $chevron }}" />
                              </span>

                              <template x-if="! isSymmetric(row.node)">
                                <span class="relative flex">
                                  <select x-model="row.node.parameters.role" aria-label="{{ __('Which way round') }}" class="{{ $select }}">
                                    <option value="">{{ __('Either way round') }}</option>
                                    <option value="a">{{ __('Holding the first role') }}</option>
                                    <option value="b">{{ __('Holding the second role') }}</option>
                                  </select>
                                  <x-icon name="chevron-down" :size="16" :stroke-width="1.5" class="{{ $chevron }}" />
                                </span>
                              </template>

                              <div @record-chosen.stop="chooseRecord(row.node, $event.detail, true)">
                                @include('app.vaults.smart-lists._record-picker', [
                                  'projection' => 'recordPickerOptions(row, true)',
                                  'label' => __('With whom'),
                                  'placeholder' => __('With anybody'),
                                ])
                              </div>

                              <span class="relative flex">
                                <select x-model="row.node.parameters.status" aria-label="{{ __('Status') }}" class="{{ $select }}">
                                  <option value="">{{ __('Current or ended') }}</option>
                                  <template x-for="status in catalogue.domains.relationship_statuses" :key="status.id">
                                    <option :value="status.id" :selected="row.node.parameters.status === status.id" x-text="status.name"></option>
                                  </template>
                                </select>
                                <x-icon name="chevron-down" :size="16" :stroke-width="1.5" class="{{ $chevron }}" />
                              </span>
                            </span>
                          </template>

                          <template x-if="row.node.criterion === 'life_event' && row.node.operator !== null">
                            <span class="flex flex-wrap items-center gap-1.5 text-sm text-body">
                              <span class="relative flex">
                                <select x-model="row.node.parameters.type" aria-label="{{ __('Life event type') }}" class="{{ $select }}">
                                  <option value="">{{ __('Any type') }}</option>
                                  <template x-for="type in catalogue.domains.life_event_types" :key="type.id">
                                    <option :value="type.id" :selected="row.node.parameters.type === type.id" x-text="type.name"></option>
                                  </template>
                                </select>
                                <x-icon name="chevron-down" :size="16" :stroke-width="1.5" class="{{ $chevron }}" />
                              </span>

                              <span class="relative flex">
                                <select x-model="row.node.parameters.category" aria-label="{{ __('Life event category') }}" class="{{ $select }}">
                                  <option value="">{{ __('Any category') }}</option>
                                  <template x-for="category in catalogue.domains.life_event_categories" :key="category.id">
                                    <option :value="category.id" :selected="row.node.parameters.category === category.id" x-text="category.name"></option>
                                  </template>
                                </select>
                                <x-icon name="chevron-down" :size="16" :stroke-width="1.5" class="{{ $chevron }}" />
                              </span>

                              <input type="date" x-model="row.node.parameters.from" aria-label="{{ __('From') }}" class="{{ $control }} tabular-nums" />
                              <input type="date" x-model="row.node.parameters.to" aria-label="{{ __('To') }}" class="{{ $control }} tabular-nums" />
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
                            <input type="date" x-model="row.node.value" aria-label="{{ __('Date') }}" class="{{ $control }} min-w-35 flex-[0_1_160px] tabular-nums" />
                          </template>

                          <template x-if="valueKind(row.node) === 'date_range'">
                            <span class="flex items-center gap-1.5 text-sm text-body">
                              <input type="date" x-model="row.node.value[0]" aria-label="{{ __('From') }}" class="{{ $control }} tabular-nums" />
                              <span aria-hidden="true">{{ __('and') }}</span>
                              <input type="date" x-model="row.node.value[1]" aria-label="{{ __('To') }}" class="{{ $control }} tabular-nums" />
                            </span>
                          </template>

                          <template x-if="valueKind(row.node) === 'month'">
                            <span class="relative flex">
                              <select x-model.number="row.node.value" aria-label="{{ __('Month') }}" class="{{ $select }}">
                                <option value="">{{ __('Choose…') }}</option>
                                @foreach ($viewModel->months() as $month)
                                  <option value="{{ $month['id'] }}">{{ $month['name'] }}</option>
                                @endforeach
                              </select>
                              <x-icon name="chevron-down" :size="16" :stroke-width="1.5" class="{{ $chevron }}" />
                            </span>
                          </template>

                          <template x-if="valueKind(row.node) === 'duration'">
                            <span class="flex items-center gap-1.5">
                              <input type="number" min="1" max="1000" x-model.number="row.node.value.amount" aria-label="{{ __('How many') }}" class="{{ $control }} w-20" />
                              <span class="relative flex">
                                <select x-model="row.node.value.unit" aria-label="{{ __('Unit') }}" class="{{ $select }}">
                                  <option value="days">{{ __('days') }}</option>
                                  <option value="weeks">{{ __('weeks') }}</option>
                                  <option value="months">{{ __('months') }}</option>
                                  <option value="years">{{ __('years') }}</option>
                                </select>
                                <x-icon name="chevron-down" :size="16" :stroke-width="1.5" class="{{ $chevron }}" />
                              </span>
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
                            <span class="relative flex">
                              <select x-model="row.node.value" aria-label="{{ __('Value') }}" class="{{ $select }}">
                                <option value="">{{ __('Choose…') }}</option>
                                <template x-for="choice in choices(row.node)" :key="choice.id">
                                  <option :value="choice.id" :selected="String(row.node.value) === String(choice.id)" x-text="choice.name"></option>
                                </template>
                              </select>
                              <x-icon name="chevron-down" :size="16" :stroke-width="1.5" class="{{ $chevron }}" />
                            </span>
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

                          <span class="ms-auto flex gap-0.5">
                            <button type="button" @click="move(row.path, -1, $el)" :disabled="isFirst(row.path)" class="{{ $rowButton }}" aria-label="{{ __('Move this condition up') }}"><x-icon name="chevron-up" :size="16" /></button>
                            <button type="button" @click="move(row.path, 1, $el)" :disabled="isLast(row.path)" class="{{ $rowButton }}" aria-label="{{ __('Move this condition down') }}"><x-icon name="chevron-down" :size="16" /></button>
                            <button type="button" @click="remove(row.path, $el)" class="{{ $rowButton }}" aria-label="{{ __('Remove this condition') }}"><x-icon name="close" :size="16" /></button>
                          </span>
                        </div>

                        <p
                          x-show="issueOf(row.path) !== null"
                          :id="issueId(row.path)"
                          :class="issueOf(row.path)?.kind === 'invalid' ? 'text-error' : 'text-muted'"
                          class="-mt-1.5 flex items-center gap-1 ps-18 pe-3 pb-3 text-xs"
                        >
                          <span x-show="issueOf(row.path)?.kind === 'invalid'" class="flex"><x-icon name="warning" :size="12" :label="__('Needs correcting')" /></span>
                          <span x-text="issueOf(row.path)?.reason"></span>
                        </p>

                        <p x-show="isNegative(row.node)" class="-mt-1.5 ps-18 pe-3 pb-3 text-xs text-muted">{{ __('With several fields, a negative comparison matches when any one of them does not match. To ask that none match, give each field its own condition in a group matching all.') }}</p>
                      </div>
                    </template>

                    <template x-if="row.type === 'end'">
                      <div class="flex flex-col gap-1.5 py-2.5 ps-18 pe-3">
                        <p x-show="issueOf(row.path) !== null" :id="issueId(row.path)" :class="issueOf(row.path)?.kind === 'invalid' ? 'text-error' : 'text-muted'" class="text-xs" x-text="issueOf(row.path)?.reason"></p>

                        <span class="flex flex-wrap items-center gap-2">
                          <x-button type="button" variant="secondary" size="small" x-bind:aria-describedby="issueOf(row.path) ? issueId(row.path) : null" @click="addCondition(row.path, $el)">
                            <x-slot:icon><x-icon name="plus" :size="15" /></x-slot:icon>
                            {{ __('Add a condition') }}
                          </x-button>
                          <template x-if="canAddGroup(row)">
                            <x-button type="button" variant="ghost" size="small" @click="addGroup(row.path, $el)">
                              <x-slot:icon><x-icon name="layers" :size="15" /></x-slot:icon>
                              {{ __('Add a group') }}
                            </x-button>
                          </template>
                        </span>
                      </div>
                    </template>
                  </li>
                </template>
              </ul>

              <div x-show="tree.conditions.length === 0" @if (($viewModel->tree()['conditions'] ?? []) !== []) style="display: none" @endif class="bg-card p-5 text-center">
                <p class="text-sm font-medium text-ink">{{ __('No conditions yet') }}</p>
                <p class="text-sm text-muted">{{ __('Without one, everybody in the contacts above belongs to the list.') }}</p>
              </div>

              <div :data-row="`e${tree.rowKey}`" class="flex flex-col gap-1.5 border-t border-hairline bg-card px-3 py-2.5">
                <p x-show="issueOf([]) !== null" :id="issueId([])" :class="issueOf([])?.kind === 'invalid' ? 'text-error' : 'text-muted'" class="text-xs" x-text="issueOf([])?.reason"></p>

                <span class="flex flex-wrap gap-2">
                  <x-button type="button" variant="secondary" size="small" :aria-describedby="$errors->has('definition') && ($viewModel->tree()['conditions'] ?? []) === [] ? 'definition-error' : null" @click="addCondition([], $el)">
                    <x-slot:icon><x-icon name="plus" :size="15" /></x-slot:icon>
                    {{ __('Add a condition') }}
                  </x-button>
                  <x-button type="button" variant="ghost" size="small" @click="addGroup([], $el)">
                    <x-slot:icon><x-icon name="layers" :size="15" /></x-slot:icon>
                    {{ __('Add a group') }}
                  </x-button>
                </span>
              </div>
            </div>

            <x-error id="definition-error" :messages="$errors->get('definition')" />
          </div>
        </x-panel>
      </x-form>

      <aside class="min-w-75 flex-[1_1_360px] lg:sticky lg:top-6">
        <x-form method="query" :action="$viewModel->previewUrl()" x-ref="preview" class="hidden" aria-hidden="true">
          <input type="hidden" name="definition" :value="definition" />
          <input type="hidden" name="template_scope" :value="scope" />
          <template x-for="id in templateIds" :key="id">
            <input type="hidden" name="template_ids[]" :value="id" />
          </template>
        </x-form>

        <p x-show="updating" x-cloak class="mb-2 text-sm text-muted">{{ __('Updating the preview. What shows below may be out of date.') }}</p>

        <p x-show="previewFailed" x-cloak role="status" class="mb-2 text-sm text-error">{{ __('The preview could not be updated. What shows below may be out of date.') }}</p>

        <div :aria-busy="updating ? 'true' : null" class="dim-when-busy">
          @include('app.vaults.smart-lists._preview', ['viewModel' => $viewModel])
        </div>
      </aside>
    </div>
  </div>

  <x-slot:footer>
    <div
      x-data="{ canSave: @js($viewModel->name() !== ''), note: '' }"
      @smart-list-footer.window="canSave = $event.detail.canSave; note = $event.detail.note"
      class="mx-auto flex w-full max-w-310 flex-wrap items-center gap-3"
    >
      <p id="smart-list-footer-note" class="text-sm text-muted" x-text="note"></p>

      <div class="ms-auto flex gap-2">
        <x-button.secondary :href="$viewModel->cancelUrl()" data-turbo="true">{{ __('Cancel') }}</x-button.secondary>
        <x-button
          form="smart-list-form"
          aria-describedby="smart-list-footer-note"
          x-bind:aria-disabled="canSave ? null : 'true'"
          @click="if (! canSave) { $event.preventDefault(); document.getElementById('name')?.focus() }"
        >{{ __('Save the smart list') }}</x-button>
      </div>
    </div>
  </x-slot:footer>
</x-shell>
