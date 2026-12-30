<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Mcp;

use App\Models\Administrator;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * The Claude directory refuses a listing whose tool list and text pass 250 KB together.
 * These caps keep the list well under it. See specs/200-mcp-tool-list-size.
 */
final class McpToolListSizeTest extends TestCase
{
    use RefreshDatabase;

    private const int FULL_LIST_CAP = 230_000;

    private const int ORDINARY_LIST_CAP = 200_000;

    private const int TOOL_CAP = 4_000;

    private const int DEPTH_CAP = 5;

    #[Test]
    public function the_full_tool_list_fits_the_directory_budget(): void
    {
        $user = User::factory()->create();
        Administrator::factory()->create(['user_id' => $user->id]);

        $tools = $this->listTools($user->createToken('Every scope', ['*', 'administration'])->plainTextToken);

        $this->assertWithinCap($tools, self::FULL_LIST_CAP, 'The full tool list');
    }

    #[Test]
    public function the_tool_list_of_an_ordinary_account_fits_the_directory_budget(): void
    {
        $user = User::factory()->create();

        $tools = $this->listTools($user->createToken('Assistant')->plainTextToken);

        $this->assertWithinCap($tools, self::ORDINARY_LIST_CAP, 'The tool list of an ordinary account');
    }

    #[Test]
    public function no_tool_is_too_large_or_too_deep(): void
    {
        $user = User::factory()->create();
        Administrator::factory()->create(['user_id' => $user->id]);

        $tools = $this->listTools($user->createToken('Every scope', ['*', 'administration'])->plainTextToken);
        $offenders = [];

        foreach ($tools as $tool) {
            $size = $this->bytes($tool);
            $depth = $this->depth($tool['inputSchema'] ?? []);

            if ($size > self::TOOL_CAP) {
                $offenders[] = "{$tool['name']} is {$size} bytes, over ".self::TOOL_CAP;
            }

            if ($depth > self::DEPTH_CAP) {
                $offenders[] = "{$tool['name']} nests {$depth} schema levels, over ".self::DEPTH_CAP;
            }
        }

        $this->assertSame([], $offenders);
    }

    /** @return list<array<string, mixed>> */
    private function listTools(string $token): array
    {
        $response = $this->withToken($token)->postJson('/mcp', [
            'jsonrpc' => '2.0',
            'id' => 1,
            'method' => 'tools/list',
        ]);

        $response->assertOk();

        /** @var list<array<string, mixed>> $tools */
        $tools = $response->json('result.tools');

        return $tools;
    }

    /** @param list<array<string, mixed>> $tools */
    private function assertWithinCap(array $tools, int $cap, string $label): void
    {
        $sizes = [];

        foreach ($tools as $tool) {
            $sizes[(string) $tool['name']] = $this->bytes($tool);
        }

        $total = $this->bytes(['tools' => $tools]);

        arsort($sizes);
        $largest = collect(array_slice($sizes, 0, 5, true))
            ->map(fn (int $size, string $name): string => "{$name} ({$size})")
            ->implode(', ');

        $this->assertLessThanOrEqual($cap, $total, "{$label} is {$total} bytes over ".count($tools)." tools, over the cap of {$cap}. Largest: {$largest}.");
    }

    private function bytes(mixed $value): int
    {
        return strlen((string) json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
    }

    /**
     * Counts the object and array schemas on the deepest path, the root object being one.
     *
     * @param  array<string, mixed>  $schema
     */
    private function depth(array $schema): int
    {
        $children = [];

        foreach ((array) ($schema['properties'] ?? []) as $property) {
            $children[] = (array) $property;
        }

        if (is_array($schema['items'] ?? null)) {
            $children[] = $schema['items'];
        }

        $deepest = 0;

        foreach ($children as $child) {
            $deepest = max($deepest, $this->depth($child));
        }

        $type = (array) ($schema['type'] ?? []);
        $isContainer = in_array('object', $type, true) || in_array('array', $type, true);

        return ($isContainer ? 1 : 0) + $deepest;
    }
}
