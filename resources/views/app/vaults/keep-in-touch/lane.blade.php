{{-- The next page of one lane of the Keep in touch board, appended where Load more was asked. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var \App\ViewModels\Vaults\KeepInTouchBoardViewModel $viewModel
  @var array{lane: \App\Enums\KeepInTouchLaneEnum, title: string, line: string|null, count: int, cards: list<\App\ViewModels\Vaults\KeepInTouchCard>, nextPageUrl: string|null, hint: string, accepts: bool, empty: string} $lane
--}}
@include('app.vaults.keep-in-touch._cards', ['lane' => $lane, 'viewModel' => $viewModel, 'targets' => 'keep-in-touch-board keep-in-touch-status'])
