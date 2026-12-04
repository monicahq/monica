{{-- One field inside a frozen section, with the fields a repeater holds under it. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var array $field
  @var bool $nested
--}}
<div class="flex items-center gap-3 border-b border-hairline-soft px-3.5 py-2.5 last:border-b-0 {{ $nested ? 'ps-8' : '' }}">
  <span class="text-sm text-ink">{{ $field['label'] }}</span>

  <code class="ms-auto font-mono text-xs text-muted">{{ $field['type'] }}</code>
</div>

@foreach ($field['children'] as $child)
  @include('app.settings.account.templates._version-field', ['field' => $child, 'nested' => true])
@endforeach
