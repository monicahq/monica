{{-- Every person of a vault in the lane of how often to keep in touch with them, moved by drag or by menu. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Vaults\KeepInTouchBoardViewModel $viewModel --}}
@php
  $vault = $viewModel->vault();
  $lanes = $viewModel->lanes();
  $targets = 'keep-in-touch-board keep-in-touch-status';
@endphp
<x-shell :title="$viewModel->title()" full-width>
  <x-slot:breadcrumb>
    <x-breadcrumb.vault :vault="$vault" :items="[['label' => __('Keep in touch')]]" />
  </x-slot:breadcrumb>

  <x-slot:sidebar>
    <x-vault.sidebar :user="$viewModel->user()" :vault="$vault" current="keep-in-touch" />
  </x-slot:sidebar>

  @if ($viewModel->holdsNoContact())
    <div class="flex min-w-0 flex-col gap-8">
      <x-page-header
        :title="$viewModel->title()"
        :description="__('Put each person in a column to say how often you want to reconnect. Monica suggests the next moment from when you were last in touch.')"
      />

      @include('app.vaults.keep-in-touch._empty', ['viewModel' => $viewModel])
    </div>
  @else
    <div x-data="keepInTouchBoard('undecided')" @ajax:merged="focusMoved($event)" class="flex min-w-0 flex-col gap-5">
      <div class="flex flex-wrap items-end justify-between gap-4">
        <x-page-header
          :title="$viewModel->title()"
          :description="__('Put each person in a column to say how often you want to reconnect. Monica suggests the next moment from when you were last in touch.')"
        />

        <form method="get" action="{{ $viewModel->boardUrl() }}" x-target.nofocus="keep-in-touch-board" role="search" class="w-full sm:w-70">
          <x-input
            type="search"
            id="keep-in-touch-filter"
            name="query"
            size="small"
            :label="__('Filter people')"
            :placeholder="__('A name or a nickname')"
            :value="$viewModel->query()"
            autocomplete="off"
            @input.debounce.300ms="$el.form.requestSubmit()"
          />
        </form>
      </div>

      @include('app.vaults.keep-in-touch._status', ['viewModel' => $viewModel, 'targets' => $targets])

      <div id="keep-in-touch-board" class="flex min-w-0 flex-col gap-3">
        <div role="group" aria-label="{{ __('Columns') }}" class="-mx-1 flex gap-2 overflow-x-auto px-1 pb-1 md:hidden">
          @foreach ($lanes as $lane)
            <x-chip
              :count="$lane['count']"
              :selected="$lane['lane'] === \App\Enums\KeepInTouchLaneEnum::Undecided"
              x-bind:aria-pressed="phoneLane === @js($lane['lane']->value) ? 'true' : 'false'"
              @click="phoneLane = @js($lane['lane']->value)"
              class="shrink-0"
            >{{ $lane['title'] }}</x-chip>
          @endforeach
        </div>

        <div class="flex min-w-0 flex-col gap-3 md:flex-row md:items-start md:overflow-x-auto md:pb-5">
          @foreach ($lanes as $lane)
            @include('app.vaults.keep-in-touch._lane', [
              'lane' => $lane,
              'viewModel' => $viewModel,
              'targets' => $targets,
            ])
          @endforeach
        </div>
      </div>

      <form method="post" action="" x-ref="moveForm" x-target.nofocus="{{ $targets }}" class="hidden">
        @csrf
        <input type="hidden" name="_method" value="put" />
        <input type="hidden" name="lane" value="" />
        <input type="hidden" name="query" value="" />
      </form>

      @include('app.vaults.keep-in-touch._confirm', ['targets' => $targets])
    </div>
  @endif
</x-shell>
