{{-- The Keep in touch tab of a vault dashboard: the first people it may be time to reconnect with. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var \App\ViewModels\Vaults\VaultDashboardKeepInTouch $keepInTouch
  @var string $row
--}}
<p class="text-sm text-pretty text-muted">{{ __('People you might want to reconnect with, the longest waiting first.') }}</p>

<x-panel :flush="true">
  @if ($keepInTouch->count() === 0)
    <x-empty-state :title="__('You’re all caught up')">
      {{ __('Nobody is waiting for you to reconnect. Monica will show people here when it is time.') }}
    </x-empty-state>
  @else
    <ul>
      @foreach ($keepInTouch->rows() as $person)
        <li>
          <a href="{{ $person->url() }}" data-turbo="true" class="{{ $row }}">
            <x-contact-avatar :name="$person->name()" :url="$person->avatarUrl()" :size="32" alt="" />

            <span class="flex min-w-0 flex-1 flex-col">
              <span class="truncate font-semibold">{{ $person->name() }}</span>
              <span class="text-sm text-muted">{{ __('Last in touch: :when', ['when' => $person->sinceLastInTouch()]) }}</span>
            </span>

            <x-badge :tone="$person->tone()">{{ $person->standing() }}</x-badge>
          </a>
        </li>
      @endforeach
    </ul>
  @endif

  <x-slot:footer>
    <div class="flex flex-wrap items-center justify-between gap-3">
      @if ($keepInTouch->moreLine() !== null)
        <span class="text-sm text-muted">{{ $keepInTouch->moreLine() }}</span>
      @endif

      <x-link :href="$keepInTouch->url()" :turbo="true" class="ms-auto">{{ __('Open Keep in touch') }}</x-link>
    </div>
  </x-slot:footer>
</x-panel>
