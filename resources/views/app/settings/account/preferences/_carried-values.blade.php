{{-- The values a row does not own. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var \App\ViewModels\Settings\Account\Preferences\PreferencesViewModel $viewModel
  @var string $owns
--}}
@unless($owns === 'locale')
  <input type="hidden" name="locale" value="{{ $viewModel->locale() }}" />
@endunless

@unless($owns === 'time_format')
  <input type="hidden" name="time_format" value="{{ $viewModel->timeFormat()->value }}" />
@endunless

@unless($owns === 'date_format')
  <input type="hidden" name="date_format" value="{{ $viewModel->dateFormat()?->value }}" />
@endunless

@unless($owns === 'number_format')
  <input type="hidden" name="number_format" value="{{ $viewModel->numberFormat()?->value }}" />
@endunless

@unless($owns === 'uses_readable_addresses')
  <input type="hidden" name="uses_readable_addresses" value="{{ $viewModel->usesReadableAddresses() ? '1' : '0' }}" />
@endunless

@unless($owns === 'uses_gravatar')
  <input type="hidden" name="uses_gravatar" value="{{ $viewModel->usesGravatar() ? '1' : '0' }}" />
@endunless
