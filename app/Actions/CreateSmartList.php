<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\UserActionEnum;
use App\Enums\VaultColourEnum;
use App\Helpers\TextSanitizer;
use App\Jobs\LogUserAction;
use App\Models\SmartList;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * Save a smart list in a vault: a name, how it is drawn, the templates it looks at and the
 * conditions deciding who belongs. It goes after the lists already there, and a definition with
 * anything still to complete or correct is refused.
 */
class CreateSmartList
{
    use RefusesAnInvalidSmartList;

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

        $this->refuseAnInvalidSmartList(
            user: $this->user,
            vault: $this->vault,
            name: $this->name,
            description: $this->description,
            icon: $this->icon,
            templateIds: $this->templateIds,
            definition: $this->definition,
            reachesSensitiveFields: $this->reachesSensitiveFields,
        );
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
