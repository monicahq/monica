{{-- One testimonial in the administrators' list: who wrote it, what, and how to open it. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var array{uuid: string, url: string, name: string, account: string, body: string, label: string|null, labelTone: string, meta: string, isRemoval: bool, deleted: bool} $row --}}
<div class="flex flex-wrap items-start gap-x-4 gap-y-3 border-b border-hairline-soft px-4 py-4 last:border-b-0">
  <x-avatar-initials :name="$row['name']" :size="40" />

  <div class="flex min-w-60 flex-1 flex-col gap-1">
    <p class="flex min-w-0 flex-wrap items-baseline gap-x-3 gap-y-0.5">
      <span class="text-base font-semibold text-ink">{{ $row['name'] }}</span>
      <span class="text-sm text-muted">{{ $row['account'] }}</span>
    </p>
    <p class="max-w-reading text-base text-pretty whitespace-pre-line text-body">{{ $row['body'] }}</p>
    <p class="text-sm text-muted">{{ $row['meta'] }}</p>
  </div>

  <div class="ms-auto flex items-center gap-2.5">
    @if ($row['label'])
      <x-badge :tone="$row['labelTone']">{{ $row['label'] }}</x-badge>
    @endif

    @if ($row['isRemoval'])
      <x-delete-action
        :title="__('Delete the testimonial of :name for good?', ['name' => $row['name']])"
        :confirm="__('Delete testimonial')"
        :label="__('Confirm removal')"
        :trigger-label="__('Confirm the removal of the testimonial of :name', ['name' => $row['name']])"
        :action="route('admin.testimonials.destroy', $row['uuid'])"
        variant="secondary"
        size="small"
      >
        <p>{{ __('This deletes the text and the photo. Check that it is gone from :destination first.', ['destination' => \App\Models\Testimonial::DESTINATION]) }}</p>
      </x-delete-action>
    @else
      <x-button.secondary :href="$row['url']" size="small" :aria-label="__('Review the testimonial of :name', ['name' => $row['name']])">{{ __('Review') }}</x-button.secondary>
    @endif
  </div>
</div>
