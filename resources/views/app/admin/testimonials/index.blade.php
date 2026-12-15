{{-- The testimonials the administrators work through: the five views of the queue, oldest first. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Admin\TestimonialQueueViewModel $viewModel --}}
<x-admin-layout :title="__('Testimonials')">
  <x-page-header
    :title="__('Testimonials')"
    :description="__('What people on this instance wrote about Monica. Read each one, decide whether it can be shown, and track what is on :destination.', ['destination' => \App\Models\Testimonial::DESTINATION])"
  />

  <x-tabs :aria-label="__('Views')">
    @foreach ($viewModel->views() as $view)
      <x-tabs.item :href="$view['url']" :selected="$view['selected']" :count="$view['count']" :count-label="$view['countLabel']">{{ $view['label'] }}</x-tabs.item>
    @endforeach
  </x-tabs>

  @if ($viewModel->removalBanner())
    <x-notice tone="warning" icon="bell" :title="__('These are still on :destination', ['destination' => \App\Models\Testimonial::DESTINATION])">
      {{ __('Their authors took back their agreement. Remove each one from the website, then confirm here. Confirming deletes the testimonial and its photo for good.') }}
    </x-notice>
  @endif

  <section aria-labelledby="queue-title" class="flex min-w-0 flex-col gap-2.5">
    <div class="flex flex-wrap items-baseline gap-x-3 gap-y-1 px-0.5">
      <h2 id="queue-title" class="text-section-title text-ink">{{ $viewModel->viewLabel() }}</h2>
      <p class="text-sm text-muted">{{ $viewModel->countLine() }}</p>
    </div>

    <x-list-panel
      :items="$viewModel->rows()"
      id="testimonials"
      :paginator="$viewModel->requests()"
      :size="$viewModel->size()"
      :default="$viewModel->defaultSize()"
    >
      <x-slot:empty>
        <x-empty-state :title="$viewModel->emptyTitle()">
          <x-slot:icon>
            <x-icon name="journal" :size="30" :stroke-width="1.4" />
          </x-slot:icon>

          {{ $viewModel->emptyBody() }}
        </x-empty-state>
      </x-slot:empty>

      @foreach ($viewModel->rows() as $row)
        @include('app.admin.testimonials._row', ['row' => $row])
      @endforeach
    </x-list-panel>
  </section>
</x-admin-layout>
