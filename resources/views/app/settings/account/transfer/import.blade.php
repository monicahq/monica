{{-- One import: what the file holds, where it goes, how far it is, and what became of each thing. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Settings\Account\Transfer\AccountImportViewModel $viewModel --}}
<x-settings.page :title="$viewModel->title()" :user="$viewModel->user()" current="import" :crumbs="$viewModel->breadcrumb()">
  <div id="import" class="flex flex-col gap-7">
    <x-page-header :title="$viewModel->title()" class="max-w-prose" />

    <div role="status" aria-live="polite" class="flex flex-col gap-2.5">
      <p class="text-sm text-pretty text-ink">{{ $viewModel->statusSentence() }}</p>

      @if ($viewModel->isMoving())
        <progress max="100" value="{{ $viewModel->progressPercent() }}" class="h-2 w-full max-w-prose" aria-label="{{ __('Progress of the import') }}"></progress>

        <div x-data="{ timer: null, init() { this.timer = setInterval(() => this.$ajax('{{ $viewModel->refreshUrl() }}', { target: 'import' }), 4000) }, destroy() { clearInterval(this.timer) } }"></div>
      @endif
    </div>

    @if ($viewModel->isRefused())
      <x-notice tone="danger" :title="__('This file cannot be imported')">
        {{ $viewModel->refusal() }}

        <span class="mt-1 block text-xs text-muted">{{ __('Nothing was written. Upload another file from the previous screen.') }}</span>
      </x-notice>
    @endif

    @if ($viewModel->isRead())
      <x-page-section :title="__('What the file holds')" :description="__('Counted as the file has it. What will not come over is listed with each kind.')">
        <x-detail-list>
          @foreach ($viewModel->summary() as $row)
            <x-detail-list.row :label="$row['label']">
              {{ $row['found'] }}
              @if ($row['left_out'] > 0)
                <span class="text-xs text-muted">{{ trans_choice('(:count will not come over)|(:count will not come over)', $row['left_out']) }}</span>
              @endif
            </x-detail-list.row>
          @endforeach
        </x-detail-list>
      </x-page-section>

      @if ($viewModel->reasonsForLeavingOut() !== [])
        <x-page-section :title="__('Why some things will not come over')">
          <x-detail-list>
            @foreach ($viewModel->reasonsForLeavingOut() as $row)
              <x-detail-list.row :label="$row['reason']">{{ $row['count'] }}</x-detail-list.row>
            @endforeach
          </x-detail-list>
        </x-page-section>
      @endif

      @if ($viewModel->vaultsImportedIntoBefore() !== [])
        <x-notice tone="warning" :title="__('This file was imported before')">
          {{ __('It already came into :vaults. Importing it again adds a second copy of everything it holds.', ['vaults' => implode(', ', $viewModel->vaultsImportedIntoBefore())]) }}
        </x-notice>
      @endif

      <x-page-section :title="__('Where the file goes')">
        <x-panel>
          <div x-data="{ vault: @js($viewModel->chosenVault()) }">
            <x-form method="put" :action="$viewModel->startUrl()" class="flex flex-col gap-4">
              @if ($viewModel->holdsSeveralVaults())
                <p class="text-sm text-pretty text-ink">{{ __('This file holds several vaults, and each one arrives as a new vault of its own.') }}</p>

                <x-error :messages="$errors->get('vault')" />
              @elseif ($viewModel->boundVault() !== null)
                <x-detail-list>
                  <x-detail-list.row :label="__('Vault')">{{ $viewModel->boundVault() }}</x-detail-list.row>
                </x-detail-list>

                <x-error :messages="$errors->get('vault')" />

                @foreach ($viewModel->contactsAlreadyHeld() as $held)
                  <fieldset class="flex flex-col gap-2">
                    <legend class="mb-2 text-sm text-pretty text-ink">{{ trans_choice(':count person of this file is already in :vault. What should happen to them?|:count people of this file are already in :vault. What should happen to them?', $held['count'], ['vault' => $held['vault']]) }}</legend>

                    <x-option-row type="radio" id="add_contacts_already_held_no" name="add_contacts_already_held" value="0" :checked="! old('add_contacts_already_held')">{{ __('Leave them out') }}</x-option-row>
                    <x-option-row type="radio" id="add_contacts_already_held_yes" name="add_contacts_already_held" value="1" :checked="(bool) old('add_contacts_already_held')">{{ __('Add them again as new contacts') }}</x-option-row>
                  </fieldset>
                @endforeach
              @else
                <x-select id="vault" name="vault" :label="__('Vault')" :error="$errors->get('vault')" x-model="vault">
                  <option value="">{{ __('A new vault') }}</option>
                  @foreach ($viewModel->vaults() as $vault)
                    <option value="{{ $vault['id'] }}" @selected($viewModel->chosenVault() === (string) $vault['id'])>{{ $vault['name'] }}</option>
                  @endforeach
                </x-select>

                <fieldset x-show="vault === ''" :disabled="vault !== ''" class="flex flex-col gap-4">
                  <x-input
                    id="vault_name"
                    name="vault_name"
                    :label="__('Name of the new vault')"
                    :value="old('vault_name', $viewModel->sourceName())"
                    :error="$errors->get('vault_name')"
                  />
                </fieldset>

                @foreach ($viewModel->contactsAlreadyHeld() as $held)
                  <fieldset x-show="vault === '{{ $held['vault_id'] }}'" :disabled="vault !== '{{ $held['vault_id'] }}'" class="flex flex-col gap-2">
                    <legend class="mb-2 text-sm text-pretty text-ink">{{ trans_choice(':count person of this file is already in :vault. What should happen to them?|:count people of this file are already in :vault. What should happen to them?', $held['count'], ['vault' => $held['vault']]) }}</legend>

                    <x-option-row type="radio" id="add_contacts_already_held_no_{{ $held['vault_id'] }}" name="add_contacts_already_held" value="0" :checked="! old('add_contacts_already_held')">{{ __('Leave them out') }}</x-option-row>
                    <x-option-row type="radio" id="add_contacts_already_held_yes_{{ $held['vault_id'] }}" name="add_contacts_already_held" value="1" :checked="(bool) old('add_contacts_already_held')">{{ __('Add them again as new contacts') }}</x-option-row>
                  </fieldset>
                @endforeach

                @if (! $viewModel->isVCardFile())
                  @php
                    $contactsOfTheFile = $viewModel->contactsOfTheFile();
                    $chosenMe = $viewModel->chosenMe();
                    $meErrorId = $errors->has('me') ? 'me-error' : null;
                    $meDescribedBy = trim('me-help '.($meErrorId ?? ''));
                  @endphp

                  <div
                    x-data="importContactPicker({
                      id: 'me',
                      contacts: @js($contactsOfTheFile),
                      labels: @js(['none' => __('None of them is me'), 'nothingMatches' => __('Nothing matches')]),
                      value: @js($chosenMe),
                    })"
                    class="flex flex-col gap-1.5"
                  >
                    <x-label for="me" :value="__('Which of these contacts is you')" id="me-label" />

                    <template x-if="true">
                      <input type="hidden" name="me" :value="value" />
                    </template>

                    <noscript>
                      <select id="me-fallback" name="me" aria-labelledby="me-label" aria-describedby="{{ $meDescribedBy }}" @if ($meErrorId) aria-invalid="true" @endif class="h-9 w-full appearance-none rounded-md border border-hairline-strong bg-input px-3 text-[16px] text-ink focus-ring-field sm:text-base">
                        <option value="" @selected($chosenMe === '')>{{ __('None of them is me') }}</option>
                        @foreach ($contactsOfTheFile as $contact)
                          <option value="{{ $contact['uuid'] }}" @selected($chosenMe === $contact['uuid'])>{{ $contact['name'] }}</option>
                        @endforeach
                      </select>
                    </noscript>

                    <div x-cloak>
                      <x-searchable-list id="me" label-id="me-label" :search-label="__('Search')" width="trigger" :invalid="$meErrorId !== null" :described-by="$meDescribedBy">
                        <x-slot:trigger class="focus-ring-field relative flex h-9 w-full cursor-pointer items-center gap-2.5 rounded-md border border-hairline-strong bg-input pe-8.5 ps-3 text-start text-[16px] text-ink transition duration-(--duration-fast) ease-out hover:border-muted-soft sm:text-base">
                          <span class="truncate" x-text="chosenLabel"></span>

                          <x-icon
                            name="chevron-down"
                            :size="16"
                            :stroke-width="1.5"
                            class="pointer-events-none absolute top-1/2 end-3 -translate-y-1/2 text-muted"
                          />
                        </x-slot:trigger>

                        <x-slot:option>
                          <span class="flex w-3.5 items-center justify-center" aria-hidden="true">
                            <span x-show="value === option.value"><x-icon name="check" :size="13" :stroke-width="1.9" /></span>
                          </span>
                          <span class="min-w-0 flex-1 truncate" x-text="option.label"></span>
                        </x-slot:option>

                        <x-slot:footer>
                          <p x-show="groups.length === 0" class="px-3 pb-3 text-sm text-muted" aria-hidden="true">{{ __('Nothing matches') }}</p>
                        </x-slot:footer>
                      </x-searchable-list>

                      <p class="sr-only" aria-live="polite" x-text="noMatchLine"></p>
                    </div>

                    <p id="me-help" class="text-xs text-muted">{{ __('That contact joins you in the vault. Nothing you already have on yourself is overwritten.') }}</p>

                    <x-error :id="$meErrorId" :messages="$errors->get('me')" />
                  </div>
                @endif
              @endif

              @if ($viewModel->storageNote() !== null)
                <p class="text-xs text-pretty text-muted">{{ $viewModel->storageNote() }}</p>
              @endif

              <div>
                <x-button>{{ __('Start the import') }}</x-button>
              </div>
            </x-form>
          </div>
        </x-panel>
      </x-page-section>
    @endif

    @if ($viewModel->isCompleted())
      <x-page-section :title="__('What came over')">
        <x-panel flush>
          <table class="w-full text-sm">
            <caption class="sr-only">{{ __('What came over, kind by kind') }}</caption>
            <thead>
              <tr class="border-b border-hairline text-left rtl:text-right text-xs text-muted">
                <th scope="col" class="px-4 py-2.5 font-medium">{{ __('Kind') }}</th>
                <th scope="col" class="px-4 py-2.5 text-end font-medium">{{ __('Came over') }}</th>
                <th scope="col" class="px-4 py-2.5 text-end font-medium">{{ __('Left out') }}</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($viewModel->report() as $row)
                <tr class="border-b border-hairline last:border-b-0">
                  <th scope="row" class="px-4 py-2.5 text-start font-normal text-ink">{{ $row['label'] }}</th>
                  <td class="px-4 py-2.5 text-end text-ink">{{ $row['imported'] }}</td>
                  <td class="px-4 py-2.5 text-end text-ink">{{ $row['left_out'] }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </x-panel>
      </x-page-section>

      @if ($viewModel->leftOut() !== [])
        <x-page-section :title="__('Left out, and why')" :description="$viewModel->leftOutListNote()">
          <x-panel flush>
            <ul class="flex flex-col">
              @foreach ($viewModel->leftOut() as $item)
                <li class="flex flex-col gap-0.5 border-b border-hairline px-4 py-2.5 last:border-b-0">
                  <span class="text-sm text-ink">{{ $item['kind'] }}@if ($item['name'] !== '') · {{ $item['name'] }}@endif</span>
                  <span class="text-xs text-pretty text-muted">{{ $item['reason'] }}</span>
                </li>
              @endforeach
            </ul>
          </x-panel>
        </x-page-section>
      @endif

      @if ($viewModel->vaultUrl() !== null)
        <div>
          <x-link :href="$viewModel->vaultUrl()">{{ __('Open the vault') }}</x-link>
        </div>
      @endif
    @endif

    @if ($viewModel->isRead() || $viewModel->isRefused())
      <x-delete-action
        :title="__('Discard this import?')"
        :confirm="__('Discard it')"
        :action="$viewModel->cancelUrl()"
        :label="__('Discard this import')"
      >
        <p>{{ __('The uploaded file is deleted. Nothing was written to any vault.') }}</p>
      </x-delete-action>
    @endif

    @if ($viewModel->isWriting())
      <x-delete-action
        :title="__('Stop this import?')"
        :confirm="__('Stop and undo it')"
        :action="$viewModel->cancelUrl()"
        :label="__('Stop the import')"
      >
        <p>{{ __('Everything it has written so far is removed, and your account is left as it was before it started.') }}</p>
      </x-delete-action>
    @endif
  </div>
</x-settings.page>
