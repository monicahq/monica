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
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * Change a smart list: its name, how it is drawn, the templates it looks at and its conditions.
 * The new definition replaces the old one only when it has nothing left to complete or correct.
 */
class UpdateSmartList
{
    use RefusesAnInvalidSmartList;

    /**
     * @param  list<string>|null  $templateIds
     * @param  array<string, mixed>  $definition
     */
    public function __construct(
        private readonly User $user,
        private readonly SmartList $smartList,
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
        $this->update();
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
        if ($this->smartList->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This list is in another account.');
        }

        $this->refuseAnInvalidSmartList(
            user: $this->user,
            vault: $this->smartList->vault,
            name: $this->name,
            description: $this->description,
            icon: $this->icon,
            templateIds: $this->templateIds,
            definition: $this->definition,
            reachesSensitiveFields: $this->reachesSensitiveFields,
        );
    }

    private function update(): void
    {
        $this->smartList->update([
            'name' => $this->name,
            'description' => $this->description,
            'icon' => $this->icon,
            'colour' => $this->colour,
            'template_ids' => $this->templateIds,
            'definition' => $this->definition,
        ]);
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::SmartListUpdate,
            parameters: ['name' => $this->smartList->name],
            loggable: $this->smartList,
        );
    }
}
