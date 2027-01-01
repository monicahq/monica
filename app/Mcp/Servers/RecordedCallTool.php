<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Servers;

use App\Enums\IntegrationCallResultEnum;
use App\Enums\IntegrationOperationEnum;
use App\Enums\IntegrationProtocolEnum;
use App\Enums\MeasurementEnum;
use App\Helpers\IntegrationConnection;
use App\Helpers\IntegrationPayload;
use App\Helpers\Measurement;
use App\Mcp\Tools\ResolveContact;
use App\Models\IntegrationCall;
use App\Models\Task;
use App\Models\User;
use App\Models\Vault;
use Generator;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Container\Container;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;
use Laravel\Mcp\Exceptions\JsonRpcException;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Contracts\Errable;
use Laravel\Mcp\Server\Contracts\Method;
use Laravel\Mcp\Server\Methods\Concerns\InteractsWithResponses;
use Laravel\Mcp\Server\ServerContext;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Transport\JsonRpcRequest;
use Laravel\Mcp\Transport\JsonRpcResponse;
use RuntimeException;
use Throwable;

/**
 * The `tools/call` method of the MCP server, recording every call in the integration activity.
 *
 * It does what the package's `CallTool` and `ToolInvoker` do, and keeps the exception a tool raised
 * before the package turns it into plain text, since that text no longer says whether the call was
 * refused, given wrong parameters or broke. The row is written before the tool runs, as
 * interrupted, so a call that never returns can never read as a success. The route only admits an
 * API key or a connected assistant, so every call that reaches here is recorded. Only identifiers
 * and the names of refused fields are kept, never the arguments or the answer themselves.
 */
class RecordedCallTool implements Errable, Method
{
    use InteractsWithResponses {
        toErrorResponse as private convertToErrorResponse;
    }

    private ?Throwable $failure = null;

    /**
     * @return JsonRpcResponse|Generator<JsonRpcResponse>
     *
     * @throws JsonRpcException
     */
    public function handle(JsonRpcRequest $request, ServerContext $context): Generator|JsonRpcResponse
    {
        $name = $request->get('name');
        $tool = $context->tools()->first(fn (Tool $tool): bool => $tool->name() === $name);
        $call = $tool instanceof ResolveContact ? null : $this->open($request, is_string($name) ? $name : '', $tool);
        $startedAt = hrtime(true);

        if ($tool === null) {
            $message = is_null($name) ? 'Missing [name] parameter.' : "Tool [{$name}] not found.";

            Measurement::count(MeasurementEnum::McpToolCalled, ['tool' => 'unknown', 'outcome' => IntegrationCallResultEnum::InvalidParameters]);

            $call?->update([
                'result' => IntegrationCallResultEnum::InvalidParameters,
                'error_code' => -32602,
                'duration_in_milliseconds' => $this->millisecondsSince($startedAt),
            ]);

            throw new JsonRpcException($message, -32602, $request->id);
        }

        $response = $this->callHandler(fn (): mixed => Container::getInstance()->call([$tool, 'handle']), $request);

        if (is_iterable($response)) {
            return $this->streamAndClose($tool->name(), $call, $startedAt, $this->toJsonRpcStreamedResponse($request, $response, $this->serializable($tool)));
        }

        $answer = $this->toJsonRpcResponse($request, $response, $this->serializable($tool));

        $this->close($tool->name(), $call, $startedAt, $answer);

        return $answer;
    }

    protected function toErrorResponse(Throwable $e): Response
    {
        $this->failure = $e;

        return $this->convertToErrorResponse($e);
    }

    protected function serializable(Tool $tool): callable
    {
        return fn (ResponseFactory $factory): array => $factory->mergeStructuredContent(
            $factory->mergeMeta([
                'content' => $factory->responses()->map(fn (Response $response): array => $response->content()->toTool($tool))->all(),
                'isError' => $factory->responses()->contains(fn (Response $response): bool => $response->isError()),
            ])
        );
    }

