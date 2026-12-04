{{-- One message of a support thread as its author reads it, theirs and the team's facing each other. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var array{id: string, author: string, isSupportTeam: bool, when: string, body: string, files: list<array{name: string, size: string, url: string}>} $message --}}
<li @class(['flex gap-3', 'justify-end' => ! $message['isSupportTeam']])>
  @if ($message['isSupportTeam'])
    <x-avatar-initials :name="$message['author']" :size="32" />
  @endif

  <article @class(['flex max-w-[86%] min-w-0 flex-col gap-1.5', 'items-end' => ! $message['isSupportTeam']]) aria-labelledby="message-{{ $message['id'] }}">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
      @if ($message['isSupportTeam'])
        <h3 id="message-{{ $message['id'] }}" class="text-sm font-semibold text-ink">{{ $message['author'] }}</h3>
        <x-badge tone="accent">{{ __('Support team') }}</x-badge>
        <span class="text-xs text-muted">{{ $message['when'] }}</span>
      @else
        <h3 id="message-{{ $message['id'] }}" class="text-sm font-semibold text-ink">{{ __('You') }}</h3>
        <span class="order-first text-xs text-muted">{{ $message['when'] }}</span>
      @endif
    </div>

    <div
      @class([
        'flex min-w-0 flex-col gap-2.5 px-4 py-3.5 text-ink-soft',
        'rounded-[14px] rounded-ss-[4px] border border-identity-6/20 bg-identity-6/8' => $message['isSupportTeam'],
        'rounded-[14px] rounded-se-[4px] bg-hover' => ! $message['isSupportTeam'],
      ])
    >
      <x-support.message-body :markdown="$message['body']" class="max-w-prose" />

      @if ($message['files'] !== [])
        <ul class="flex flex-wrap gap-2 pt-0.5">
          @foreach ($message['files'] as $file)
            <li>
              <a href="{{ $file['url'] }}" class="inline-flex items-center gap-2 rounded-md border border-hairline bg-card px-2.5 py-1.5 text-xs no-underline hover:bg-hover focus-ring">
                <x-icon name="file" :size="15" :stroke-width="1.5" class="text-muted" />
                <span class="font-medium text-ink">{{ $file['name'] }}</span>
                <span class="text-muted">{{ $file['size'] }}</span>
              </a>
            </li>
          @endforeach
        </ul>
      @endif
    </div>
  </article>

  @if (! $message['isSupportTeam'])
    <x-avatar-initials :name="$message['author']" :size="32" />
  @endif
</li>
