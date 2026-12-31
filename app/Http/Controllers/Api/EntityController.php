<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Actions\CreateEntity;
use App\Actions\DestroyEntity;
use App\Actions\UpdateEntity;
use App\Enums\ApiKeyScopeEnum;
use App\Enums\ReminderCadenceEnum;
use App\Exceptions\DateFallsOutsideItsCalendar;
use App\Exceptions\EntityNeedsAName;
use App\Exceptions\EntityTemplateChanged;
use App\Exceptions\EntityTemplateNotOffered;
use App\Exceptions\FieldIsRequired;
use App\Exceptions\FieldValueIsNotUnique;
use App\Exceptions\NotEnoughRepetitions;
use App\Exceptions\NotEnoughStorageLeft;
use App\Exceptions\ReminderIsNotValid;
use App\Exceptions\ReminderNeedsADate;
use App\Exceptions\TooManyRepetitions;
use App\Exceptions\ValueAlreadyHasAReminder;
use App\Helpers\FieldValueRules;
use App\Http\Controllers\Controller;
use App\Http\Resources\EntityResource;
use App\Models\Entity;
use App\Models\EntityType;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\Reminder;
use App\Models\StructureVersion;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;

class EntityController extends Controller
{
    use RefusesSensitiveFields;

    private const array RELATIONS = [
        'vault',
        'entityType',
        'structureVersion.structure.owner',
        'avatar',
        'fieldValues.field.parent',
        'fieldValues.valueListItem',
        'fieldValues.file.vault',
        'fieldValues.relatedContact',
        'fieldValues.relatedEntity',
    ];

    public function index(Request $request, string $vault, string $entityType): JsonResponse
    {
        $vault = $request->user()->vaults()->addressedBy($vault)->firstOrFail();
        $entityType = $this->entityType($request, $vault, $entityType);

        $perPage = max(1, min(
            (int) $request->query('per_page', (string) config('monica.api_default_items_per_page')),
            (int) config('monica.api_maximum_items_per_page'),
        ));

        $entities = Entity::query()
            ->where('vault_id', $vault->id)
            ->where('entity_type_id', $entityType->id)
            ->with(self::RELATIONS)
            ->orderBy('sort_name')
            ->paginate($perPage);

        FieldValue::loadChosenItems($entities->getCollection()->flatMap(fn (Entity $entity): Collection => $entity->fieldValues));

        $withSensitive = $this->reachesSensitiveFields($request->user());

        return response()->json([
            'data' => array_map(function (Entity $entity) use ($withSensitive, $request): array {
                $resource = new EntityResource($entity);
                $resource->withSensitive = $withSensitive;

                return $resource->resolve($request);
            }, $entities->items()),
            'meta' => [
                'page' => $entities->currentPage(),
                'per_page' => $entities->perPage(),
                'total' => $entities->total(),
            ],
        ]);
    }

