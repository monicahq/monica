{{-- Every request a key, a connected app or an assistant made on this account, newest first. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Settings\Account\Security\IntegrationCallsViewModel $viewModel --}}
<x-settings.page
  :title="__('Integration activity')"
  :user="$viewModel->user()"
  current="security"
  :back-href="route('settings.security.index')"
  :back-label="__('Back to security and access')"
>
  <x-page-header
    :title="__('Integration activity')"
    :description="__('See how connected applications and assistants access your Monica account, including what they read, change and request.')"
  />

  @if ($viewModel->hasAnyCall() || $viewModel->isFiltered())
    <form method="get" action="{{ route('settings.integrationCalls.index') }}" class="flex flex-wrap items-end gap-3">
      <div class="w-full sm:w-44">
        <x-select id="period" name="period" :label="__('Period')" size="small">
          @foreach ($viewModel->periodChoices() as $value => $label)
            <option value="{{ $value }}" @selected(($viewModel->filters()['period'] ?? 'all') === $value)>{{ $label }}</option>
          @endforeach
        </x-select>
      </div>

      <div class="w-full sm:w-36">
        <x-select id="protocol" name="protocol" :label="__('Protocol')" size="small">
          <option value="">{{ __('Every protocol') }}</option>

          @foreach ($viewModel->protocolChoices() as $value => $label)
            <option value="{{ $value }}" @selected($viewModel->filters()['protocol'] === $value)>{{ $label }}</option>
          @endforeach
        </x-select>
      </div>

      <div class="w-full sm:w-52">
        <x-select id="connection" name="connection" :label="__('Connection')" size="small">
          <option value="">{{ __('Every connection') }}</option>

          @foreach ($viewModel->connectionChoices() as $value => $label)
            <option value="{{ $value }}" @selected($viewModel->filters()['connection'] === $value)>{{ $label }}</option>
          @endforeach
        </x-select>
      </div>

      <div class="w-full sm:w-36">
        <x-select id="operation" name="operation" :label="__('Operation')" size="small">
          <option value="">{{ __('Every operation') }}</option>

          @foreach ($viewModel->operationChoices() as $value => $label)
            <option value="{{ $value }}" @selected($viewModel->filters()['operation'] === $value)>{{ $label }}</option>
          @endforeach
        </x-select>
      </div>

      <div class="w-full sm:w-44">
        <x-select id="result" name="result" :label="__('Result')" size="small">
          <option value="">{{ __('Every result') }}</option>

          @foreach ($viewModel->resultChoices() as $value => $label)
            <option value="{{ $value }}" @selected($viewModel->filters()['result'] === $value)>{{ $label }}</option>
          @endforeach
        </x-select>
      </div>

      <div class="w-full sm:w-52">
        <x-select id="operation_name" name="operation_name" :label="__('Tool or endpoint')" size="small">
          <option value="">{{ __('Every tool and endpoint') }}</option>

          @foreach ($viewModel->operationNameChoices() as $name)
            <option value="{{ $name }}" @selected($viewModel->filters()['operation_name'] === $name)>{{ $name }}</option>
          @endforeach
        </x-select>
      </div>

      <input type="hidden" name="size" value="{{ $viewModel->size() }}">

      <x-button type="submit" size="small">{{ __('Narrow the history') }}</x-button>

      @if ($viewModel->isFiltered())
        <x-link :href="route('settings.integrationCalls.index')">{{ __('Show everything') }}</x-link>
      @endif
    </form>
  @endif

  <x-list-panel
    :items="$viewModel->entries()"
    id="integration-calls"
    :paginator="$viewModel->entries()"
    :size="$viewModel->size()"
    :default="$viewModel->defaultSize()"
  >
    <x-slot:empty>
      @if ($viewModel->isFiltered())
        <x-empty-state :title="__('Nothing matches')" :href="route('settings.integrationCalls.index')" :link-label="__('Show everything')">
          <x-slot:icon>
            <x-icon name="search" :size="30" :stroke-width="1.4" />
          </x-slot:icon>

          {{ __('No request matches these filters. Widen the period or pick another protocol, connection, operation or result.') }}
        </x-empty-state>
      @else
        <x-empty-state :title="__('No application has reached your account yet')">
          <x-slot:icon>
            <x-icon name="timeline" :size="30" :stroke-width="1.4" />
          </x-slot:icon>

          {{ __('When an API key, a connected app or an assistant makes a request, it lands here, with who made it and what happened.') }}
        </x-empty-state>
      @endif
    </x-slot:empty>

    @foreach ($viewModel->days() as $day)
      <section aria-labelledby="integration-day-{{ $loop->index }}">
        <div class="flex items-baseline gap-2.5 border-b border-hairline bg-card px-4 py-2.5">
          <h2 id="integration-day-{{ $loop->index }}" class="text-sm font-semibold text-ink">{{ $day['label'] }}</h2>
          <span class="text-xs text-muted">{{ $day['count'] }}</span>
        </div>

        @foreach ($day['rows'] as $row)
          @include('app.settings.account.security._integration-call-row', ['row' => $row])
        @endforeach
      </section>
    @endforeach
  </x-list-panel>

  <div class="flex flex-col gap-1 text-sm text-muted">
    <p>{{ __('Only the identifiers a request named are kept. Nothing it sent or received is recorded.') }}</p>
    <p>{{ $viewModel->retention() }}</p>
  </div>
</x-settings.page>
