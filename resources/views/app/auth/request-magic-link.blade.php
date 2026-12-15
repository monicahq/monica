{{-- Where somebody asks for a link that signs them in without a password. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Auth\MagicLinkViewModel $viewModel --}}
<x-auth-page
  :title="__('Get a link to sign in')"
  :description="__('Give your email address and we will send you a link that signs you in.')"
>
  <x-box>
    <x-form method="post" :action="route('auth.magicLink.create')" data-turbo="false" class="space-y-4">
      <x-input
        type="email"
        id="email"
        :label="__('Email address')"
        :value="old('email')"
        placeholder="john@doe.com"
        autocomplete="username"
        :error="$errors->get('email')"
        allowPasswordManager
        required
        autofocus
      />

      <x-checkbox id="remember" class="w-fit" :checked="session()->hasOldInput() ? (bool) old('remember') : true">
        {{ trans_choice('Remember me for :count day|Remember me for :count days', config('monica.remember_duration_days')) }}
      </x-checkbox>

      <x-button class="w-full">{{ __('Email me a link') }}</x-button>
    </x-form>
  </x-box>

  <x-auth-footnote :href="route('auth.login.new')" :label="__('Back to sign in')">
    {{ __('Sign in with your password instead') }}
  </x-auth-footnote>
</x-auth-page>
