{{-- The smart lists of a vault, in the order the sidebar shows them, to drag into a new one. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\Models\Vault $vault --}}
{{-- @var \App\Models\User $user --}}
{{-- @var \Illuminate\Database\Eloquent\Collection<int, \App\Models\SmartList> $smartLists --}}
<x-shell :title="__('Reorder smart lists')">
  <x-slot:breadcrumb>
    <x-breadcrumb.vault :vault="$vault" :items="[['label' => __('Smart lists'), 'url' => route('smartLists.index', $vault)], ['label' => __('Reorder smart lists')]]" />
  </x-slot:breadcrumb>

  <x-slot:sidebar>
    <x-vault.sidebar :user="$user" :vault="$vault" current="smart-lists-order" />
  </x-slot:sidebar>

  <x-page-header :title="__('Reorder smart lists')" />

  <x-panel :flush="true">
    <div x-data="sortableRows" data-sortable>
      @forelse ($smartLists as $smartList)
        @php($action = route('smartLists.position.update', [$vault, $smartList]))
        @php($moved = session('moved') === $smartList->uuid)
        <x-sortable-row :row-id="$smartList->id" :action="$action" target="_top">
          <a href="{{ route('smartLists.show', [$vault, $smartList]) }}" data-turbo="true" class="flex-1 text-sm font-semibold text-ink focus-ring">{{ $smartList->name }}</a>

          @if (! $loop->first)
            <x-form method="put" :action="$action">
              <input type="hidden" name="position" value="{{ $loop->iteration - 1 }}" />
              <x-icon-button type="submit" icon="chevron-up" :label="__('Move :name up', ['name' => $smartList->name])" :autofocus="$moved && (session('direction') === 'up' || $loop->last)" />
            </x-form>
          @endif

          @if (! $loop->last)
            <x-form method="put" :action="$action">
              <input type="hidden" name="position" value="{{ $loop->iteration + 1 }}" />
              <x-icon-button type="submit" icon="chevron-down" :label="__('Move :name down', ['name' => $smartList->name])" :autofocus="$moved && (session('direction') === 'down' || $loop->first)" />
            </x-form>
          @endif
        </x-sortable-row>
      @empty
        <p class="p-4 text-sm text-muted">{{ __('No smart list yet') }}</p>
      @endforelse
    </div>
  </x-panel>
</x-shell>
