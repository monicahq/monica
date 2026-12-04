<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Settings\Account\Templates;

use App\Actions\CreateTemplate;
use App\Actions\DestroyTemplate;
use App\Actions\UpdateTemplate;
use App\Enums\StructureAppliesToEnum;
use App\Http\Controllers\Controller;
use App\Models\EntityType;
use App\Models\Template;
use App\ViewModels\Settings\Account\Templates\TemplateFormViewModel;
use App\ViewModels\Settings\Account\Templates\TemplatesViewModel;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TemplateController extends Controller
{
    public function index(Request $request): View
    {
        return view('app.settings.account.templates.index', [
            'viewModel' => new TemplatesViewModel(
                user: $request->user(),
                query: (string) $request->string('query'),
                filter: (string) $request->string('filter', TemplatesViewModel::FILTER_ALL),
            ),
        ]);
    }

    public function new(Request $request): View
    {
        return view('app.settings.account.templates.form', [
            'viewModel' => new TemplateFormViewModel(
                user: $request->user(),
            ),
        ]);
    }

    public function create(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            $this->rules($request) + ['slug' => $this->slugRules($request)],
            [
                'slug.regex' => __('Use lowercase letters, numbers and dashes only, with no spaces and no accents.'),
                'slug.unique' => __('Another template in this account already uses that slug.'),
                'entity_type_id.required_if' => __('Say which kind of record this template describes.'),
            ],
        );

        $appliesTo = StructureAppliesToEnum::from($validated['applies_to']);

        $template = new CreateTemplate(
            user: $request->user(),
            name: $validated['name'],
            appliesTo: $appliesTo,
            entityType: $this->entityType($request, $appliesTo),
            description: $validated['description'] ?? null,
            slug: $validated['slug'] ?? null,
        )->execute();

        return redirect()->route('settings.templateBuilder.index', $template)
            ->with('status', __('The template is created.'))
            ->with('status_description', __('It starts with an empty draft. Nothing is offered to a record until you publish it.'));
    }

    public function edit(Request $request, Template $template): View
    {
        return view('app.settings.account.templates.form', [
            'viewModel' => new TemplateFormViewModel(
                user: $request->user(),
                template: $template,
            ),
        ]);
    }

    public function update(Request $request, Template $template): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:65535'],
        ]);

        new UpdateTemplate(
            user: $request->user(),
            template: $template,
            name: $validated['name'],
            description: $validated['description'] ?? null,
        )->execute();

        return redirect()->route('settings.templates.index')
            ->with('status', __('The template is saved.'))
            ->with('status_description', __('Its slug is untouched, so old links still work.'));
    }

    public function destroy(Request $request, Template $template): RedirectResponse
    {
        try {
            new DestroyTemplate(
                user: $request->user(),
                template: $template,
            )->execute();
        } catch (AuthorizationException $e) {
            return redirect()->route('settings.templates.index')
                ->with('error', $e->getMessage())
                ->with('error_description', __('Turn it off instead, and every record already on it keeps what it has.'));
        }

        return redirect()->route('settings.templates.index')
            ->with('status', __('The template is deleted.'))
            ->with('status_description', __('Nothing was rendering with it.'));
    }

    private function entityType(Request $request, StructureAppliesToEnum $appliesTo): ?EntityType
    {
        if (! $appliesTo->needsEntityType()) {
            return null;
        }

        return EntityType::query()
            ->where('account_id', $request->user()->account_id)
            ->find($request->integer('entity_type_id'));
    }

    /** @return array<int, mixed> */
    private function slugRules(Request $request): array
    {
        return [
            'nullable',
            'string',
            'max:'.Template::SLUG_LENGTH,
            'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
            Rule::unique('templates', 'slug')->where('account_id', $request->user()->account_id),
        ];
    }

    /** @return array<string, array<int, mixed>> */
    private function rules(Request $request): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:65535'],
            'applies_to' => ['required', Rule::enum(StructureAppliesToEnum::class)],
            'entity_type_id' => [
                'required_if:applies_to,'.StructureAppliesToEnum::Entity->value,
                'nullable',
                Rule::exists('entity_types', 'id')->where('account_id', $request->user()->account_id),
            ],
        ];
    }
}