    public function create(Request $request, string $vault, string $entityType): JsonResponse
    {
        $vault = $request->user()->vaults()->addressedBy($vault)->firstOrFail();
        $entityType = $this->entityType($request, $vault, $entityType);

        $request->validate([
            'structure_version_id' => ['nullable', 'integer'],
        ]);

        $version = null;

        if ($request->filled('structure_version_id')) {
            $version = StructureVersion::query()
                ->where('account_id', $request->user()->account_id)
                ->find($request->integer('structure_version_id'))
                ?? throw ValidationException::withMessages(['structure_version_id' => __('This template cannot be used for this type.')]);
        }

        $fields = ($version ?? $entityType->versionsOnOfferIn($vault)->first())?->inputFields()->filter(fn (Field $field): bool => $field->canBeFilledIn()) ?? collect();

        $this->refuseSensitiveFields($request, $fields);

        $validated = $request->validate(
            array_merge([
                'name' => ['required', 'string', 'max:255'],
                'labels' => ['array'],
                'label_wordings' => ['array'],
                'year_is_unknown' => ['array'],
                'month_is_unknown' => ['array'],
                ...$this->reminderRules($fields),
            ], FieldValueRules::for($fields, $vault)),
            [],
            $fields->mapWithKeys(fn (Field $field): array => ["fields.{$field->id}" => mb_strtolower($field->label)])->all(),
        );

        try {
            $entity = new CreateEntity(
                user: $request->user(),
                vault: $vault,
                entityType: $entityType,
                name: $validated['name'],
                structureVersion: $version,
                values: $validated['fields'] ?? [],
                labels: $validated['labels'] ?? [],
                labelWordings: $validated['label_wordings'] ?? [],
                yearIsUnknown: $validated['year_is_unknown'] ?? [],
                monthIsUnknown: $validated['month_is_unknown'] ?? [],
                calendars: $validated['calendars'] ?? [],
                reminders: $this->remindersAsked($validated['reminders'] ?? []),
            )->execute();
        } catch (AuthorizationException|EntityNeedsAName $e) {
            throw ValidationException::withMessages(['name' => $e->getMessage()]);
        } catch (EntityTemplateChanged|EntityTemplateNotOffered $e) {
            throw ValidationException::withMessages(['structure_version_id' => $e->getMessage()]);
        } catch (DateFallsOutsideItsCalendar|FieldIsRequired|FieldValueIsNotUnique|NotEnoughRepetitions|NotEnoughStorageLeft|ReminderIsNotValid|ReminderNeedsADate|TooManyRepetitions|ValueAlreadyHasAReminder $e) {
            throw ValidationException::withMessages(['fields' => $e->getMessage()]);
        }

        return $this->respond($request, $entity, 201);
    }

    public function show(Request $request, string $vault, string $entity): JsonResponse
    {
        $vault = $request->user()->vaults()->addressedBy($vault)->firstOrFail();

        return $this->respond($request, $this->entity($vault, $entity), 200);
    }

    public function update(Request $request, string $vault, string $entity): JsonResponse
    {
        $vault = $request->user()->vaults()->addressedBy($vault)->firstOrFail();
        $entity = $this->entity($vault, $entity);

        $fields = $entity->structureVersion->inputFields()->filter(fn (Field $field): bool => $field->canBeFilledIn());

        $this->refuseSensitiveFields($request, $fields);

        $fieldRules = FieldValueRules::for($fields, $vault);

        foreach ($fields as $field) {
            $fieldRules["fields.{$field->id}"] = ['sometimes', ...$fieldRules["fields.{$field->id}"] ?? []];
        }

        $validated = $request->validate(
            array_merge([
                'name' => ['sometimes', 'required', 'string', 'max:255'],
                'labels' => ['array'],
                'label_wordings' => ['array'],
                'year_is_unknown' => ['array'],
                'month_is_unknown' => ['array'],
                ...$this->reminderRules($fields),
            ], $fieldRules),
            [],
            $fields->mapWithKeys(fn (Field $field): array => ["fields.{$field->id}" => mb_strtolower($field->label)])->all(),
        );

        $values = $validated['fields'] ?? [];
        $reminders = $this->remindersAsked($validated['reminders'] ?? []);

        try {
            $entity = new UpdateEntity(
                user: $request->user(),
                vault: $vault,
                entity: $entity,
                name: $validated['name'] ?? $entity->name,
                values: $values,
                labels: $validated['labels'] ?? [],
                labelWordings: $validated['label_wordings'] ?? [],
                yearIsUnknown: $validated['year_is_unknown'] ?? [],
                monthIsUnknown: $validated['month_is_unknown'] ?? [],
                calendars: $validated['calendars'] ?? [],
                reminders: $reminders,
                keptFieldIds: $fields
                    ->reject(fn (Field $field): bool => array_key_exists($field->id, $values))
                    ->pluck('id')
                    ->all(),
                keptReminderFieldIds: $fields
                    ->filter(fn (Field $field): bool => $field->type->canDriveAReminder())
                    ->reject(fn (Field $field): bool => array_key_exists($field->id, $reminders))
                    ->pluck('id')
                    ->values()
                    ->all(),
                removesAFileSentEmpty: true,
            )->execute();
        } catch (EntityNeedsAName $e) {
            throw ValidationException::withMessages(['name' => $e->getMessage()]);
        } catch (DateFallsOutsideItsCalendar|FieldIsRequired|FieldValueIsNotUnique|NotEnoughRepetitions|NotEnoughStorageLeft|ReminderIsNotValid|ReminderNeedsADate|TooManyRepetitions|ValueAlreadyHasAReminder $e) {
            throw ValidationException::withMessages(['fields' => $e->getMessage()]);
        }

        return $this->respond($request, $entity, 200);
    }

