<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Vaults;

use App\Actions\CreateSmartList;
use App\Actions\DestroySmartList;
use App\Actions\UpdateSmartList;
use App\Enums\ContactSortEnum;
use App\Enums\SortDirectionEnum;
use App\Enums\VaultColourEnum;
use App\Helpers\PageSize;
use App\Http\Controllers\Controller;
use App\Models\SmartList;
use App\Models\Vault;
use App\ViewModels\Vaults\FieldChoicesViewModel;
use App\ViewModels\Vaults\SmartListBuilderViewModel;
use App\ViewModels\Vaults\SmartListsViewModel;
use App\ViewModels\Vaults\SmartListViewModel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SmartListController extends Controller
{
    public function index(Request $request, Vault $vault): View|RedirectResponse
    {
        $first = $vault->smartLists()->first();

        if ($first instanceof SmartList) {
            return redirect()->route('smartLists.show', ['vault' => $vault, 'smartList' => $first]);
        }

        return view('app.vaults.smart-lists.index', [
            'viewModel' => new SmartListsViewModel(user: $request->user(), vault: $vault),
        ]);
    }

    public function contactChoices(Request $request, Vault $vault): View
    {
        return view('app.vaults.fields.choices', [
            'viewModel' => new FieldChoicesViewModel(
                user: $request->user(),
                vault: $vault,
                field: null,
                query: $request->string('query')->limit(255, '')->toString(),
            ),
        ]);
    }

    public function new(Request $request, Vault $vault): View
    {
        return view('app.vaults.smart-lists.form', [
            'viewModel' => new SmartListBuilderViewModel(
                user: $request->user(),
                vault: $vault,
                suggestion: $request->string('suggestion')->toString() ?: null,
            ),
        ]);
    }

    public function create(Request $request, Vault $vault): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        $smartList = new CreateSmartList(
            user: $request->user(),
            vault: $vault,
            name: $validated['name'],
            description: $validated['description'] ?? null,
            icon: $validated['icon'] ?? null,
            colour: VaultColourEnum::from($validated['colour']),
            templateIds: $this->templateIds($validated),
            definition: $this->definition($validated),
        )->execute();

        return redirect()->route('smartLists.show', ['vault' => $vault, 'smartList' => $smartList])
            ->with('status', __('The smart list :name is saved.', ['name' => $smartList->name]));
    }

    public function show(Request $request, Vault $vault, SmartList $smartList): View
    {
        $validated = $request->validate([
            'query' => ['nullable', 'string', 'max:255'],
            'sort' => ['nullable', Rule::enum(ContactSortEnum::class)],
            'direction' => ['nullable', Rule::enum(SortDirectionEnum::class)],
        ]);
        $categoryChange = $request->session()->get('contactCategoryChange');
        $smartList->setRelation('vault', $vault);

        return view('app.vaults.smart-lists.show', [
            'viewModel' => new SmartListViewModel(
                user: $request->user(),
                smartList: $smartList,
                query: (string) ($validated['query'] ?? ''),
                sort: isset($validated['sort']) ? ContactSortEnum::from($validated['sort']) : null,
                direction: isset($validated['direction']) ? SortDirectionEnum::from($validated['direction']) : null,
                size: PageSize::from($request, SmartListViewModel::PER_PAGE),
                categoryChange: is_array($categoryChange) ? $categoryChange : null,
            ),
        ]);
    }

    public function edit(Request $request, Vault $vault, SmartList $smartList): View
    {
        return view('app.vaults.smart-lists.form', [
            'viewModel' => new SmartListBuilderViewModel(user: $request->user(), vault: $vault, smartList: $smartList),
        ]);
    }

    public function update(Request $request, Vault $vault, SmartList $smartList): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        new UpdateSmartList(
            user: $request->user(),
            smartList: $smartList,
            name: $validated['name'],
            description: $validated['description'] ?? null,
            icon: $validated['icon'] ?? null,
            colour: VaultColourEnum::from($validated['colour']),
            templateIds: $this->templateIds($validated),
            definition: $this->definition($validated),
        )->execute();

        return redirect()->route('smartLists.show', ['vault' => $vault, 'smartList' => $smartList])
            ->with('status', __('The smart list is saved.'));
    }

    public function destroy(Request $request, Vault $vault, SmartList $smartList): RedirectResponse
    {
        new DestroySmartList(user: $request->user(), smartList: $smartList)->execute();

        return redirect()->route('smartLists.index', $vault)
            ->with('status', __('The smart list :name is deleted. Nobody it listed was touched.', ['name' => $smartList->name]));
    }

    /** @return array<string, array<int, mixed>> */
    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'icon' => ['nullable', 'string', Rule::in(SmartList::ICONS)],
            'colour' => ['required', Rule::enum(VaultColourEnum::class)],
            'template_scope' => ['required', Rule::in(['all', 'some'])],
            'template_ids' => ['nullable', 'array'],
            'template_ids.*' => ['string', 'uuid'],
            'definition' => ['required', 'string', 'json'],
        ];
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return list<string>|null
     */
    private function templateIds(array $validated): ?array
    {
        if ($validated['template_scope'] === 'all') {
            return null;
        }

        return array_values(array_unique(array_map(strval(...), (array) ($validated['template_ids'] ?? []))));
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function definition(array $validated): array
    {
        $definition = json_decode((string) $validated['definition'], true);

        if (! is_array($definition)) {
            throw ValidationException::withMessages(['definition' => __('Add at least one condition.')]);
        }

        return $definition;
    }
}
