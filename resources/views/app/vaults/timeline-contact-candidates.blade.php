{{-- The people who can narrow the dashboard timeline, answering what somebody typed in its picker. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Vaults\TimelineContactCandidatesViewModel $viewModel --}}
<x-record-picker.candidates
  id="record-choices"
  :candidates="$viewModel->candidates()"
  :empty-line="$viewModel->noCandidatesLine()"
/>
