{{-- The profiles that name somebody, such as the animal they look after, each leading to its page. --}}
{{--
  SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Vaults\ContactProfilesBlock $profiles --}}
@php
  $types = $profiles->types();
@endphp
<x-panel :title="__('Profiles')" icon="pet" :flush="true" x-data="{ types: [] }">
  @if ($types !== [])
    <div role="group" aria-label="{{ __('Kinds of profile') }}" class="flex flex-wrap gap-2 border-b border-hairline px-4 py-3">
      <x-chip :selected="true" :count="count($profiles->profiles())" x-bind:aria-pressed="types.length === 0 ? 'true' : 'false'" @click="types = []">
        {{ __('All') }}
      </x-chip>

      @foreach ($types as $type)
        <x-chip
          :count="$type['count']"
          x-bind:aria-pressed="types.includes('{{ $type['id'] }}') ? 'true' : 'false'"
          @click="types = types.includes('{{ $type['id'] }}') ? types.filter((id) => id !== '{{ $type['id'] }}') : [...types, '{{ $type['id'] }}']"
        >
          {{ $type['name'] }}
        </x-chip>
      @endforeach
    </div>
  @endif

  <ul role="list" class="-mt-px list-none">
    @foreach ($profiles->profiles() as $profile)
      <li x-show="types.length === 0 || types.includes('{{ $profile['typeId'] }}')" class="border-t border-hairline">
        <a href="{{ $profile['url'] }}" data-turbo="true" class="flex items-center gap-2.5 px-4 py-2 no-underline transition-colors duration-(--duration-fast) ease-out hover:bg-hover focus-ring-inset">
          <x-entity-icon :name="$profile['icon']" :size="16" class="text-muted" />

          <span class="min-w-0 flex-1">
            <span class="block truncate text-sm font-semibold text-ink">{{ $profile['name'] }}</span>
            <span class="block text-xs text-pretty text-muted">{{ $profile['type'] }} · {{ $profile['detail'] }}</span>
          </span>
        </a>
      </li>
    @endforeach
  </ul>
</x-panel>
