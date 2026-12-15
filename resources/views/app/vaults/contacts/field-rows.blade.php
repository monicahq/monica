{{-- One page of a repeated field's rows, fetched by Load more on a record. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Vaults\ContactFieldRowsViewModel $viewModel --}}
@include('app.vaults.contacts._field-rows', [
  'field' => $viewModel->field(),
  'rows' => $viewModel->readsAsNotes() ? [] : $viewModel->shapedRows(),
  'notes' => $viewModel->readsAsNotes() ? $viewModel->noteEntries() : null,
  'more' => $viewModel->more(),
])
