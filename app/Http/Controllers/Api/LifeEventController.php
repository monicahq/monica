<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Actions\CreateLifeEvent;
use App\Actions\DestroyLifeEvent;
use App\Actions\UpdateLifeEvent;
use App\Enums\ApiKeyScopeEnum;
use App\Enums\LifeEventSourceEnum;
use App\Enums\LogSourceEnum;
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
use App\Helpers\LifeEventTimeline;
use App\Http\Controllers\Controller;
use App\Http\Resources\LifeEventResource;
use App\Models\Contact;
use App\Models\Field;
use App\Models\LifeEvent;
use App\Models\LifeEventParticipant;
use App\Models\LifeEventType;
use App\Models\StructureVersion;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;

class LifeEventController extends Controller
{
    use RefusesSensitiveFields;

    public function index(Request $request, string $vault): JsonResponse
    {
        $vault = $request->user()->vaults()->addressedBy($vault)->firstOrFail();

        $validated = $request->validate([
            'contact' => ['nullable', 'string'],
            'life_event_type' => ['nullable', 'string'],
            'slice' => ['nullable', 'string', 'regex:/^(upcoming|past|\d{4})$/'],
            'in_person' => ['nullable', 'string', Rule::in(['true', 'false', 'unspecified'])],
        ]);

        $contact = isset($validated['contact'])
            ? Contact::query()->where('vault_id', $vault->id)->addressedBy($validated['contact'])->firstOrFail()
            : null;

        $lifeEventType = isset($validated['life_event_type'])
            ? $request->user()->account->lifeEventTypes()->withTrashed()->where('uuid', $validated['life_event_type'])->firstOrFail()
            : null;

        $perPage = max(1, min(
            (int) $request->query('per_page', (string) config('monica.api_default_items_per_page')),
            (int) config('monica.api_maximum_items_per_page'),
        ));

        $timeline = new LifeEventTimeline(
            vault: $vault,
            today: CarbonImmutable::now($request->user()->timezone)->startOfDay(),
            type: $lifeEventType,
            contact: $contact,
        );

        $lifeEvents = $timeline->query($validated['slice'] ?? LifeEventTimeline::EVERYTHING)
            ->when(isset($validated['in_person']), fn (Builder $query) => $query->metInPerson($validated['in_person']))
            ->with(LifeEventResource::RELATIONS)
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

    public function show(Request $request, string $vault, string $lifeEvent): JsonResponse
    {
        $vault = $request->user()->vaults()->addressedBy($vault)->firstOrFail();

        $lifeEvent = $this->lifeEvent($vault, $lifeEvent);

        return $this->answer($request, $lifeEvent, 200);
    }

    public function create(Request $request, string $vault): JsonResponse
    {
        $vault = $request->user()->vaults()->addressedBy($vault)->firstOrFail();

        $validated = $request->validate($this->rules(isCreating: true));

        $lifeEventType = $this->lifeEventType($request, $validated['life_event_type']);
        $people = $this->participants($vault, $validated['participants']);
        $fieldInput = $this->fieldInput($request, $vault, $lifeEventType->structure?->publishedVersion, keepsTheFilesLeftOut: false);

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
                values: $fieldInput['values'] ?? [],
                yearIsUnknown: $fieldInput['yearIsUnknown'] ?? [],
                monthIsUnknown: $fieldInput['monthIsUnknown'] ?? [],
                calendars: $fieldInput['calendars'] ?? [],
                createdFrom: request()->attributes->get('log_source') === LogSourceEnum::Mcp ? LifeEventSourceEnum::Mcp : LifeEventSourceEnum::Api,
                userWasThere: isset($validated['user_was_there']) ? (bool) $validated['user_was_there'] : null,
                inPerson: isset($validated['is_in_person']) ? (bool) $validated['is_in_person'] : null,
                suggestInPerson: ! array_key_exists('is_in_person', $validated),
            )->execute();
        } catch (LifeEventCannotBeInPerson $e) {
            throw ValidationException::withMessages(['is_in_person' => $e->getMessage()]);
        } catch (LifeEventPeriodIsInvalid $e) {
            throw ValidationException::withMessages(['ended_on' => $e->getMessage()]);
        } catch (LifeEventTypeIsNotAvailable $e) {
            throw ValidationException::withMessages(['life_event_type' => $e->getMessage()]);
        } catch (AuthorizationException $e) {
            throw ValidationException::withMessages(['user_was_there' => $e->getMessage()]);
        } catch (DateFallsOutsideItsCalendar|FieldIsRequired|FieldValueIsNotUnique|NotEnoughRepetitions|NotEnoughStorageLeft|TooManyRepetitions $e) {
            throw ValidationException::withMessages(['fields' => $e->getMessage()]);
        }

