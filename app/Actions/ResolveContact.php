<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\ApiKeyScopeEnum;
use App\Enums\FieldTypeEnum;
use App\Helpers\ContactIdentifierNormalizer;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;

/**
 * Find the contacts of a vault holding an email address or a phone number, leaving sensitive
 * fields out unless the key may read them.
 */
class ResolveContact
{
    public function __construct(
        private readonly User $user,
        private readonly string $vaultAddress,
        private readonly FieldTypeEnum $type,
        #[\SensitiveParameter]
        private readonly string $value,
        private readonly ?string $country = null,
    ) {}

    /** @return array{status: 'matched'|'ambiguous'|'not_found', contacts: list<array{id: string, name: string}>} */
    public function execute(): array
    {
        $vault = $this->user->account->vaults()->addressedBy($this->vaultAddress)->firstOrFail();
        $normalized = ContactIdentifierNormalizer::normalize($this->type, $this->value, $this->country);

        if ($normalized === null) {
            throw ValidationException::withMessages(['value' => __('validation.regex', ['attribute' => 'value'])]);
        }

        $token = $this->user->currentAccessToken();
        $withSensitive = $token instanceof PersonalAccessToken
            && in_array(ApiKeyScopeEnum::SensitiveFields->value, $token->abilities ?? [], true);

        $query = Contact::query()
            ->join('field_values', 'field_values.valuable_id', '=', 'contacts.id')
            ->where('field_values.vault_id', $vault->id)
            ->where('field_values.resolution_key', ContactIdentifierNormalizer::key($this->type, $normalized))
            ->where('field_values.valuable_type', (new Contact)->getMorphClass())
            ->where('field_values.is_detached', false)
            ->where('contacts.vault_id', $vault->id)
            ->join('fields', 'fields.id', '=', 'field_values.field_id')
            ->where('fields.type', $this->type->value);

        if (! $withSensitive) {
            $query->leftJoin('fields as parent_field', 'parent_field.id', '=', 'fields.parent_field_id')
                ->where('fields.is_sensitive', false)
                ->where(fn ($query) => $query->whereNull('parent_field.id')->orWhere('parent_field.is_sensitive', false));
        }

        $contacts = $query->orderBy('contacts.uuid')
            ->get([
                'contacts.uuid', 'contacts.formatted_name', 'contacts.first_name', 'contacts.middle_name',
                'contacts.last_name', 'contacts.name_order', 'contacts.nickname', 'contacts.maiden_name',
                'field_values.value_string as resolution_value',
            ])
            ->filter(function (Contact $contact) use ($normalized): bool {
                $source = $contact->getAttribute('resolution_value');

                return is_string($source) && ContactIdentifierNormalizer::normalize($this->type, $source) === $normalized;
            })
            ->unique('uuid')
            ->map(fn (Contact $contact): array => ['id' => $contact->uuid, 'name' => $contact->name])
            ->values()->all();

        return [
            'status' => match (count($contacts)) {
                0 => 'not_found',
                1 => 'matched',
                default => 'ambiguous',
            },
            'contacts' => $contacts,
        ];
    }
}
