{{-- Where an author edits their testimonial and sends it for review again. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Testimonials\TestimonialViewModel $viewModel --}}
@php
  $testimonial = $viewModel->testimonial();
@endphp

<x-settings.page
  :title="__('Edit your testimonial')"
  :user="$viewModel->user()"
  current="testimonials"
  :back-href="route('settings.testimonials.index')"
  :back-label="__('Back to your testimonial')"
>
  <x-page-header
    :title="__('Edit your testimonial')"
    :description="$testimonial->isPublished()
      ? __('Your current version stays on :destination until an administrator removes it. The new one is reviewed first, and you agree to its publication again below.', ['destination' => \App\Models\Testimonial::DESTINATION])
      : __('Sending it again puts it back at the start of the review, and you agree to its publication again below.')"
  />

  @if ($errors->has('testimonial'))
    <x-notice tone="danger" class="mt-6">{{ $errors->first('testimonial') }}</x-notice>
  @endif

  @include('app.testimonials._form', ['viewModel' => $viewModel, 'method' => 'put', 'action' => route('settings.testimonials.update'), 'submitLabel' => __('Send for review'), 'editing' => true])
</x-settings.page>
