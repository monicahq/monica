<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Console\Commands;

use App\Enums\MarketplaceCategoryEnum;
use App\Models\Contact;
use App\Models\MarketplaceCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Sleep;
use Laravel\Passport\Passport;
use Laravel\Scout\EngineManager;
use Laravel\Scout\Engines\MeilisearchEngine;
use Override;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SetupApplicationCommandTest extends TestCase
{
    use RefreshDatabase;

    private string $compiledViews;

    #[Override]
    protected function setUp(): void
    {
        parent::setUp();

        $this->compiledViews = sys_get_temp_dir().'/'.uniqid('compiled-views-');
        mkdir($this->compiledViews);
        config()->set('view.compiled', $this->compiledViews);

        config()->set('monica.commit', 'c0ffee');
        DB::table('seeded_versions')->insert(['version' => 'c0ffee', 'created_at' => now(), 'updated_at' => now()]);
    }

    #[Override]
    protected function tearDown(): void
    {
        rmdir($this->compiledViews);

        parent::tearDown();
    }

    #[Test]
    public function it_prepares_the_checkout_and_the_database(): void
    {
        $this->artisan('monica:setup', ['--force' => true])
            ->expectsOutputToContain('Clearing the application cache')
            ->expectsOutputToContain('Bringing the database up to date')
            ->assertSuccessful();
    }

    #[Test]
    public function it_prepares_only_the_checkout_when_asked_for_the_build(): void
    {
        $this->artisan('monica:setup', ['--force' => true, '--build' => true])
            ->expectsOutputToContain('Clearing the application cache')
            ->doesntExpectOutputToContain('Bringing the database up to date')
            ->assertSuccessful();
    }

    #[Test]
    public function it_touches_only_the_database_when_asked_for_the_deploy(): void
    {
        $this->artisan('monica:setup', ['--force' => true, '--deploy' => true])
            ->expectsOutputToContain('Bringing the database up to date')
            ->doesntExpectOutputToContain('Clearing the application cache')
            ->assertSuccessful();
    }

    #[Test]
    public function it_seeds_the_reference_data_of_a_first_install(): void
    {
        DB::table('seeded_versions')->delete();
        $this->app->detectEnvironment(fn (): string => 'production');

        $this->artisan('monica:setup', ['--force' => true, '--deploy' => true])
            ->expectsOutputToContain('Filling the reference data')
            ->assertSuccessful();

        $this->assertSame(count(MarketplaceCategoryEnum::cases()), MarketplaceCategory::query()->count());
        $this->assertSame(['c0ffee'], DB::table('seeded_versions')->pluck('version')->all());
    }

    #[Test]
    public function it_skips_the_seed_when_this_version_was_already_seeded(): void
    {
        $this->artisan('monica:setup', ['--force' => true, '--deploy' => true])
            ->expectsOutputToContain('The reference data is already up to date for this version')
            ->doesntExpectOutputToContain('Filling the reference data')
            ->assertSuccessful();

        $this->assertSame(0, MarketplaceCategory::query()->count());
        $this->assertSame(1, DB::table('seeded_versions')->count());
    }

    #[Test]
    public function it_leaves_the_seed_and_the_recorded_version_alone_for_the_build(): void
    {
        DB::table('seeded_versions')->delete();

        $this->artisan('monica:setup', ['--force' => true, '--build' => true])
            ->doesntExpectOutputToContain('Filling the reference data')
            ->doesntExpectOutputToContain('The reference data is already up to date for this version')
            ->assertSuccessful();

        $this->assertSame(0, DB::table('seeded_versions')->count());
    }

    #[Test]
    public function it_seeds_again_and_records_the_version_after_an_update(): void
    {
        config()->set('monica.commit', 'decade');
        $this->app->detectEnvironment(fn (): string => 'production');

        $this->artisan('monica:setup', ['--force' => true, '--deploy' => true])
            ->expectsOutputToContain('Filling the reference data')
            ->assertSuccessful();

        $this->assertSame(count(MarketplaceCategoryEnum::cases()), MarketplaceCategory::query()->count());
        $this->assertSame(['c0ffee', 'decade'], DB::table('seeded_versions')->orderBy('id')->pluck('version')->all());
    }

    #[Test]
    public function it_records_the_release_when_no_commit_is_known(): void
    {
        config()->set('monica.commit', '');
        config()->set('monica.version', 'v5.1.0');
        $this->app->detectEnvironment(fn (): string => 'production');

        $this->artisan('monica:setup', ['--force' => true, '--deploy' => true])
            ->expectsOutputToContain('Filling the reference data')
            ->assertSuccessful();

        $this->assertSame('v5.1.0', DB::table('seeded_versions')->orderByDesc('id')->value('version'));
    }

    #[Test]
    public function it_seeds_without_recording_anything_when_the_version_is_unknown(): void
    {
        config()->set('monica.commit', '');
        config()->set('monica.version', '0.0.0');
        $this->app->detectEnvironment(fn (): string => 'production');

        $this->artisan('monica:setup', ['--force' => true, '--deploy' => true])
            ->expectsOutputToContain('Filling the reference data')
            ->assertSuccessful();

        $this->assertSame(count(MarketplaceCategoryEnum::cases()), MarketplaceCategory::query()->count());
        $this->assertSame(['c0ffee'], DB::table('seeded_versions')->pluck('version')->all());
    }

    #[Test]
    public function it_sends_the_search_engine_the_settings_its_indexes_lost(): void
    {
        $this->useSearchEngine();

        /** @var MeilisearchEngine $engine */
        $engine = resolve(EngineManager::class)->engine('meilisearch');
        $index = $engine->index((new Contact)->searchableAs());
        $index->resetFilterableAttributes();
        $this->waitForSearchEngine();

        $this->artisan('monica:setup', ['--force' => true, '--deploy' => true])
            ->expectsOutputToContain('Sending the search engine the settings of its indexes')
            ->assertSuccessful();

        $this->waitForSearchEngine();

        $this->assertContains('vault_id', $index->getFilterableAttributes());
    }

    #[Test]
    public function it_sends_no_settings_to_an_engine_that_keeps_none(): void
    {
        $this->artisan('monica:setup', ['--force' => true, '--deploy' => true])
            ->doesntExpectOutputToContain('Sending the search engine the settings of its indexes')
            ->assertSuccessful();
    }

    #[Test]
    public function it_generates_the_keys_that_sign_oauth_tokens_when_there_are_none(): void
    {
        $keys = sys_get_temp_dir().'/'.uniqid('oauth-keys-');
        mkdir($keys);
        Passport::loadKeysFrom($keys);

        try {
            $this->artisan('monica:setup', ['--force' => true, '--build' => true])
                ->expectsOutputToContain('Generating the keys that sign OAuth tokens')
                ->assertSuccessful();

            $this->assertFileExists("{$keys}/oauth-private.key");
            $this->assertFileExists("{$keys}/oauth-public.key");
        } finally {
            array_map(unlink(...), glob("{$keys}/*"));
            rmdir($keys);
            Passport::$keyPath = null;
        }
    }

    #[Test]
    public function it_keeps_the_oauth_keys_the_environment_supplies(): void
    {
        config()->set('passport.private_key', 'the-key-the-environment-supplies');

        $this->artisan('monica:setup', ['--force' => true, '--build' => true])
            ->doesntExpectOutputToContain('Generating the keys that sign OAuth tokens')
            ->assertSuccessful();
    }

    #[Test]
    public function it_stops_when_it_cannot_write_to_the_storage(): void
    {
        config()->set('view.compiled', "{$this->compiledViews}/missing");

        $this->artisan('monica:setup', ['--force' => true])
            ->expectsOutputToContain("Monica cannot write to {$this->compiledViews}/missing")
            ->doesntExpectOutputToContain('Clearing the application cache')
            ->doesntExpectOutputToContain('Bringing the database up to date')
            ->assertFailed();
    }

    #[Test]
    public function it_stops_when_the_database_never_answers(): void
    {
        Sleep::fake();
        $testingConnection = config('database.default');
        config()->set('database.connections.unreachable', $this->unreachableConnection());
        config()->set('database.default', 'unreachable');

        $this->artisan('monica:setup', ['--force' => true, '--deploy' => true])
            ->expectsOutputToContain('Waiting for the database to answer')
            ->expectsOutputToContain('The database did not answer after 30 attempts')
            ->expectsOutputToContain('Connection refused')
            ->doesntExpectOutputToContain('Bringing the database up to date')
            ->assertFailed();

        config()->set('database.default', $testingConnection);

        Sleep::assertSleptTimes(29);
    }

    #[Test]
    public function it_prepares_the_database_once_it_answers(): void
    {
        Sleep::fake();
        $testingConnection = config('database.default');
        config()->set('database.connections.unreachable', $this->unreachableConnection());
        config()->set('database.default', 'unreachable');
        Sleep::whenFakingSleep(fn () => config()->set('database.default', $testingConnection));

        $this->artisan('monica:setup', ['--force' => true, '--deploy' => true])
            ->expectsOutputToContain('Waiting for the database to answer')
            ->expectsOutputToContain('Bringing the database up to date')
            ->assertSuccessful();

        Sleep::assertSleptTimes(1);
    }

    #[Test]
    public function it_creates_a_missing_sqlite_database(): void
    {
        $testingConnection = config('database.default');
        $path = sys_get_temp_dir().'/'.uniqid('monica-').'.sqlite';
        config()->set('database.connections.created', [
            'driver' => 'sqlite',
            'database' => $path,
            'prefix' => '',
            'foreign_key_constraints' => true,
        ]);
        config()->set('database.default', 'created');
        config()->set('telescope.storage.database.connection', 'created');

        try {
            $this->artisan('monica:setup', ['--force' => true, '--deploy' => true])
                ->expectsOutputToContain('Creating the SQLite database at')
                ->expectsOutputToContain('Bringing the database up to date')
                ->assertSuccessful();

            $this->assertFileExists($path);
        } finally {
            config()->set('database.default', $testingConnection);
            DB::purge('created');

            if (file_exists($path)) {
                unlink($path);
            }
        }
    }

    #[Test]
    #[RunInSeparateProcess]
    public function it_refuses_to_run_in_production_without_being_forced(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');

        $this->artisan('monica:setup')
            ->expectsConfirmation('Are you sure you want to run this command?', 'no')
            ->doesntExpectOutputToContain('Bringing the database up to date')
            ->assertFailed();
    }

    /**
     * @return array<string, mixed>
     */
    private function unreachableConnection(): array
    {
        return [
            'driver' => 'mysql',
            'host' => '127.0.0.1',
            'port' => 1,
            'database' => 'monica',
            'username' => 'monica',
            'password' => '',
        ];
    }
}
