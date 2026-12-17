{{-- Whether a contact without a photo is drawn with their Gravatar rather than their initials. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var \App\ViewModels\Settings\Account\Preferences\PreferencesViewModel $viewModel
  @var string $rows
--}}
<x-row :title="__('Use Gravatar for contacts without a photo')" :description="__('Shows the picture a person chose on gravatar.com for one of their email addresses, instead of their initials. A photo you upload always comes first.')" icon="info">
  <x-slot:end>
    <div class="flex items-center gap-2">
      <x-help
        :label="__('Help about Gravatar')"
        :title="__('What is Gravatar?')"
        guide="account.preferences#gravatar"
        align="right"
      >{{ __('A free service where people attach a picture to their email address. Monica asks it on your behalf with a scrambled form of the address, never the address itself, your name or where you are.') }}</x-help>

      <x-form
        method="put"
        :action="route('settings.preferences.update')"
        id="gravatar-form"
        x-target="{{ $rows }}"
        class="dim-when-busy"
      >
        @include('app.settings.account.preferences._carried-values', ['owns' => 'uses_gravatar'])

        <input type="hidden" name="uses_gravatar" value="0" />

        <label for="uses-gravatar" class="flex cursor-pointer items-center">
          <x-switch
            id="uses-gravatar"
            name="uses_gravatar"
            :checked="$viewModel->usesGravatar()"
            :aria-label="__('Use Gravatar for contacts without a photo')"
            x-on:change="$el.form.requestSubmit()"
          />
        </label>
      </x-form>
    </div>
  </x-slot:end>
</x-row>
