{{-- Whether the getting started guide stands in the corner of every screen. --}}
{{--
  SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var bool $showsGettingStartedGuide --}}
<x-page-section :title="__('Getting started guide')">
  <x-slot:help>
    <x-help
      :label="__('Help about the getting started guide')"
      :title="__('What happens to my progress?')"
      guide="account.preferences#the-getting-started-guide"
    >{{ __('It is kept while the guide is hidden, and what you do in the meantime still counts. When you show the guide again, it picks up where you are.') }}</x-help>
  </x-slot:help>

  <x-panel :flush="true">
    <x-row :title="__('Show the getting started guide')" :description="__('Eight steps to discover Monica, in the corner of every screen.')" icon="tasks">
      <x-slot:end>
        <x-form
          method="put"
          :action="route('settings.gettingStarted.update')"
          id="getting-started-form"
          x-target="getting-started-form getting-started"
          class="dim-when-busy"
        >
          <input type="hidden" name="shows_getting_started_guide" value="0" />

          <label for="shows-getting-started-guide" class="flex cursor-pointer items-center">
            <x-switch
              id="shows-getting-started-guide"
              name="shows_getting_started_guide"
              :checked="$showsGettingStartedGuide"
              :aria-label="__('Show the getting started guide')"
              x-on:change="$el.form.requestSubmit()"
            />
          </label>
        </x-form>
      </x-slot:end>
    </x-row>
  </x-panel>
</x-page-section>
