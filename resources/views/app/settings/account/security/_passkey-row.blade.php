{{-- One passkey, with the two things somebody can do to it. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var array{id: int, name: string, addedAt: string, lastUsedAt: ?string} $passkey --}}
@php($renameErrors = $errors->getBag('passkey'.$passkey['id']))

<x-row
  :title="$passkey['name']"
  :description="$passkey['lastUsedAt']
    ? __('Added :added · last used :used', ['added' => $passkey['addedAt'], 'used' => $passkey['lastUsedAt']])
    : __('Added :added · never used yet', ['added' => $passkey['addedAt']])"
  icon="key"
  icon-class="bg-success-tint text-success"
>
  <x-slot:end>
    <div x-data="{ renaming: {{ $renameErrors->has('name') ? 'true' : 'false' }}, confirming: false }" class="flex flex-wrap items-center justify-end gap-2.5">
      <x-button.secondary
        size="small"
        type="button"
        x-show="! renaming && ! confirming"
        @click="renaming = true; $nextTick(() => $refs.name.focus())"
      >{{ __('Rename') }}</x-button.secondary>

      <x-form
        method="put"
        :action="route('settings.passkeys.update', $passkey['id'])"
        x-cloak
        x-show="renaming"
        class="flex flex-wrap items-center justify-end gap-2.5"
      >
        <input type="hidden" name="section" value="passkeys">

        <x-input
          x-ref="name"
          :id="'passkey-name-'.$passkey['id']"
          name="name"
          :label="__('Name')"
          :value="$passkey['name']"
          :error="$renameErrors->get('name')"
          :autofocus="$renameErrors->has('name')"
          size="small"
          class="w-44"
        />

        <x-button.secondary size="small" type="button" @click="renaming = false">{{ __('Cancel') }}</x-button.secondary>

        <x-button size="small" type="submit" @click.prevent="$dispatch('confirm-password', { form: $el.form })">{{ __('Save') }}</x-button>
      </x-form>

      <x-button.secondary
        size="small"
        type="button"
        x-ref="remove"
        x-show="! renaming && ! confirming"
        @click="confirming = true; $nextTick(() => $refs.keep.focus())"
      >{{ __('Remove') }}</x-button.secondary>

      <div x-cloak x-show="confirming" class="flex flex-wrap items-center justify-end gap-2.5">
        @if ($lastOneOnAPasswordlessAccount ?? false)
          <p id="passkey-warning-{{ $passkey['id'] }}" class="text-xs text-error text-pretty">{{ __('This is your last passkey and you have no password. A link sent to your email address would be the only way to sign in. Set a password instead?') }}</p>
        @else
          <p id="passkey-warning-{{ $passkey['id'] }}" class="text-xs text-error">{{ __('This device will no longer sign you in. This cannot be undone.') }}</p>
        @endif

        <x-button.secondary size="small" type="button" x-ref="keep" @click="confirming = false; $nextTick(() => $refs.remove.focus())">{{ __('Keep it') }}</x-button.secondary>

        <x-form method="delete" :action="route('passkey.destroy', $passkey['id'])">
          <x-button.danger size="small" type="submit" aria-describedby="passkey-warning-{{ $passkey['id'] }}" @click.prevent="$dispatch('confirm-password', { form: $el.form })">{{ __('Remove') }}</x-button.danger>
        </x-form>
      </div>
    </div>
  </x-slot:end>
</x-row>
