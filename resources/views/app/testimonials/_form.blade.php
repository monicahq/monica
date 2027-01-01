{{-- The form that shares a testimonial, or edits the one already shared. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var \App\ViewModels\Testimonials\TestimonialViewModel $viewModel
  @var string $method
  @var string $action
  @var string $submitLabel
  @var bool $editing
--}}
@php
  $destination = \App\Models\Testimonial::DESTINATION;
  $firstRefused = array_find(['display_name', 'body', 'website', 'photo', 'consent'], fn (string $field): bool => $errors->has($field));
@endphp

<x-form
  :method="$method"
  :action="$action"
  :upload="true"
  class="mt-6"
>
  <div x-data="{ count: @js(mb_strlen($viewModel->form()['body'])) }">
  <x-panel :title="__('Your testimonial')" icon="journal" :clip="false">
    <div class="flex flex-col gap-5">
      <x-input
        id="display_name"
        :label="__('Display name')"
        :value="$viewModel->form()['display_name']"
        :help="__('Shown next to your testimonial. It can be different from your account name.')"
        :error="$errors->get('display_name')"
        :autofocus="$firstRefused === 'display_name'"
        maxlength="100"
        required
      />

      <div class="flex flex-col gap-1.5">
        <x-textarea
          id="body"
          :label="__('Your testimonial')"
          :value="$viewModel->form()['body']"
          :help="__('Plain text, up to :maximum characters.', ['maximum' => number_format(\App\Models\Testimonial::MAXIMUM_BODY_LENGTH)])"
          :error="$errors->get('body')"
          :rows="7"
          :autofocus="$firstRefused === 'body'"
          maxlength="1000"
          required
          x-on:input="count = $event.target.value.length"
        />

        <p class="text-end text-xs text-muted" aria-hidden="true"><span x-text="count"></span> / {{ number_format(\App\Models\Testimonial::MAXIMUM_BODY_LENGTH) }}</p>
      </div>

      <x-input
        id="website"
        type="url"
        :label="__('Website')"
        :optional="true"
        :value="$viewModel->form()['website']"
        placeholder="https://example.com"
        :help="__('Must start with https:// or http://.')"
        :error="$errors->get('website')"
        :autofocus="$firstRefused === 'website'"
      />

      <x-file-input
        id="photo"
        :label="__('Photo')"
        accept="image/jpeg,image/png,image/webp"
        :help="__('JPG, PNG or WebP, up to 2 MB. This photo is separate from your account photo.')"
        :error="$errors->get('photo')"
        :autofocus="$firstRefused === 'photo'"
      />

      @if ($editing && $viewModel->hasPhoto())
        <x-checkbox id="remove_photo" :checked="old('remove_photo') === '1'">{{ __('Remove my current photo') }}</x-checkbox>
      @endif

      <div class="flex items-start gap-2 border-t border-hairline pt-5">
        <div class="min-w-0 flex-1">
          <x-checkbox id="consent" :checked="old('consent') === '1'" :error="$errors->get('consent')" :autofocus="$firstRefused === 'consent'" required>
            {{ __('I agree that my testimonial, display name, and any photo or website I provide may be published on :destination. I can withdraw my testimonial at any time.', ['destination' => $destination]) }}
          </x-checkbox>
        </div>

        <x-help
          :label="__('Help about the agreement')"
          :title="__('What am I agreeing to?')"
          guide="account.testimonials#write-one"
          align="right"
        >{{ __('Nothing is published until an administrator approves your testimonial and adds it to the website. You can edit it or withdraw it at any time. A published testimonial is taken off the website once you withdraw it.') }}</x-help>
      </div>
    </div>

    <x-slot:footer>
      <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-muted">{{ __('We read every testimonial before anything is published.') }}</p>

        <x-button>{{ $submitLabel }}</x-button>
      </div>
    </x-slot:footer>
  </x-panel>
  </div>
</x-form>
