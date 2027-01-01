<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Helpers\GithubIssueReference;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class GithubIssueReferenceTest extends TestCase
{
    /** @return array<string, array{string, array{owner: string, repository: string, number: int}}> */
    public static function acceptedReferences(): array
    {
        return [
            'the short form' => ['monicahq/erica#1287', ['owner' => 'monicahq', 'repository' => 'erica', 'number' => 1287]],
            'the short form with spaces around' => ['  monicahq/erica#1287 ', ['owner' => 'monicahq', 'repository' => 'erica', 'number' => 1287]],
            'a repository with dots and dashes' => ['dunder-mifflin/scranton.branch#7', ['owner' => 'dunder-mifflin', 'repository' => 'scranton.branch', 'number' => 7]],
            'an issue address' => ['https://github.com/monicahq/erica/issues/1287', ['owner' => 'monicahq', 'repository' => 'erica', 'number' => 1287]],
            'a pull request address' => ['https://github.com/monicahq/monica/pull/8070', ['owner' => 'monicahq', 'repository' => 'monica', 'number' => 8070]],
            'an address with a fragment' => ['https://github.com/monicahq/erica/issues/1287#issuecomment-42', ['owner' => 'monicahq', 'repository' => 'erica', 'number' => 1287]],
            'an address with a query string' => ['https://github.com/monicahq/monica/pull/8070?w=1', ['owner' => 'monicahq', 'repository' => 'monica', 'number' => 8070]],
            'an address to the files of a pull request' => ['https://github.com/monicahq/monica/pull/8070/files', ['owner' => 'monicahq', 'repository' => 'monica', 'number' => 8070]],
            'an address with www' => ['https://www.github.com/monicahq/erica/issues/1287', ['owner' => 'monicahq', 'repository' => 'erica', 'number' => 1287]],
        ];
    }

    /** @param array{owner: string, repository: string, number: int} $expected */
    #[Test]
    #[DataProvider('acceptedReferences')]
    public function it_reads_a_reference_github_gives(string $typed, array $expected): void
    {
        $this->assertEquals($expected, GithubIssueReference::parse($typed));
    }

    /** @return array<string, array{string}> */
    public static function refusedReferences(): array
    {
        return [
            'nothing' => [''],
            'a number alone' => ['#12'],
            'a repository without a number' => ['monicahq/erica'],
            'a number of zero' => ['monicahq/erica#0'],
            'another host' => ['https://gitlab.com/monicahq/erica/issues/1287'],
            'a host that only ends like github' => ['https://notgithub.com/monicahq/erica/issues/1287'],
            'a repository page' => ['https://github.com/monicahq/erica'],
            'a discussion' => ['https://github.com/monicahq/erica/discussions/12'],
            'plain http' => ['http://github.com/monicahq/erica/issues/1287'],
            'a sentence' => ['the birthday issue'],
        ];
    }

    #[Test]
    #[DataProvider('refusedReferences')]
    public function it_refuses_anything_else(string $typed): void
    {
        $this->assertNull(GithubIssueReference::parse($typed));
    }
}
