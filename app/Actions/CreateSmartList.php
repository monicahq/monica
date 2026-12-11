<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\UserActionEnum;
use App\Enums\VaultColourEnum;
use App\Helpers\FilterDefinition;
use App\Helpers\FilterScope;
use App\Helpers\TextSanitizer;
use App\Jobs\LogUserAction;
use App\Models\SmartList;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;

/**
 * Save a smart list in a vault: a name, how it is drawn, the templates it looks at and the
 * conditions deciding who belongs. It goes after the lists already there, and a definition with
 * anything still to complete or correct is refused.
 */
class CreateSmartList
{
    private SmartList $smartList;

    /**
     * @param  list<string>|null  $templateIds
     * @param  array<string, mixed>  $definition
     */
    public function __construct(
        private readonly User $user,
        private readonly Vault $vault,
        private string $name,
        private ?string $description,
        private readonly ?string $icon,
        private readonly VaultColourEnum $colour,
        private readonly ?array $templateIds,
        private readonly array $definition,
        private readonly bool $reachesSensitiveFields = true,
    ) {}

    public function execute(): SmartList
    {
        $this->sanitize();
        $this->validate();
        $this->create();
        $this->log();

        return $this->smartList;
    }

    private function sanitize(): void
    {
        $this->name = TextSanitizer::plainText($this->name);
        $this->description = $this->description === null ? null : TextSanitizer::plainText($this->description);
        $this->description = $this->description === '' ? null : $this->description;
    }

    private function validate(): void
    {
        if ($this->vault->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This vault is in another account.');
        }

        if ($this->name === '') {
            throw ValidationException::withMessages(['name' => __('Give the list a name.')]);
        }

        if (mb_strlen($this->name) > 255) {
            throw ValidationException::withMessages(['name' => __('Keep the name under 255 characters.')]);
        }

        if ($this->description !== null && mb_strlen($this->description) > 1000) {
            throw ValidationException::withMessages(['description' => __('Keep the description under 1,000 characters.')]);
        }

        if ($this->icon !== null && ! in_array($this->icon, SmartList::ICONS, true)) {
            throw ValidationException::withMessages(['icon' => __('Choose one of the icons offered.')]);
        }

        if ($this->templateIds === []) {
            throw ValidationException::withMessages(['template_ids' => __('Choose at least one template, or every template.')]);
        }

        new FilterDefinition(
            tree: $this->definition,
            scope: new FilterScope(user: $this->user, vault: $this->vault, templateUuids: $this->templateIds, reachesSensitiveFields: $this->reachesSensitiveFields),
        )->ensureSavable();
    }

    private function create(): void
    {
        $this->smartList = SmartList::query()->create([
            'account_id' => $this->vault->account_id,
            'vault_id' => $this->vault->id,
            'name' => $this->name,
            'description' => $this->description,
            'icon' => $this->icon,
            'colour' => $this->colour,
            'position' => (int) SmartList::query()->where('vault_id', $this->vault->id)->max('position') + 1,
            'template_ids' => $this->templateIds,
            'definition' => $this->definition,
        ]);
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::SmartListCreation,
            parameters: ['name' => $this->smartList->name],
            loggable: $this->smartList,
        );
    }
}
