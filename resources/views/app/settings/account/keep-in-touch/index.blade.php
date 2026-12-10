{{-- How often the Keep in touch email arrives, what Last in touch means, and a preview of the email. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Settings\Account\KeepInTouch\KeepInTouchViewModel $viewModel --}}
<x-settings.page
  :title="__('Keep in touch')"
  :user="$viewModel->user()"
  current="keep-in-touch"
  wide
>
  <x-page-header :title="__('Keep in touch')" :description="__('How Monica reminds you to reconnect with people, and when you last saw them.')" />

  <div
    x-data="{ digest: @js($viewModel->digest()->value), previews: @js($viewModel->previews()) }"
    class="flex flex-wrap items-start gap-10"
  >
    <div class="flex min-w-0 flex-[1_1_380px] flex-col gap-8">
      <div class="flex items-start gap-3.5">
        <x-section-mark icon="calendar" colour="#2f7f86" :size="36" />

        <div class="flex flex-col gap-1.5">
          <h2 class="text-section-title text-ink">{{ __('What Last in touch means') }}</h2>
          <p class="text-base text-pretty text-body">{{ __('It is the date of the most recent life event you shared with someone, one you were actually there for. Keep in touch uses it to suggest when to reconnect, at the rhythm you chose for each person.') }}</p>
        </div>
      </div>

      <div class="flex items-start gap-3.5">
        <x-section-mark icon="mail" colour="#3f5fd0" :size="36" />

        <x-form method="put" :action="route('settings.keepInTouch.update')" class="flex min-w-0 flex-1 flex-col gap-4">
          <fieldset class="flex flex-col gap-2" @if ($errors->has('keep_in_touch_digest')) aria-describedby="keep-in-touch-digest-error" @endif>
            <legend class="mb-1 flex items-center gap-1.5 text-section-title text-ink">
              {{ __('Keep in touch email') }}

              <x-help
                :label="__('Help about the Keep in touch email')"
                :title="__('When does the email arrive?')"
                guide="life-events.keep-in-touch#the-email"
              >{{ __('At :hour in your time zone, the hour your other summaries use. Nothing is sent when nobody needs attention.', ['hour' => $viewModel->hour()]) }}</x-help>
            </legend>

            <p class="mb-1.5 text-sm text-muted">{{ __('One email listing the people you might want to reconnect with.') }}</p>

            @foreach ($viewModel->choices() as $choice)
              <x-option-row
                type="radio"
                :id="'keep-in-touch-digest-'.$choice['value']"
                name="keep_in_touch_digest"
                :value="$choice['value']"
                :checked="$choice['checked']"
                :hint="$choice['hint']"
                x-model="digest"
              >
                <span class="flex flex-wrap items-center gap-2 font-medium">
                  {{ $choice['label'] }}

                  @if ($choice['suggested'])
                    <x-badge tone="info">{{ __('Suggested') }}</x-badge>
                  @endif
                </span>
              </x-option-row>
            @endforeach
          </fieldset>

          <x-error id="keep-in-touch-digest-error" :messages="$errors->get('keep_in_touch_digest')" />

          <div>
            <x-button size="small">{{ __('Save') }}</x-button>
          </div>
        </x-form>
      </div>

      <div class="flex flex-col gap-3 rounded-lg border border-success-edge bg-success-tint px-4.5 py-4">
        <h3 class="text-card-title text-ink">{{ __('What the email contains') }}</h3>

        <ul class="flex flex-col gap-2 text-sm text-body">
          @foreach ([
            __('Only people who need attention, in the vaults of your account.'),
            __('When you were last in touch with each of them.'),
            __('A link to Keep in touch on the dashboard of each vault.'),
            __('No snoozed, archived or partial contacts.'),
            __('Never sent when nobody needs attention.'),
          ] as $item)
            <li class="flex gap-2">
              <x-icon name="check" :size="16" class="mt-0.5 shrink-0 text-success" />
              {{ $item }}
            </li>
          @endforeach
        </ul>
      </div>
    </div>

    <section
      id="keep-in-touch-preview"
      aria-labelledby="keep-in-touch-preview-title"
      class="flex min-w-0 flex-[1_1_520px] flex-col gap-4 rounded-xl border border-identity-1/20 bg-identity-1/5 p-5 lg:sticky lg:top-6"
    >
      <div class="flex items-center gap-2.5">
        <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-identity-1 text-white" aria-hidden="true">
          <x-icon name="mail" :size="16" />
        </span>

        <div class="flex min-w-0 flex-1 flex-col">
          <h2 id="keep-in-touch-preview-title" class="text-card-title text-ink">{{ __('Preview of your email') }}</h2>
          <p class="text-xs text-body">{{ __('Sample people, to show what you will get. It follows your choice.') }}</p>
        </div>

        <x-badge tone="accent" x-show="digest !== 'off'" x-cloak><span x-text="previews[digest]?.frequency"></span></x-badge>
      </div>

      <div x-show="digest === 'off'" x-cloak class="rounded-lg border border-dashed border-identity-1/35 bg-canvas">
        <x-empty-state :title="__('No email will be sent')">
          <x-slot:icon>
            <x-icon name="mail" :size="24" />
          </x-slot:icon>

          {{ __('People who need attention still show under Keep in touch, on the dashboard of each vault.') }}
        </x-empty-state>
      </div>

      <div x-show="digest !== 'off'" class="flex flex-col gap-2.5" aria-live="polite">
        <div class="flex flex-col gap-0.5 px-1 text-sm">
          <p>
            <span class="text-muted">{{ __('From') }}</span> {{ config('app.name') }} ·
            <span class="text-muted" x-text="previews[digest]?.when"></span>
          </p>
          <p class="font-semibold text-ink" x-text="previews[digest]?.subject"></p>
        </div>

        <div class="overflow-hidden rounded-xl border border-hairline bg-canvas shadow-panel">
          <div class="flex items-center gap-3 border-b border-hairline px-7 py-4.5">
            <x-logo :size="26" />
            <span class="text-card-title text-ink">{{ config('app.name') }}</span>
          </div>

          <div class="flex flex-col gap-4 p-7 text-base text-body">
            <p class="text-xl font-semibold tracking-tight text-ink" x-text="previews[digest]?.title"></p>
            <p x-text="previews[digest]?.intro"></p>

            @foreach ($viewModel->samples() as $sample)
              <div class="flex flex-col gap-2">
                <p class="flex items-center gap-1.5 text-xs font-semibold text-ink-soft">
                  <span @class(['size-2 rounded-full', $loop->even ? 'bg-identity-5' : 'bg-identity-2']) aria-hidden="true"></span>
                  {{ $sample['vault'] }}
                </p>

                @foreach ($sample['people'] as [$name, $line])
                  <div class="flex items-center gap-3">
                    <x-contact-avatar :name="$name" :url="null" :size="36" alt="" />
                    <span class="flex min-w-0 flex-col">
                      <span class="font-semibold text-ink">{{ $name }}</span>
                      <span class="text-sm text-muted">{{ $line }}</span>
                    </span>
                  </div>
                @endforeach

                <p class="text-sm text-identity-1 underline underline-offset-2">{{ __('Open Keep in touch in :vault', ['vault' => $sample['vault']]) }}</p>
              </div>
            @endforeach

            <p class="text-sm text-muted">
              <span x-text="previews[digest]?.footer"></span>
              {{ __('Change this in your Keep in touch settings.') }}
            </p>

            <p>{{ __('Thanks,') }}<br />{{ config('app.name') }}</p>
          </div>
        </div>
      </div>
    </section>
  </div>
</x-settings.page>