    public function destroy(Request $request, string $vault, string $entity): Response
    {
        $vault = $request->user()->vaults()->addressedBy($vault)->firstOrFail();

        new DestroyEntity(
            user: $request->user(),
            vault: $vault,
            entity: $this->entity($vault, $entity),
        )->execute();

        return response()->noContent(204);
    }

    private function respond(Request $request, Entity $entity, int $status): JsonResponse
    {
        $resource = new EntityResource($entity->fresh(self::RELATIONS));
        $resource->withSensitive = $this->reachesSensitiveFields($request->user());

        return $resource->response()->setStatusCode($status);
    }

    private function entity(Vault $vault, string $uuid): Entity
    {
        return Entity::query()
            ->where('vault_id', $vault->id)
            ->where('uuid', $uuid)
            ->firstOrFail();
    }

    private function reachesSensitiveFields(User $user): bool
    {
        $token = $user->currentAccessToken();

        if (! $token instanceof PersonalAccessToken) {
            return false;
        }

        return in_array(ApiKeyScopeEnum::SensitiveFields->value, $token->abilities ?? [], true);
    }

    private function entityType(Request $request, Vault $vault, string $uuid): EntityType
    {
        return $request->user()->account->entityTypes()
            ->where('uuid', $uuid)
            ->visibleInVault($vault)
            ->firstOrFail();
    }

    /**
     * @param  Collection<int, Field>  $fields
     * @return array<string, mixed>
     */
    private function reminderRules(Collection $fields): array
    {
        $dateFieldIds = $fields
            ->filter(fn (Field $field): bool => $field->type->canDriveAReminder())
            ->pluck('id')
            ->all();

        return [
            'reminders' => $dateFieldIds === [] ? ['prohibited'] : ['array:'.implode(',', $dateFieldIds)],
            'reminders.*' => ['nullable', 'array'],
            'reminders.*.name' => ['nullable', 'string', 'max:255'],
            'reminders.*.cadence' => ['nullable', Rule::in(ReminderCadenceEnum::values())],
            'reminders.*.interval' => ['nullable', 'integer', 'min:1', 'max:'.Reminder::MAXIMUM_INTERVAL],
            'reminders.*.time' => ['nullable', 'date_format:H:i'],
            'reminders.*.timezone' => ['nullable', 'string', 'timezone'],
        ];
    }

    /**
     * The API takes a reminder as its settings, or null to take it away. The action reads the
     * answers the date panel gives, so each one is put in that shape.
     *
     * @param  array<int, array<string, mixed>|null>  $given
     * @return array<int, array<string, mixed>>
     */
    private function remindersAsked(array $given): array
    {
        $reminders = [];

        foreach ($given as $fieldId => $reminder) {
            if ($reminder === null) {
                $reminders[$fieldId] = ['on' => '0'];

                continue;
            }

            $cadence = ReminderCadenceEnum::tryFrom((string) ($reminder['cadence'] ?? '')) ?? ReminderCadenceEnum::Yearly;

            $reminders[$fieldId] = [
                'on' => '1',
                'name' => $reminder['name'] ?? null,
                'recurs' => $cadence->recurs() ? '1' : '0',
                'cadence' => $cadence->value,
                'interval' => $reminder['interval'] ?? null,
                'time' => $reminder['time'] ?? null,
                'timezone' => $reminder['timezone'] ?? null,
            ];
        }

        return $reminders;
    }
}
