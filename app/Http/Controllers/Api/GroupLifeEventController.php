<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Actions\CreateLifeEvent;
use App\Enums\ApiKeyScopeEnum;
use App\Enums\LifeEventSourceEnum;
use App\Exceptions\DateFallsOutsideItsCalendar;
use App\Exceptions\FieldIsRequired;
use App\Exceptions\FieldValueIsNotUnique;
use App\Exceptions\LifeEventCannotBeInPerson;
use App\Exceptions\LifeEventPeriodIsInvalid;
use App\Exceptions\LifeEventTypeIsNotAvailable;
use App\Exceptions\NotEnoughRepetitions;
use App\Exceptions\NotEnoughStorageLeft;
use App\Exceptions\TooManyRepetitions;
use App\Helpers\Duration;
use App\Helpers\FieldValueRules;
use App\Http\Controllers\Controller;
use App\Http\Resources\LifeEventResource;
use App\Models\Contact;
use App\Models\Field;
use App\Models\Group;
use App\Models\LifeEvent;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;

class GroupLifeEventController extends Controller
{
    use RefusesSensitiveFields;

    public function index(Request $request, string $vault, string $group): JsonResponse
    {
        $vault = $request->user()->vaults()->addressedBy($vault)->firstOrFail();

        $group = $this->group($vault, $group);

        $perPage = max(1, min(
            (int) $request->query('per_page', (string) config('monica.api_default_items_per_page')),
            (int) config('monica.api_maximum_items_per_page'),
        ));

        $validated = $request->validate([
            'in_person' => ['nullable', 'string', Rule::in(['true', 'false', 'unspecified'])],
        ]);

        $lifeEvents = LifeEvent::query()
            ->where('group_id', $group->id)
            ->when(isset($validated['in_person']), fn (Builder $query) => $query->metInPerson($validated['in_person']))
            ->with(LifeEventResource::RELATIONS)
            ->orderByDesc('happened_on')
            ->orderByDesc('id')
            ->paginate($perPage);

        $withSensitive = $this->reachesSensitiveFields($request->user());

        return response()->json([
            'data' => array_map(function (LifeEvent $lifeEvent) use ($withSensitive, $request): array {
                $resource = new LifeEventResource($lifeEvent);
                $resource->withSensitive = $withSensitive;

                return $resource->resolve($request);
            }, $lifeEvents->items()),
            'meta' => [
                'page' => $lifeEvents->currentPage(),
                'per_page' => $lifeEvents->perPage(),
                'total' => $lifeEvents->total(),
            ],
        ]);
    }

    public function create(Request $request, string $vault, string $group): JsonResponse
    {
        $vault = $request->user()->vaults()->addressedBy($vault)->firstOrFail();
        $group = $this->group($vault, $group);

        $validated = $request->validate([
            'life_event_type' => ['required', 'string'],
            'happened_on' => ['required', 'date_format:Y-m-d'],
            'ended_on' => ['nullable', 'date_format:Y-m-d'],
            'participants' => ['required', 'array', 'min:1'],
            'participants.*' => ['string', 'distinct'],
            'title' => ['nullable', 'string', 'max:255'],
            'narrative' => ['nullable', 'string', 'max:65535'],
            'location' => ['nullable', 'string', 'max:255'],
            'duration_in_minutes' => ['nullable', 'integer', 'min:1', 'max:'.Duration::LONGEST_IN_MINUTES],
            'is_in_person' => ['sometimes', 'nullable', 'boolean'],
            'fields' => ['nullable', 'array'],
        ]);

        $lifeEventType = $request->user()->account->lifeEventTypes()
            ->where('uuid', $validated['life_event_type'])
            ->firstOrFail();

        $people = array_values(array_map(
            fn (string $address): Contact => Contact::query()->where('vault_id', $vault->id)->addressedBy($address)->firstOrFail(),
            $validated['participants'],
        ));

        $fieldInput = [];

        if ($request->input('fields') !== null || $request->file('fields') !== null) {
            $fields = $lifeEventType->structure?->publishedVersion?->inputFields() ?? new Collection;

            $this->refuseSensitiveFields($request, $fields);

            $fieldInput = $request->validate(
                [...FieldValueRules::for($fields, $vault), 'year_is_unknown' => ['array'], 'month_is_unknown' => ['array']],
                [],
                $fields->mapWithKeys(fn (Field $field): array => ["fields.{$field->id}" => mb_strtolower($field->label)])->all(),
            );
        }

        try {
            $lifeEvent = new CreateLifeEvent(
                user: $request->user(),
                vault: $vault,
                contact: $people[0],
                lifeEventType: $lifeEventType,
                happenedOn: CarbonImmutable::parse($validated['happened_on']),
                endedOn: isset($validated['ended_on']) ? CarbonImmutable::parse($validated['ended_on']) : null,
                title: $validated['title'] ?? null,
                narrative: $validated['narrative'] ?? null,
                location: $validated['location'] ?? null,
                durationInMinutes: isset($validated['duration_in_minutes']) ? (int) $validated['duration_in_minutes'] : null,
                participants: array_slice($people, 1),
                values: $fieldInput['fields'] ?? [],
                yearIsUnknown: $fieldInput['year_is_unknown'] ?? [],
                monthIsUnknown: $fieldInput['month_is_unknown'] ?? [],
                calendars: $fieldInput['calendars'] ?? [],
                createdFrom: LifeEventSourceEnum::Group,
                group: $group,
                inPerson: isset($validated['is_in_person']) ? (bool) $validated['is_in_person'] : null,
                suggestInPerson: ! array_key_exists('is_in_person', $validated),
            )->execute();
        } catch (LifeEventCannotBeInPerson $e) {
            throw ValidationException::withMessages(['is_in_person' => $e->getMessage()]);
        } catch (LifeEventPeriodIsInvalid $e) {
            throw ValidationException::withMessages(['ended_on' => $e->getMessage()]);
        } catch (LifeEventTypeIsNotAvailable $e) {
            throw ValidationException::withMessages(['life_event_type' => $e->getMessage()]);
        } catch (DateFallsOutsideItsCalendar|FieldIsRequired|FieldValueIsNotUnique|NotEnoughRepetitions|NotEnoughStorageLeft|TooManyRepetitions $e) {
            throw ValidationException::withMessages(['fields' => $e->getMessage()]);
        }

        $lifeEvent = LifeEvent::query()
            ->where('vault_id', $vault->id)
            ->where('uuid', $lifeEvent->uuid)
            ->with(LifeEventResource::RELATIONS)
            ->firstOrFail();

        $resource = new LifeEventResource($lifeEvent);
        $resource->withSensitive = $this->reachesSensitiveFields($request->user());

        return $resource->response()->setStatusCode(201);
    }

    private function group(Vault $vault, string $address): Group
    {
        return Group::query()
            ->where('vault_id', $vault->id)
            ->where('uuid', $address)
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
}
