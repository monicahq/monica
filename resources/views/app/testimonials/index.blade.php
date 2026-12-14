{{-- Where somebody shares a testimonial about Monica, and then follows it until it reaches the website. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Testimonials\TestimonialViewModel $viewModel --}}
@php
  $testimonial = $viewModel->testimonial();
  $destination = \App\Models\Testimonial::DESTINATION;
@endphp

<x-settings.page
  :title="$testimonial ? __('Your testimonial') : __('Share your experience')"
  :user="$viewModel->user()"
  current="testimonials"
>
  @if ($testimonial === null)
    <x-page-header
      :title="__('Share your experience')"
      :description="__('Enjoying Monica? We’d love to feature your testimonial on our website. A few words about how you use Monica can help others see how it might fit into their lives. Thanks for helping us spread the word!')"
    />

    @if ($errors->has('testimonial'))
      <x-notice tone="danger" class="mt-6">{{ $errors->first('testimonial') }}</x-notice>
    @endif
  @else
    @php
      $standing = $viewModel->standing();
    @endphp

    <x-page-header
      :title="__('Your testimonial')"
      :description="__('What you shared about Monica, and where it stands. Only you and the people who run this instance can see it until it is published.')"
    />

    <x-notice :tone="$standing['tone']" :title="$standing['title']" class="mt-6">{{ $standing['text'] }}</x-notice>

    <x-testimonial.card
      :testimonial="$testimonial"
      :title="$testimonial->isPublished() ? __('As it appears on :destination', ['destination' => $destination]) : __('As it would appear')"
      :subtitle="__('Submitted on :date', ['date' => $viewModel->submittedOn()])"
      :photo-url="$testimonial->hasPhoto() ? route('settings.testimonials.photo.show') : null"
      class="mt-6"
    />

    @php
      $editability = $viewModel->editability();
    @endphp

    @unless ($testimonial->isInTheRemovalQueue())
      <div class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-2">
        @if ($editability->allowed())
          <x-button.secondary :href="route('settings.testimonials.edit')">{{ __('Edit and resubmit') }}</x-button.secondary>
        @else
          <x-button.secondary type="button" aria-disabled="true" aria-describedby="edit-reason">{{ __('Edit and resubmit') }}</x-button.secondary>
          <p id="edit-reason" class="text-sm text-muted">{{ $editability->message() }}</p>
        @endif

        @if ($testimonial->isPublished() && $editability->allowed())
          <p class="text-sm text-muted">{{ __('Editing it takes this version off the website once an administrator removes it, and the new one is reviewed first.') }}</p>
        @endif
      </div>
    @endunless

    <x-page-section :title="__('Status')" :description="__('Where it stands, from submission to the website.')" class="mt-8">
      <x-panel :flush="true">
        <x-testimonial.progress :steps="$viewModel->steps()" class="p-6" />

        <p class="border-t border-hairline bg-sunken px-6 py-3.5 text-sm text-muted">{{ $viewModel->agreementLine() }}</p>
      </x-panel>
    </x-page-section>

    @if ($errors->has('testimonial'))
      <x-notice tone="danger" class="mt-6">{{ $errors->first('testimonial') }}</x-notice>
    @endif

    @unless ($testimonial->isInTheRemovalQueue())
      <x-delete-section :title="__('Withdraw your testimonial')" class="mt-8">
        @if ($testimonial->isPublished())
          <p>{{ __('This takes back your agreement now. Your testimonial is queued for removal from :destination, and it is deleted along with your photo once that is done. To share one again, you would submit a new testimonial.', ['destination' => $destination]) }}</p>
        @else
          <p>{{ __('Your testimonial and your photo are deleted straight away. To share one again, you would submit a new testimonial.') }}</p>
        @endif

        <x-slot:trigger>
          <x-delete-action
            :title="__('Withdraw your testimonial?')"
            :confirm="__('Withdraw it')"
            :label="__('Withdraw testimonial')"
            :action="route('settings.testimonials.destroy')"
          >
            @if ($testimonial->isPublished())
              <p>{{ __('Your agreement is taken back now, and the testimonial waits to be removed from :destination.', ['destination' => $destination]) }}</p>
            @else
              <p>{{ __('Your testimonial and its photo are deleted for good.') }}</p>
            @endif
          </x-delete-action>
        </x-slot:trigger>
      </x-delete-section>
    @endunless
  @endif

  @if ($testimonial === null || ($testimonial->isInTheRemovalQueue() && $viewModel->isOffered()))
    @if ($testimonial !== null)
      <h2 class="mt-8 text-lg font-semibold">{{ __('Share your experience') }}</h2>
    @endif

    <x-notice tone="quiet" icon="link" :title="__('Where it appears')" class="mt-6">
      {{ __('If it is approved, your testimonial can be shown on :destination. It stays private until then, and nothing goes public without your agreement below.', ['destination' => $destination]) }}
    </x-notice>

    @include('app.testimonials._form', ['viewModel' => $viewModel, 'method' => 'post', 'action' => route('settings.testimonials.create'), 'submitLabel' => __('Submit testimonial'), 'editing' => false])
  @endif
</x-settings.page>
