{{-- The Keep in touch button beside the name, and the dialog that sets how often to reconnect. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Vaults\ContactViewModel $viewModel --}}
@php
  $row = $viewModel->keepInTouch();
  $refusal = $viewModel->keepInTouchRefusal();
  $choices = $viewModel->rhythmChoices();
  $chosen = old('frequency', collect($choices)->firstWhere('checked', true)['value']);
  $state = [
      'frequency' => $chosen,
      'days' => (string) old('days', $viewModel->rhythmDays() ?? 10),
      'previews' => collect($choices)->mapWithKeys(fn (array $choice): array => [$choice['value'] => $choice['next']])->all(),
      'from' => $viewModel->rhythmFrom(),
      'locale' => str_replace('_', '-', app()->getLocale()),
  ];
  $opensWithErrors = $errors->has('frequency') || $errors->has('days');
@endphp
<div id="contact-rhythm-button" x-merge="replace" class="contents">
  @if ($refusal !== null)
    <x-tooltip :text="$refusal" id="contact-rhythm-refusal">
      <x-button.secondary type="button" size="small" aria-disabled="true" aria-describedby="contact-rhythm-refusal">
        <x-slot:icon>
          <x-icon name="reload" :size="15" :stroke-width="1.6" />
        </x-slot:icon>
        {{ __('Keep in touch') }}
      </x-button.secondary>
    </x-tooltip>
  @else
    <x-modal.form
      :title="__('Keep in touch with :name', ['name' => $viewModel->contact()->name])"
      :description="__('Choose how often you would like to reconnect. Monica suggests a moment based on Last in touch, from the life events you share.')"
      :confirm="$row === null ? __('Start keeping in touch') : __('Save')"
      :method="$row === null ? 'post' : 'put'"
      :action="$row === null ? route('contacts.rhythm.create', ['vault' => $viewModel->vault(), 'contact' => $viewModel->contact()]) : $viewModel->rhythmUrl()"
      :open="$opensWithErrors"
    >
      <x-slot:trigger>
        <x-button.secondary type="button" size="small" id="contact-rhythm-trigger" aria-haspopup="dialog" @click="open = true">
          <x-slot:icon>
            <x-icon name="reload" :size="15" :stroke-width="1.6" />
          </x-slot:icon>
          {{ __('Keep in touch') }}

          @if ($row !== null)
            <span class="font-normal text-muted">{{ $row->frequency() }}</span>
          @endif
        </x-button.secondary>
      </x-slot:trigger>

      <div x-data="contactRhythmDialog(@js($state))" class="flex flex-col gap-4">
        <fieldset class="flex flex-col gap-1" @if ($errors->has('frequency')) aria-describedby="contact-rhythm-frequency-error" @endif>
          <legend class="mb-2 flex items-center gap-1.5 text-sm font-semibold text-ink">
            {{ __('How often?') }}

            <x-help
              :label="__('Help about Keep in touch')"
              :title="__('How is the next moment worked out?')"
              guide="life-events.keep-in-touch#how-the-next-moment-is-worked-out"
            >{{ __('Monica counts from Last in touch, the latest life event you were part of. Until there is one, it counts from the day you turned Keep in touch on. Recording a life event moves the next moment on its own.') }}</x-help>
          </legend>

          @foreach ($choices as $choice)
            <label class="flex min-h-9 cursor-pointer items-center gap-3 rounded-md px-2.5 text-sm text-ink transition-colors hover:bg-hover has-focus-visible:bg-hover">
              <input type="radio" name="frequency" value="{{ $choice['value'] }}" x-model="frequency" @checked($choice['value'] === $chosen) />

              @if ($choice['value'] === \App\Enums\RhythmFrequencyEnum::Days->value)
                <span class="flex items-center gap-2">
                  {{ __('Every') }}
                  <input
                    type="number"
                    name="days"
                    min="1"
                    max="{{ \App\Enums\RhythmFrequencyEnum::MAXIMUM_DAYS }}"
                    x-model="days"
                    @click="frequency = @js(\App\Enums\RhythmFrequencyEnum::Days->value)"
                    @input="frequency = @js(\App\Enums\RhythmFrequencyEnum::Days->value)"
                    aria-label="{{ __('Number of days') }}"
                    @if ($errors->has('days')) aria-invalid="true" aria-describedby="contact-rhythm-days-error" @endif
                    class="h-8 w-20 rounded-md border border-hairline-strong bg-input px-2.5 font-sans text-sm text-ink focus-ring-field aria-[invalid=true]:border-error"
                  />
                  {{ __('days') }}
                </span>
              @else
                <span>{{ $choice['label'] }}</span>
              @endif
            </label>
          @endforeach
        </fieldset>

        <x-error id="contact-rhythm-frequency-error" :messages="$errors->get('frequency')" />
        <x-error id="contact-rhythm-days-error" :messages="$errors->get('days')" />

        <dl class="flex flex-col gap-1 rounded-md border border-hairline bg-sunken px-3.5 py-3 text-sm">
          <div class="flex justify-between gap-3">
            <dt class="text-muted">{{ __('Last in touch') }}</dt>
            <dd class="font-medium text-ink">{{ $viewModel->lastInTouchLine() }}</dd>
          </div>

          <div class="flex justify-between gap-3">
            <dt class="text-muted">{{ __('Next suggested moment') }}</dt>
            <dd class="font-medium text-ink" aria-live="polite" x-text="next()">{{ collect($choices)->firstWhere('value', $chosen)['next'] ?? '' }}</dd>
          </div>
        </dl>

        <div class="flex flex-col gap-1">
          <p class="text-sm font-semibold text-ink">{{ __('How you will be told') }}</p>

          <p class="text-sm text-pretty text-muted">
            @if ($viewModel->digestIncludesContact())
              {{ __('When it is time to reconnect, :name is in your Keep in touch email.', ['name' => $viewModel->contact()->name]) }}
            @else
              {{ __('When it is time to reconnect, :name appears under Keep in touch, on the dashboard of this vault. You can also receive an email, from the Keep in touch settings.', ['name' => $viewModel->contact()->name]) }}
            @endif
          </p>
        </div>
      </div>
    </x-modal.form>
  @endif
</div>
