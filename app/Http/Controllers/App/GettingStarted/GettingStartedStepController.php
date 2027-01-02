<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\GettingStarted;

use App\Enums\GettingStartedStepEnum;
use App\Enums\StructureAppliesToEnum;
use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\LifeEventCategory;
use App\Models\LifeEventType;
use App\Models\RelationshipType;
use App\Models\Template;
use App\Models\User;
use App\Models\Vault;
use App\Models\VaultDefaultTemplate;
use App\ViewModels\GettingStarted\GettingStartedContactViewModel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GettingStartedStepController extends Controller
{
    /**
     * Lead to the screen a step is completed on. The vault is the one the user is in, or their
     * default one, and the steps about the settings of the account need none.
     */
    public function show(Request $request, GettingStartedStepEnum $step, ?Vault $vault = null): View|RedirectResponse
    {
        $user = $request->user();
        $vault ??= $user->vaults()->where('is_default', true)->first();

        if (! $this->hasItsChoices($step, $user)) {
            return view('app.getting-started.preparing', ['retryUrl' => $request->url()]);
        }

        // What the previous screen has to say is read on the screen this one leads to.
        $request->session()->reflash();

        if ($step === GettingStartedStepEnum::CustomLifeEventType) {
            return redirect()->route('settings.lifeEventTypes.new');
        }

        if ($step === GettingStartedStepEnum::CustomContactTemplate) {
            return $this->toTheContactTemplate($vault);
        }

        if ($vault === null) {
            return redirect()->route('vaults.index');
        }

        return match ($step) {
            GettingStartedStepEnum::FirstContact => redirect()->route('contacts.new', $vault),
            GettingStartedStepEnum::FirstLifeEvent => redirect()->route('vaults.lifeEvents.new', $vault),
            GettingStartedStepEnum::FirstKnowledgeNote => redirect()->route('knowledge.index', $vault),
            GettingStartedStepEnum::FirstKeepInTouch => $this->toKeepInTouch($vault),
            GettingStartedStepEnum::FirstRelationship, GettingStartedStepEnum::FirstManualReminder => view('app.getting-started.contact', [
                'viewModel' => new GettingStartedContactViewModel(
                    user: $user,
                    vault: $vault,
                    step: $step,
                    query: $request->string('query')->trim()->limit(255, '')->toString(),
                ),
            ]),
        };
    }

    /** The types and the categories an account starts with arrive a moment after it is created. */
    private function hasItsChoices(GettingStartedStepEnum $step, User $user): bool
    {
        $choices = match ($step) {
            GettingStartedStepEnum::FirstRelationship => RelationshipType::query(),
            GettingStartedStepEnum::FirstLifeEvent => LifeEventType::query(),
            GettingStartedStepEnum::CustomLifeEventType => LifeEventCategory::query(),
            default => null,
        };

        return $choices === null
            || $choices->where('account_id', $user->account_id)->where('is_active', true)->exists();
    }

    private function toKeepInTouch(Vault $vault): RedirectResponse
    {
        $hasSomebody = Contact::query()
            ->where('vault_id', $vault->id)
            ->where('is_me', false)
            ->where('is_partial', false)
            ->where('is_archived', false)
            ->where('is_deceased', false)
            ->exists();

        if ($hasSomebody) {
            return redirect()->route('vaults.keepInTouch.index', $vault);
        }

        return redirect()->route('contacts.new', [
            'vault' => $vault,
            'getting_started_step' => GettingStartedStepEnum::FirstKeepInTouch->value,
        ]);
    }

    private function toTheContactTemplate(?Vault $vault): RedirectResponse
    {
        $template = VaultDefaultTemplate::query()
            ->where('vault_id', $vault?->id)
            ->where('applies_to', StructureAppliesToEnum::Contact)
            ->first()
            ?->structureVersion->structure->owner;

        if (! $template instanceof Template) {
            return redirect()->route('settings.templates.index');
        }

        return redirect()->route('settings.templateBuilder.index', $template);
    }
}
