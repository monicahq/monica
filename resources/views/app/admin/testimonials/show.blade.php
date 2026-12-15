{{-- One testimonial as an administrator reads it: the words, the decision that is open, what goes on the website. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Admin\TestimonialReviewViewModel $viewModel --}}
@php
  $testimonial = $viewModel->testimonial();
  $destination = \App\Models\Testimonial::DESTINATION;
  $publication = $viewModel->publication();
@endphp

<x-admin-layout :title="$testimonial->display_name">
  <x-breadcrumb :items="[
    ['label' => __('Testimonials'), 'url' => route('admin.testimonials.index')],
    ['label' => $viewModel->viewLabel(), 'url' => $viewModel->backUrl()],
    ['label' => $testimonial->display_name],
  ]" />

  <header class="flex flex-col gap-2.5">
    <div class="flex flex-wrap items-center gap-x-3 gap-y-2">
      <h1 class="text-page-title text-pretty text-ink">{{ $testimonial->display_name }}</h1>
      <x-testimonial.status :moderation="$testimonial->moderation_status" :publication="$testimonial->publication_status" />
    </div>

    <p class="max-w-reading text-base text-pretty text-body">{{ $viewModel->description() }}</p>
  </header>

  @if ($errors->has('testimonial'))
    <x-notice tone="danger" role="alert">{{ $errors->first('testimonial') }}</x-notice>
  @endif

  <x-testimonial.card
    :testimonial="$testimonial"
    :title="__('Testimonial')"
    :photo-url="$testimonial->hasPhoto() ? route('admin.testimonials.photo.show', $testimonial) : null"
  />

  <div class="grid items-start gap-8 lg:grid-cols-2">
    <div class="flex min-w-0 flex-col gap-8">
      @if ($viewModel->isPending())
        <x-page-section :title="__('Decision')" :description="__('Approving does not publish it.')">
          <x-panel>
            <div class="flex flex-col gap-5">
              <x-form method="post" :action="route('admin.testimonials.approval.create', $testimonial)" class="flex flex-wrap items-center justify-between gap-4">
                <input type="hidden" name="version" value="{{ $testimonial->version }}" />

                <div class="min-w-50 flex-1">
                  <h3 class="text-base font-semibold text-ink">{{ __('Approve') }}</h3>
                  <p class="text-sm text-pretty text-muted">{{ __('It becomes available to publish. :name gets an email.', ['name' => $viewModel->authorName()]) }}</p>
                </div>

                <x-button>{{ __('Approve testimonial') }}</x-button>
              </x-form>

              <x-form method="post" :action="route('admin.testimonials.rejection.create', $testimonial)" class="flex flex-col gap-3 border-t border-hairline pt-5">
                <input type="hidden" name="version" value="{{ $testimonial->version }}" />

                <div>
                  <h3 class="text-base font-semibold text-ink">{{ __('Reject') }}</h3>
                  <p class="text-sm text-pretty text-muted">{{ __('A reason is required, and :name will read it. They can edit and send it again.', ['name' => $viewModel->authorName()]) }}</p>
                </div>

                <x-textarea
                  id="reason"
                  :label="__('Reason shown to :name', ['name' => $viewModel->authorName()])"
                  :value="old('reason')"
                  :placeholder="__('What would need to change for this to be approved?')"
                  :error="$errors->get('reason')"
                  :rows="4"
                  maxlength="1000"
                  required
                />

                <div><x-button.secondary>{{ __('Reject testimonial') }}</x-button.secondary></div>
              </x-form>
            </div>
          </x-panel>
        </x-page-section>
      @endif

      @if ($viewModel->isApprovedAndUnpublished() || $testimonial->isPublished())
        <x-page-section :title="__('For the website')" :description="__('Only what is public. No email address, no account details.')">
          <x-panel :flush="true">
            <pre class="m-4 overflow-x-auto rounded-md border border-hairline bg-sunken p-4 font-mono text-sm whitespace-pre-wrap break-words text-ink select-all">{{ $viewModel->forTheWebsite() }}</pre>

            <div class="flex flex-wrap gap-2 border-t border-hairline bg-card px-4 py-3">
              <x-copy-button :text="$viewModel->forTheWebsite()" :label="__('Copy')" :failure="__('It could not be copied. Select it and copy it by hand.')" variant="secondary" />

              @if ($testimonial->hasPhoto())
                <x-button.secondary :href="route('admin.testimonials.photo.show', $testimonial)" size="small">{{ __('Download photo') }}</x-button.secondary>
              @endif
            </div>
          </x-panel>
        </x-page-section>
      @endif

      @if ($viewModel->isApprovedAndUnpublished())
        <x-page-section :title="__('Publication')">
          <x-notice tone="quiet" :title="__('Publishing is manual')">
            {{ __('Add it to :destination yourself, then mark it as published here so the person and your team can see where it stands.', ['destination' => $destination]) }}
          </x-notice>

          @if ($publication->allowed())
            <x-form method="post" :action="route('admin.testimonials.publication.create', $testimonial)">
              <input type="hidden" name="version" value="{{ $testimonial->version }}" />
              <x-button>{{ __('Mark as published') }}</x-button>
            </x-form>
          @else
            <div class="flex flex-col gap-2">
              <div><x-button type="button" aria-disabled="true" aria-describedby="publication-reason">{{ __('Mark as published') }}</x-button></div>
              <p id="publication-reason" class="text-sm text-pretty text-muted">{{ $publication->message() }}</p>
            </div>
          @endif
        </x-page-section>
      @endif
    </div>

    <div class="flex min-w-0 flex-col gap-8">
      <x-page-section :title="__('Details')">
        <x-panel :flush="true">
          <x-detail-list>
            @foreach ($viewModel->details() as $detail)
              <x-detail-list.row :label="$detail['label']">
                {{ $detail['value'] }}
                @if ($detail['detail'])
                  <span class="block text-sm text-muted">{{ $detail['detail'] }}</span>
                @endif
              </x-detail-list.row>
            @endforeach
          </x-detail-list>
        </x-panel>
      </x-page-section>

      <x-page-section :title="__('Activity')">
        <x-panel :flush="true">
          <ol class="divide-y divide-hairline">
            @foreach ($viewModel->activity() as $event)
              <li class="flex items-start justify-between gap-4 px-4 py-3.5">
                <div>
                  <p class="text-base font-semibold text-ink">{{ $event['title'] }}</p>
                  <p class="text-sm text-muted">{{ $event['text'] }}</p>
                </div>

                <span class="shrink-0 text-sm text-muted">{{ $event['when'] }}</span>
              </li>
            @endforeach
          </ol>
        </x-panel>
      </x-page-section>
    </div>
  </div>
</x-admin-layout>
