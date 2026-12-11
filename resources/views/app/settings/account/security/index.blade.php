{{-- How somebody signs in, where they are signed in, and what else acts as them, one row per setting. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Settings\Account\Security\SecurityViewModel $viewModel --}}
<x-settings.page
  :title="__('Security and access')"
  :user="$viewModel->user()"
  current="security"
>
  <x-modal.confirm-password
    :offers-password="$viewModel->credentials()->offersPassword()"
    :offers-passkey="$viewModel->credentials()->offersPasskey()"
  />

  <x-page-header :title="__('Security and access')" :description="__('How you sign in to your account, and what else may act as you.')" />

  <div
    x-data="securityRows({ open: @js($viewModel->openSection(old('section'), session()->has('apiKey'))), keys: @js($viewModel->keys()) })"
    class="flex flex-col gap-8"
  >
    @if ($viewModel->showsProtectionNotice())
      <x-notice tone="warning" :title="__('Your password is the only thing protecting this account')">
        @if ($viewModel->passkeysAreAvailable())
          {{ __('Add a passkey or turn on two-factor authentication, so a leaked password is not enough to get in.') }}
        @else
          {{ __('Turn on two-factor authentication, so a leaked password is not enough to get in.') }}
        @endif

        <x-slot:action>
          <div class="flex flex-wrap gap-2">
            @if ($viewModel->passkeysAreAvailable())
              <x-button.secondary size="small" type="button" @click="reveal('passkeys')">{{ __('Add a passkey') }}</x-button.secondary>
            @endif

            <x-button.ghost size="small" type="button" @click="reveal('two-factor')">{{ __('Turn on two-factor') }}</x-button.ghost>
          </div>
        </x-slot:action>
      </x-notice>
    @endif

    @foreach ($viewModel->groups() as $group)
      <x-page-section :title="$group['title']" :description="$group['note']">
        <x-panel :flush="true">
          @foreach ($group['rows'] as $row)
            <div class="border-b border-hairline last:border-b-0">
              <h3>
                <button
                  type="button"
                  id="security-{{ $row['key'] }}-toggle"
                  aria-controls="security-{{ $row['key'] }}"
                  aria-labelledby="security-{{ $row['key'] }}-title"
                  aria-describedby="security-{{ $row['key'] }}-summary security-{{ $row['key'] }}-state"
                  aria-expanded="false"
                  x-bind:aria-expanded="isOpen('{{ $row['key'] }}') ? 'true' : 'false'"
                  @click="toggle('{{ $row['key'] }}')"
                  class="flex w-full cursor-pointer items-center gap-3 px-4 py-3.5 text-start font-sans transition-colors duration-(--duration-fast) ease-out hover:bg-hover focus-ring-inset"
                >
                  <span class="flex size-8 shrink-0 items-center justify-center rounded-md border border-hairline bg-card text-body">
                    <x-icon :name="$row['icon']" :size="18" :stroke-width="1.5" />
                  </span>

                  <span class="flex min-w-0 flex-1 flex-col">
                    <span id="security-{{ $row['key'] }}-title" class="text-base font-semibold text-ink">{{ $row['title'] }}</span>
                    <span id="security-{{ $row['key'] }}-summary" class="mt-px text-sm text-pretty text-muted">{{ $row['summary'] }}</span>
                  </span>

                  <span id="security-{{ $row['key'] }}-state" class="contents">
                    @if ($row['state'] !== null)
                      <x-badge>{{ $row['state'] }}</x-badge>
                    @endif
                  </span>

                  <x-icon
                    name="chevron-right"
                    :size="16"
                    class="shrink-0 text-muted"
                    x-bind:class="isOpen('{{ $row['key'] }}') && 'rotate-90'"
                  />
                </button>
              </h3>

              <div
                id="security-{{ $row['key'] }}"
                role="region"
                aria-labelledby="security-{{ $row['key'] }}-title"
                x-show="isOpen('{{ $row['key'] }}')"
                x-cloak
                @class(['border-t border-hairline' => $row['flush'], 'px-4 pt-1 pb-5 sm:ps-15' => ! $row['flush']])
              >
                @include($row['partial'], ['viewModel' => $viewModel])
              </div>
            </div>
          @endforeach
        </x-panel>
      </x-page-section>
    @endforeach
  </div>
</x-settings.page>