        return $this->answer($request, $this->lifeEvent($vault, $lifeEvent->uuid), 201);
    }

    public function update(Request $request, string $vault, string $lifeEvent): JsonResponse
    {
        $vault = $request->user()->vaults()->addressedBy($vault)->firstOrFail();
        $lifeEvent = $this->lifeEvent($vault, $lifeEvent);

        $validated = $request->validate($this->rules(isCreating: false));

        $lifeEventType = isset($validated['life_event_type']) ? $this->lifeEventType($request, $validated['life_event_type']) : $lifeEvent->lifeEventType;
        $subject = $this->subject($lifeEvent);
        $people = isset($validated['participants'])
            ? $this->participants($vault, $validated['participants'])
            : $lifeEvent->participants
                ->map(fn (LifeEventParticipant $participation): mixed => $participation->participant)
                ->filter(fn (mixed $person): bool => $person instanceof Contact)
                ->values()
                ->all();

        if ($people[0]->id !== $subject->id) {
            throw ValidationException::withMessages(['participants' => __('The first participant has to stay the person the life event is recorded for.')]);
        }

        $version = $lifeEventType->id === $lifeEvent->life_event_type_id
            ? $lifeEvent->structureVersion
            : $lifeEventType->structure?->publishedVersion;

        $fieldInput = $this->fieldInput($request, $vault, $version, keepsTheFilesLeftOut: $version?->id === $lifeEvent->structure_version_id);
        $values = $fieldInput['values'] ?? null;

        $durationInMinutes = $lifeEvent->duration_in_minutes;

        if (array_key_exists('duration_in_minutes', $validated)) {
            $durationInMinutes = $validated['duration_in_minutes'] === null ? null : (int) $validated['duration_in_minutes'];
        }

        try {
            new UpdateLifeEvent(
                user: $request->user(),
                vault: $vault,
                contact: $subject,
                lifeEvent: $lifeEvent,
                lifeEventType: $lifeEventType,
                happenedOn: isset($validated['happened_on']) ? CarbonImmutable::parse($validated['happened_on']) : $lifeEvent->happened_on,
                changesEndedOn: array_key_exists('ended_on', $validated),
                endedOn: isset($validated['ended_on']) ? CarbonImmutable::parse($validated['ended_on']) : null,
                userWasThere: array_key_exists('user_was_there', $validated) ? (bool) $validated['user_was_there'] : $lifeEvent->user_was_there,
                title: array_key_exists('title', $validated) ? $validated['title'] : $lifeEvent->title,
                narrative: array_key_exists('narrative', $validated) ? $validated['narrative'] : $lifeEvent->narrative,
                location: array_key_exists('location', $validated) ? $validated['location'] : $lifeEvent->location,
                durationInMinutes: $durationInMinutes,
                participants: array_slice($people, 1),
                values: $values,
                yearIsUnknown: $fieldInput['yearIsUnknown'] ?? [],
                monthIsUnknown: $fieldInput['monthIsUnknown'] ?? [],
                calendars: $fieldInput['calendars'] ?? [],
                keptFieldIds: $this->fieldIdsOutOfReach($request, $version?->inputFields() ?? new Collection),
                removesAFileSentEmpty: true,
                changesInPerson: array_key_exists('is_in_person', $validated),
                inPerson: isset($validated['is_in_person']) ? (bool) $validated['is_in_person'] : null,
            )->execute();
        } catch (LifeEventCannotBeInPerson $e) {
            throw ValidationException::withMessages(['is_in_person' => $e->getMessage()]);
        } catch (LifeEventPeriodIsInvalid $e) {
            throw ValidationException::withMessages(['ended_on' => $e->getMessage()]);
        } catch (LifeEventTypeIsNotAvailable $e) {
            throw ValidationException::withMessages(['life_event_type' => $e->getMessage()]);
        } catch (AuthorizationException $e) {
            throw ValidationException::withMessages(['user_was_there' => $e->getMessage()]);
        } catch (DateFallsOutsideItsCalendar|FieldIsRequired|FieldValueIsNotUnique|NotEnoughRepetitions|NotEnoughStorageLeft|TooManyRepetitions $e) {
            throw ValidationException::withMessages(['fields' => $e->getMessage()]);
        }

        return $this->answer($request, $this->lifeEvent($vault, $lifeEvent->uuid), 200);
    }

    public function destroy(Request $request, string $vault, string $lifeEvent): Response
    {
        $vault = $request->user()->vaults()->addressedBy($vault)->firstOrFail();
        $lifeEvent = $this->lifeEvent($vault, $lifeEvent);

        new DestroyLifeEvent(
            user: $request->user(),
            vault: $vault,
            contact: $this->subject($lifeEvent),
            lifeEvent: $lifeEvent,
        )->execute();

        return response()->noContent(204);
    }

    private function answer(Request $request, LifeEvent $lifeEvent, int $status): JsonResponse
    {
        $resource = new LifeEventResource($lifeEvent);
        $resource->withSensitive = $this->reachesSensitiveFields($request->user());

        return $resource->response()->setStatusCode($status);
    }

    private function lifeEvent(Vault $vault, string $address): LifeEvent
    {
        return LifeEvent::query()
            ->where('vault_id', $vault->id)
            ->where('uuid', $address)
            ->with(LifeEventResource::RELATIONS)
            ->firstOrFail();
    }

    /** @return array<string, array<int, string>> */
    private function rules(bool $isCreating): array
    {
        $sometimes = $isCreating ? [] : ['sometimes'];

        return [
            'life_event_type' => [...$sometimes, 'required', 'string'],
            'happened_on' => [...$sometimes, 'required', 'date_format:Y-m-d'],
            'ended_on' => [...$sometimes, 'nullable', 'date_format:Y-m-d'],
            'participants' => [...$sometimes, 'required', 'array', 'min:1'],
            'participants.*' => ['string', 'distinct'],
            'title' => [...$sometimes, 'nullable', 'string', 'max:255'],
            'narrative' => [...$sometimes, 'nullable', 'string', 'max:65535'],
            'location' => [...$sometimes, 'nullable', 'string', 'max:255'],
            'duration_in_minutes' => [...$sometimes, 'nullable', 'integer', 'min:1', 'max:'.Duration::LONGEST_IN_MINUTES],
            'user_was_there' => [...$sometimes, 'boolean'],
            'is_in_person' => ['sometimes', 'nullable', 'boolean'],
            'fields' => ['nullable', 'array'],
        ];
    }

    private function lifeEventType(Request $request, string $uuid): LifeEventType
    {
        return $request->user()->account->lifeEventTypes()
            ->where('uuid', $uuid)
            ->firstOrFail();
    }

    /**
     * @param  array<int, string>  $addresses
     * @return list<Contact>
     */
    private function participants(Vault $vault, array $addresses): array
    {
        $uuids = array_values(array_filter($addresses, fn (string $address): bool => Str::isUuid($address)));

        $contacts = Contact::query()
            ->where('vault_id', $vault->id)
            ->where(fn (Builder $query): Builder => $query->whereIn('slug', $addresses)->orWhereIn('uuid', $uuids))
            ->get();

        return array_values(array_map(
            fn (string $address): Contact => $contacts->firstWhere('slug', $address)
                ?? $contacts->firstWhere('uuid', $address)
                ?? throw new ModelNotFoundException()->setModel(Contact::class),
            $addresses,
        ));
    }

    private function subject(LifeEvent $lifeEvent): Contact
    {
        $subject = $lifeEvent->participants
            ->map(fn (LifeEventParticipant $participation): mixed => $participation->participant)
            ->first(fn (mixed $person): bool => $person instanceof Contact);

        if (! $subject instanceof Contact) {
            throw ValidationException::withMessages(['participants' => __('Nobody who took part in this life event is left, so it cannot be changed here.')]);
        }

        return $subject;
    }

    /** @return array{values: array<int, mixed>, yearIsUnknown: array<int, bool>, monthIsUnknown: array<int, bool>, calendars: array<int, string|null>}|null */
    private function fieldInput(Request $request, Vault $vault, ?StructureVersion $version, bool $keepsTheFilesLeftOut): ?array
    {
        if ($request->input('fields') === null && $request->file('fields') === null) {
            return null;
        }

        $fields = $version?->inputFields() ?? new Collection;
        $this->refuseSensitiveFields($request, $fields);

        $rules = FieldValueRules::for($fields, $vault);

        foreach ($keepsTheFilesLeftOut ? $fields : [] as $field) {
            if ($field->type->holdsAFile()) {
                $rules["fields.{$field->id}"] = ['sometimes', ...$rules["fields.{$field->id}"] ?? []];
            }
        }

        $validated = $request->validate(
            [...$rules, 'year_is_unknown' => ['array'], 'month_is_unknown' => ['array']],
            [],
            $fields->mapWithKeys(fn (Field $field): array => ["fields.{$field->id}" => mb_strtolower($field->label)])->all(),
        );

        return [
            'values' => $validated['fields'] ?? [],
            'yearIsUnknown' => $validated['year_is_unknown'] ?? [],
            'monthIsUnknown' => $validated['month_is_unknown'] ?? [],
            'calendars' => $validated['calendars'] ?? [],
        ];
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
