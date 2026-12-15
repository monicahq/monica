<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

/**
 * Reads the GitHub issue or pull request an administrator typed: `owner/repository#number`, or the
 * address GitHub shows for an issue or a pull request. The screen, the API and the MCP server all
 * read it here, so they accept and refuse the same things.
 */
class GithubIssueReference
{
    private const string OWNER = '[A-Za-z0-9](?:[A-Za-z0-9-]{0,38})';

    private const string REPOSITORY = '[A-Za-z0-9._-]{1,100}';

    private const int LARGEST_NUMBER = 4294967295;

    /** @return array{owner: string, repository: string, number: int}|null */
    public static function parse(string $typed): ?array
    {
        $typed = mb_trim($typed);
        $owner = self::OWNER;
        $repository = self::REPOSITORY;

        $matched = preg_match("~^(?<owner>{$owner})/(?<repository>{$repository})#(?<number>\d{1,10})$~", $typed, $parts) === 1
            || preg_match("~^https://(?:www\.)?github\.com/(?<owner>{$owner})/(?<repository>{$repository})/(?:issues|pull)/(?<number>\d{1,10})(?:[/?#].*)?$~i", $typed, $parts) === 1;

        if (! $matched) {
            return null;
        }

        $number = (int) $parts['number'];

        if ($number < 1 || $number > self::LARGEST_NUMBER) {
            return null;
        }

        return [
            'owner' => $parts['owner'],
            'repository' => $parts['repository'],
            'number' => $number,
        ];
    }
}
