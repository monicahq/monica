{{-- The plan card at the foot of a column of links, for a free account that has not hidden it. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\FullAccessOfferViewModel $viewModel --}}
<div class="px-3 pb-3">
  <x-full-access-offer :view-model="$viewModel" variant="card" />
</div>
