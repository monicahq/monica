{{-- How often one endpoint may be called, said on the endpoint rather than only in the guide. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Docs\ApiDocsSection $section --}}
@props(['section'])

<x-docs.notice title="Rate limit" class="mt-9">
  {{ $section->rateLimit }}
  Every answer carries the budget left in <span class="font-mono text-ink">X-RateLimit-Remaining</span>.
</x-docs.notice>
