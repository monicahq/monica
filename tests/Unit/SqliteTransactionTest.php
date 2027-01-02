<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit;

use Illuminate\Support\Facades\DB;
use Override;
use PDO;
use PDOException;
use PHPUnit\Framework\Attributes\RequiresPhpExtension;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

#[RequiresPhpExtension('pdo_sqlite')]
final class SqliteTransactionTest extends TestCase
{
    private string $path;

    #[Override]
    protected function setUp(): void
    {
        parent::setUp();

        $this->path = (string) tempnam(sys_get_temp_dir(), 'monica');
        config(['database.connections.file' => [...config('database.connections.sqlite'), 'url' => null, 'database' => $this->path]]);
    }

    #[Override]
    protected function tearDown(): void
    {
        DB::purge('file');
        unlink($this->path);

        parent::tearDown();
    }

    #[Test]
    public function it_writes_after_reading_in_a_transaction_while_another_connection_wants_to_write(): void
    {
        $connection = DB::connection('file');
        $connection->statement('create table notes (body text)');
        $otherConnection = new PDO("sqlite:{$this->path}", options: [PDO::ATTR_TIMEOUT => 0]);

        $connection->transaction(function () use ($connection, $otherConnection): void {
            $connection->table('notes')->count();

            try {
                $otherConnection->exec('begin immediate');
            } catch (PDOException) {
            }

            $this->assertSame(0, (int) $otherConnection->query('select count(*) from notes')->fetchColumn());

            $connection->table('notes')->insert(['body' => 'Beets']);
        });

        $this->assertSame(['Beets'], $connection->table('notes')->pluck('body')->all());
    }
}
