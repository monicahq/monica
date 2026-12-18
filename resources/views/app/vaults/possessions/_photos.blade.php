{{-- A possession's photos: one shown large, the others beside it, and adding, promoting or removing. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Vaults\PossessionViewModel $page --}}
@php
  $photos = $page->photos();
  $refusal = $page->addPhotoRefusal();
  $offersUpload = $page->offersPhotoUpload();
  $canAdd = $offersUpload && $refusal === null;
  $images = array_map(fn (array $photo): array => [
    'url' => $photo['url'],
    'description' => $photo['description'],
    'width' => $photo['width'],
    'height' => $photo['height'],
  ], $photos);
@endphp

@if ($photos !== [] || $offersUpload)
  <section
    aria-labelledby="possession-photos-title"
    class="relative flex flex-col gap-3.5"
    @if ($canAdd)
      x-data="possessionPhotos(@js(['labels' => $page->photoUploadLabels(), 'limit' => \App\Models\Possession::MAX_PHOTOS]))"
      @dragenter.prevent="dragEnter($event)"
      @dragover.prevent
      @dragleave="dragLeave($event)"
      @drop.prevent="drop($event)"
    @endif
  >
    <div id="possession-photos-heading" class="flex items-center justify-between gap-3">
      <div class="flex items-baseline gap-2.5">
        <h2 id="possession-photos-title" class="text-section-title text-ink">{{ __('Photos') }}</h2>
        <span class="text-sm text-muted">{{ $page->photoCount() }}</span>
      </div>

      @if ($photos !== [] && $offersUpload)
        @if ($refusal !== null)
          <x-button type="button" variant="secondary" size="small" aria-disabled="true" aria-describedby="possession-photos-refusal">
            <x-slot:icon><x-icon name="plus" :size="16" /></x-slot:icon>
            {{ __('Add photos') }}
          </x-button>
        @else
          <x-button type="button" variant="secondary" size="small" data-photo-add @click="choose()">
            <x-slot:icon><x-icon name="plus" :size="16" /></x-slot:icon>
            {{ __('Add photos') }}
          </x-button>
        @endif
      @endif
    </div>

    <div id="possession-photos-body" data-room="{{ $page->photoRoom() }}" class="flex flex-col gap-3.5">
      @if ($photos === [])
        <div class="flex flex-col items-center gap-3.5 rounded-lg border-[1.5px] border-dashed border-hairline-strong bg-card px-8 py-10 text-center">
          <span class="flex size-16 -rotate-4 items-center justify-center rounded-lg border border-hairline bg-card text-body" aria-hidden="true">
            <x-icon name="photo" :size="28" :stroke-width="1.2" />
          </span>

          <div class="flex flex-col items-center gap-1">
            <p class="text-card-title text-ink">{{ __('Show what it looks like') }}</p>
            <p class="max-w-100 text-sm text-pretty text-body">{{ __('A photo helps you recognise it, check its condition later and back up an insurance claim. Add up to 10; the first one becomes the main photo.') }}</p>
          </div>

          <div class="mt-1 flex flex-wrap items-center justify-center gap-3">
            <x-button type="button" data-photo-add @click="choose()">
              <x-slot:icon><x-icon name="plus" :size="16" /></x-slot:icon>
              {{ __('Choose photos') }}
            </x-button>
            <span class="text-sm text-muted">{{ __('or drop them here') }}</span>
          </div>
        </div>

        <p class="text-xs text-muted">{{ __('JPEG, PNG or WebP. Each photo is made smaller and loses the place it was taken.') }}</p>
      @else
        <x-image-dialog
          :images="$images"
          id="possession-photos-dialog"
          :title="$page->name()"
          :positions="array_column($photos, 'position')"
          :previous-label="__('Previous photo')"
          :next-label="__('Next photo')"
          :captioned="false"
        >
          <div
            x-data="{
              selected: 0,
              confirming: false,
              photoCount: {{ count($photos) }},
              counters: @js(array_column($photos, 'counter')),
              spokenDescriptions: @js(array_column($photos, 'description')),
              spoken: '',
              makeMainUrls: @js(array_column($photos, 'makeMainUrl')),
              removeUrls: @js(array_column($photos, 'removeUrl')),
              choosePhoto(position) { this.selected = position; this.confirming = false },
              step(offset) {
                this.choosePhoto((this.selected + offset + this.photoCount) % this.photoCount);
                this.spoken = this.spokenDescriptions[this.selected];
              },
            }"
            class="flex flex-wrap items-start gap-3"
          >
            <div class="flex min-w-0 flex-[1_1_22.5rem] flex-col gap-3">
              <div class="overflow-hidden rounded-lg border border-hairline bg-canvas shadow-panel">
                <div class="relative flex aspect-[3/2] w-full items-center justify-center overflow-hidden bg-card">
                  @foreach ($photos as $index => $photo)
                    <button
                      type="button"
                      @if ($index > 0) x-cloak @endif
                      x-show="selected === {{ $index }}"
                      @click="show({{ $index }})"
                      class="focus-ring-inset flex size-full cursor-zoom-in items-center justify-center"
                    >
                      <x-image
                        :src="$photo['url']"
                        :alt="$photo['description']"
                        :width="$photo['width']"
                        :height="$photo['height']"
                        :loading="$index === 0 ? 'eager' : 'lazy'"
                        class="max-h-full max-w-full object-contain"
                      />
                      <span class="sr-only">{{ __('View full screen') }}</span>
                    </button>
                  @endforeach

                  <div x-show="selected === 0" class="absolute start-3 top-3">
                    <x-badge tone="accent" icon="star-filled">{{ __('Main photo') }}</x-badge>
                  </div>

                  @if (count($photos) > 1)
                    <div class="absolute start-3 top-1/2 -translate-y-1/2">
                      <x-button type="button" variant="secondary" size="small" aria-label="{{ __('Previous photo') }}" @click="step(-1)">
                        <x-icon name="chevron-left" :size="16" />
                      </x-button>
                    </div>

                    <div class="absolute end-3 top-1/2 -translate-y-1/2">
                      <x-button type="button" variant="secondary" size="small" aria-label="{{ __('Next photo') }}" @click="step(1)">
                        <x-icon name="chevron-right" :size="16" />
                      </x-button>
                    </div>

                    <span class="absolute end-3 bottom-3 rounded-xs border border-hairline bg-canvas px-2 py-0.5 text-xs font-medium text-ink-soft" x-text="counters[selected]">{{ $photos[0]['counter'] }}</span>
                  @endif

                  <p class="sr-only" aria-live="polite" x-text="spoken"></p>
                </div>

                <div x-show="! confirming" class="flex flex-wrap items-center justify-end gap-2 border-t border-hairline p-2">
                  <x-form method="put" :action="$photos[0]['makeMainUrl']" x-bind:action="makeMainUrls[selected]" x-show="selected !== 0" x-cloak>
                    <x-button variant="secondary" size="small">
                      <x-slot:icon><x-icon name="star" :size="16" /></x-slot:icon>
                      {{ __('Make main photo') }}
                    </x-button>
                  </x-form>

                  <x-button type="button" variant="ghost" size="small" x-ref="removeButton" @click="confirming = true; $nextTick(() => $refs.keepButton.focus())">
                    <x-slot:icon><x-icon name="trash" :size="16" /></x-slot:icon>
                    {{ __('Remove') }}
                  </x-button>
                </div>

                <div x-show="confirming" x-cloak class="flex flex-col gap-2.5 border-t border-hairline p-3">
                  <x-notice tone="danger" :title="__('Remove this photo?')">
                    <span x-text="selected === 0 && photoCount > 1 ? @js(__('It is deleted from this possession for good. The next photo becomes the main photo.')) : @js(__('It is deleted from this possession for good.'))">{{ count($photos) > 1 ? __('It is deleted from this possession for good. The next photo becomes the main photo.') : __('It is deleted from this possession for good.') }}</span>
                  </x-notice>

                  <div class="flex justify-end gap-2">
                    <x-button type="button" variant="secondary" size="small" x-ref="keepButton" @click="confirming = false; $nextTick(() => $refs.removeButton.focus())">{{ __('Keep it') }}</x-button>

                    <x-form method="delete" :action="$photos[0]['removeUrl']" x-bind:action="removeUrls[selected]">
                      <x-button variant="danger" size="small">{{ __('Remove photo') }}</x-button>
                    </x-form>
                  </div>
                </div>
              </div>
            </div>

            <div class="flex flex-[0_0_11.5rem] flex-col gap-2.5">
              <div class="grid grid-cols-3 gap-2">
                @foreach ($photos as $index => $photo)
                  <button
                    type="button"
                    aria-label="{{ $photo['choiceLabel'] }}"
                    aria-pressed="{{ $index === 0 ? 'true' : 'false' }}"
                    x-bind:aria-pressed="selected === {{ $index }} ? 'true' : 'false'"
                    x-bind:class="selected === {{ $index }} ? 'ring-2 ring-ink ring-offset-2 ring-offset-page' : 'ring-1 ring-ink/6'"
                    @click="choosePhoto({{ $index }})"
                    class="focus-ring relative aspect-square cursor-pointer overflow-hidden rounded-md bg-card"
                  >
                    <x-image :src="$photo['previewUrl']" alt="" width="256" height="256" class="size-full object-cover" />

                    @if ($photo['isMain'])
                      <span class="absolute start-1 top-1 flex size-4.5 items-center justify-center rounded-xs bg-canvas text-ink shadow-panel" aria-hidden="true">
                        <x-icon name="star-filled" :size="11" />
                      </span>
                    @endif
                  </button>
                @endforeach

                @if ($canAdd)
                  <template x-for="item in pending()" :key="item.id">
                    <div class="relative flex aspect-square items-center justify-center overflow-hidden rounded-md border border-hairline bg-card" aria-hidden="true">
                      <span class="text-xs font-medium text-body" x-text="item.state === 'sending' ? percentLabel(item) : labels.waitingShort"></span>
                      <span class="absolute inset-x-1.5 bottom-1.5 h-0.75 rounded-full bg-hairline">
                        <span class="block h-full rounded-full bg-ink" x-bind:style="`width: ${percentOf(item)}%`"></span>
                      </span>
                    </div>
                  </template>
                @endif

                @if ($canAdd)
                  <button
                    type="button"
                    x-show="room > 0"
                    data-photo-add
                    aria-label="{{ __('Add photos') }}"
                    @click="choose()"
                    class="focus-ring flex aspect-square cursor-pointer flex-col items-center justify-center gap-1 rounded-md border-[1.5px] border-dashed border-hairline-strong bg-card text-xs font-medium text-body"
                  >
                    <x-icon name="plus" :size="16" />
                    <span>{{ __('Add') }}</span>
                  </button>
                @endif
              </div>

              @if ($offersUpload)
                <p class="text-xs text-muted">{{ __('Up to 10 photos. JPEG, PNG or WebP; each one is made smaller and loses the place it was taken.') }}</p>
              @endif
            </div>
          </div>
        </x-image-dialog>

        @if ($offersUpload && $refusal !== null)
          <x-notice id="possession-photos-refusal">{{ $refusal }}</x-notice>
        @endif
      @endif
    </div>

    @if ($canAdd)
      <x-form method="post" :action="$page->addPhotosUrl()" upload x-ref="form" class="hidden">
        <input type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple aria-label="{{ __('Add photos') }}" x-ref="input" @change="pick($event)" />
      </x-form>

      <p class="sr-only" aria-live="polite" x-text="announcement"></p>

      <div x-show="items.length > 0" x-cloak class="overflow-hidden rounded-lg border border-hairline bg-canvas shadow-panel">
        <div class="flex min-h-12 flex-wrap items-center justify-between gap-3 border-b border-hairline px-4 py-3.5">
          <p class="text-card-title text-ink" x-text="title"></p>
          <span class="text-sm text-muted" x-text="summary"></span>
        </div>

        <template x-for="item in items" :key="item.id">
          <div class="flex items-center gap-3 border-b border-hairline px-4 py-3" x-bind:class="item.state === 'failed' ? 'bg-error-tint' : ''">
            <span
              class="flex size-9 shrink-0 items-center justify-center rounded-md border"
              x-bind:class="item.state === 'failed' ? 'border-error-edge bg-canvas text-error' : 'border-hairline bg-card'"
              aria-hidden="true"
            >
              <span x-show="item.state === 'failed'" class="flex"><x-icon name="info" :size="16" /></span>
            </span>

            <div class="flex min-w-0 flex-1 flex-col gap-1.5">
              <div class="flex justify-between gap-3">
                <p class="min-w-0 font-mono text-[13px] font-medium break-all text-ink" x-text="item.name"></p>
                <span x-show="item.state === 'sending'" class="shrink-0 text-sm text-muted" x-text="progressOf(item)"></span>
              </div>

              <p x-show="item.state === 'waiting'" class="text-sm text-muted" x-text="labels.waiting"></p>
              <p x-show="item.state === 'added'" class="text-sm text-muted" x-text="sizeOf(item)"></p>
              <p x-show="item.state === 'failed'" class="text-sm text-error" x-text="item.message"></p>
              <div
                x-show="item.state === 'sending'"
                role="progressbar"
                aria-valuemin="0"
                aria-valuemax="100"
                x-bind:aria-valuenow="percentOf(item)"
                x-bind:aria-label="labels.uploading.replace(':name', item.name)"
                class="h-1 rounded-full bg-hover"
              >
                <div class="h-full rounded-full bg-ink" x-bind:style="`width: ${percentOf(item)}%`"></div>
              </div>
            </div>

            <span x-show="item.state === 'added'" class="shrink-0">
              <x-badge tone="success" icon="check-circle">{{ __('Added') }}</x-badge>
            </span>

            <x-button type="button" variant="ghost" size="small" x-show="item.state === 'waiting' || item.state === 'sending'" data-upload-row-action @click="cancel(item)">
              {{ __('Cancel') }}<span class="sr-only" x-text="item.name"></span>
            </x-button>

            <x-button type="button" variant="ghost" size="small" x-show="item.state === 'failed'" data-upload-row-action @click="dismiss(item)">
              {{ __('Dismiss') }}<span class="sr-only" x-text="item.name"></span>
            </x-button>
          </div>
        </template>

        <p class="bg-card px-4 py-3 text-sm text-muted">{{ __('You can keep editing this possession while the photos upload.') }}</p>
      </div>

      <div
        x-show="dragging"
        x-cloak
        class="pointer-events-none absolute -inset-3 z-10 flex items-center justify-center rounded-lg border-2 border-dashed border-ink bg-canvas/92"
      >
        <div class="flex max-w-95 flex-col items-center gap-3 text-center">
          <span class="flex size-14 items-center justify-center rounded-lg bg-primary text-on-primary" aria-hidden="true">
            <x-icon name="upload" :size="26" />
          </span>
          <p class="text-xl text-ink" x-text="dropTitle"></p>
          <p class="text-sm text-pretty text-body" x-text="dropLine"></p>
        </div>
      </div>
    @endif
  </section>
@endif
