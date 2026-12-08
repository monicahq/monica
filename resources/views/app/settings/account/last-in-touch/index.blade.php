{{-- What Last in touch means, and how often the Keep in touch email arrives, with a preview of it. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Settings\Account\LastInTouch\LastInTouchViewModel $viewModel --}}
<x-settings.page
  :title="__('Last in touch')"
  :user="$viewModel->user()"
  current="last-in-touch"
  wide
>
  <x-page-header :title="__('Last in touch')" :description="__('When you last saw someone, and how Monica reminds you to reconnect.')" />

  <div
    x-data="{ digest: @js($viewModel->digest()->value), previews: @js($viewModel->previews()) }"
    class="grid items-start gap-8 lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)]"
  >
    <div class="flex flex-col gap-8">
      <x-notice tone="info" icon="info" :title="__('What Last in touch means')">
        {{ __('It is the date of the most recent life event you shared with someone, one you were actually there for. Keep in touch uses it to suggest when to reconnect, at the rhythm you chose for each person.') }}
      </x-notice>

      <x-page-section :title="__('Email digest')" :description="__('One email listing the people you might want to reconnect with.')">
        <x-slot:help>
          <x-help
            :label="__('Help about the Keep in touch email')"
            :title="__('When does the email arrive?')"
            guide="life-events.keep-in-touch#the-email"
          >{{ __('At :hour in your time zone, the hour your other summaries use. Nothing is sent when nobody needs attention.', ['hour' => $viewModel->hour()]) }}</x-help>
        </x-slot:help>

        <x-form method="put" :action="route('settings.lastInTouch.update')" class="flex flex-col gap-4">
          <x-panel :flush="true">
            <fieldset @if ($errors->has('keep_in_touch_digest')) aria-describedby="keep-in-touch-digest-error" @endif>
              <legend class="sr-only">{{ __('How often to receive the email') }}</legend>

              @foreach ($viewModel->choices() as $choice)
                <label class="flex w-full cursor-pointer items-start gap-3 border-b border-hairline px-4 py-3.5 text-start transition-colors duration-(--duration-fast) ease-out last:border-b-0 hover:bg-hover has-checked:bg-sunken has-focus-visible:bg-hover">
                  <input type="radio" name="keep_in_touch_digest" value="{{ $choice['value'] }}" x-model="digest" @checked($choice['checked']) class="mt-1" />

                  <span class="min-w-0 flex-1">
                    <span class="flex items-center gap-2 text-base font-semibold text-ink">
                      {{ $choice['label'] }}

                      @if ($choice['suggested'])
                        <x-badge tone="info">{{ __('Suggested') }}</x-badge>
                      @endif
                    </span>
                    <span class="mt-px block text-sm text-pretty text-muted">{{ $choice['hint'] }}</span>
                  </span>
                </label>
              @endforeach
            </fieldset>
          </x-panel>

          <x-error id="keep-in-touch-digest-error" :messages="$errors->get('keep_in_touch_digest')" />

          <div>
            <x-button size="small">{{ __('Save') }}</x-button>
          </div>
        </x-form>
      </x-page-section>

      <x-page-section :title="__('What the email contains')">
        <ul class="flex list-disc flex-col gap-1.5 ps-5 text-sm text-body">
          <li>{{ __('Only people who need attention, in the vaults of your account.') }}</li>
          <li>{{ __('When you were last in touch with each of them.') }}</li>
          <li>{{ __('A link to the Keep in touch page of each vault.') }}</li>
          <li>{{ __('No snoozed, archived or partial contacts.') }}</li>
          <li>{{ __('Never sent when nobody needs attention.') }}</li>
        </ul>
      </x-page-section>
    </div>

    <section id="last-in-touch-preview" aria-labelledby="last-in-touch-preview-title" class="flex flex-col gap-3 lg:sticky lg:top-6">
      <div class="flex flex-col gap-1">
        <h2 id="last-in-touch-preview-title" class="text-card-title text-ink">{{ __('Preview of your email') }}</h2>
        <p class="text-sm text-muted">{{ __('Sample people, to show what you will get. It follows your choice.') }}</p>
      </div>

      <div x-show="digest === 'off'" x-cloak>
        <x-empty-state :title="__('No email will be sent')">
          {{ __('People who need attention still show on your dashboard and on the Keep in touch page.') }}
        </x-empty-state>
      </div>

      <div x-show="digest !== 'off'" class="overflow-hidden rounded-lg border border-hairline bg-canvas shadow-panel" aria-live="polite">
        <div class="border-b border-hairline bg-sunken px-4 py-3">
          <p class="text-xs text-muted">{{ config('app.name') }}</p>
          <p class="text-sm font-semibold text-ink" x-text="previews[digest]?.subject"></p>
        </div>

        <div class="flex flex-col gap-4 px-5 py-5 text-sm text-body">
          <p class="text-base font-semibold text-ink" x-text="previews[digest]?.title"></p>
          <p x-text="previews[digest]?.intro"></p>

          @foreach ($viewModel->samples() as $sample)
            <div class="flex flex-col gap-2">
              <x-caption tone="muted">{{ $sample['vault'] }}</x-caption>

              @foreach ($sample['people'] as [$name, $line])
                <div class="flex items-center gap-3">
                  <x-contact-avatar :name="$name" :url="null" :size="28" alt="" />
                  <span class="flex min-w-0 flex-col">
                    <span class="font-semibold text-ink">{{ $name }}</span>
                    <span class="text-xs text-muted">{{ $line }}</span>
                  </span>
                </div>
              @endforeach
            </div>
          @endforeach

          <p class="text-xs text-muted" x-text="previews[digest]?.footer"></p>
        </div>
      </div>
    </section>
  </div>
</x-settings.page>
