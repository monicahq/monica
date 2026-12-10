{{-- The people of one lane of the Keep in touch board, a page at a time. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var array{lane: \App\Enums\KeepInTouchLaneEnum, title: string, line: string|null, count: int, cards: list<\App\ViewModels\Vaults\KeepInTouchCard>, nextPageUrl: string|null, hint: string, accepts: bool, empty: string} $lane
  @var \App\ViewModels\Vaults\KeepInTouchBoardViewModel $viewModel
  @var string $targets
--}}
<x-load-more
  :rows-id="'keep-in-touch-cards-'.$lane['lane']->value"
  :footer-id="'keep-in-touch-more-'.$lane['lane']->value"
  :next-page-url="$lane['nextPageUrl']"
  :count="count($lane['cards'])"
  rows-class="flex flex-col gap-1.5"
>
  @foreach ($lane['cards'] as $card)
    @include('app.vaults.keep-in-touch._card', ['card' => $card, 'viewModel' => $viewModel, 'targets' => $targets])
  @endforeach
</x-load-more>