    private function open(JsonRpcRequest $request, string $name, ?Tool $tool): ?IntegrationCall
    {
        $http = request();
        $user = $http->user();
        $connection = $http->attributes->get('integration_connection');

        $http->attributes->remove('mcp_vault');
        $http->attributes->remove('mcp_subject');

        if (! $user instanceof User || ! $connection instanceof IntegrationConnection) {
            return null;
        }

        $arguments = $request->params['arguments'] ?? [];
        $parameters = IntegrationPayload::fromArguments(is_array($arguments) ? $arguments : []);

        $call = IntegrationCall::query()->create([
            'account_id' => $user->account_id,
            'user_id' => $user->id,
            'protocol' => IntegrationProtocolEnum::Mcp,
            'connection_type' => $connection->type,
            'connection_id' => $connection->id,
            'connection_name' => $connection->name,
            'client_id' => $connection->clientId,
            'client_name' => $connection->clientName,
            'operation_name' => $name,
            'operation' => $this->operation($tool),
            'result' => IntegrationCallResultEnum::Interrupted,
            'parameters' => $parameters['text'],
            'parameters_truncated' => $parameters['truncated'],
            'external_request_id' => (string) $request->id,
            'ip_address' => $http->ip(),
            'started_at' => now(),
        ]);

        $http->attributes->set('integration_call', $call);

        return $call;
    }

    private function operation(?Tool $tool): ?IntegrationOperationEnum
    {
        if ($tool === null || ! method_exists($tool, 'mirrors')) {
            return null;
        }

        $route = Route::getRoutes()->getByName($tool->mirrors());

        return $route === null ? null : IntegrationOperationEnum::forRoute($route);
    }

    /**
     * @param  Generator<JsonRpcResponse>  $messages
     * @return Generator<JsonRpcResponse>
     */
    private function streamAndClose(string $name, ?IntegrationCall $call, int|float $startedAt, Generator $messages): Generator
    {
        $last = null;

        foreach ($messages as $message) {
            $last = $message;

            yield $message;
        }

        if ($last !== null) {
            $this->close($name, $call, $startedAt, $last);
        }
    }

    private function close(string $name, ?IntegrationCall $call, int|float $startedAt, JsonRpcResponse $answer): void
    {
        /** @var array{content?: list<array<string, mixed>>, isError?: bool} $result */
        $result = $answer->content['result'] ?? [];
        $isError = $result['isError'] ?? false;

        Measurement::count(MeasurementEnum::McpToolCalled, ['tool' => $name, 'outcome' => $this->result($isError)]);

        if ($call === null) {
            return;
        }

        $vault = request()->attributes->get('mcp_vault');
        $subject = request()->attributes->get('mcp_subject');
        $reachedVault = $vault instanceof Vault && $vault->account_id === $call->account_id ? $vault : null;
        $reachedSubject = $subject instanceof Model ? $subject : null;
        $errorCode = $this->failure instanceof ValidationException ? -32602 : -32603;

        $closing = [
            'result' => $this->result($isError),
            'error_code' => $isError ? $errorCode : null,
            'error_message' => $isError ? IntegrationPayload::refusedFields($this->failure) : null,
            'vault_id' => $reachedVault?->id,
            'vault_name' => $reachedVault?->name,
            'subject_type' => $reachedSubject?->getMorphClass(),
            'subject_id' => $reachedSubject?->getKey(),
            'subject_label' => $reachedSubject === null ? null : $this->label($reachedSubject),
            'duration_in_milliseconds' => $this->millisecondsSince($startedAt),
        ];

        // The database error would carry the bindings, which name the record, to monitoring.
        try {
            $call->update($closing);
        } catch (Throwable) {
            report(new RuntimeException("Integration call {$call->id} could not be closed."));
        }
    }

    private function result(bool $isError): IntegrationCallResultEnum
    {
        if (! $isError) {
            return IntegrationCallResultEnum::Succeeded;
        }

        return match (true) {
            $this->failure === null => IntegrationCallResultEnum::Refused,
            $this->failure instanceof ValidationException && array_keys($this->failure->errors()) === ['address'] => IntegrationCallResultEnum::Refused,
            $this->failure instanceof ValidationException => IntegrationCallResultEnum::InvalidParameters,
            $this->failure instanceof AuthorizationException, $this->failure instanceof AuthenticationException => IntegrationCallResultEnum::Refused,
            default => IntegrationCallResultEnum::Error,
        };
    }

    private function label(Model $record): ?string
    {
        // A task says what somebody intends to do, which an audit trail has no business keeping.
        if ($record instanceof Task) {
            return null;
        }

        foreach (['name', 'label', 'title', 'subject'] as $attribute) {
            $value = $record->getAttribute($attribute);

            if (is_string($value) && $value !== '') {
                return mb_substr($value, 0, 255);
            }
        }

        return null;
    }

    private function millisecondsSince(int|float $startedAt): int
    {
        return (int) round((hrtime(true) - $startedAt) / 1_000_000);
    }
}
