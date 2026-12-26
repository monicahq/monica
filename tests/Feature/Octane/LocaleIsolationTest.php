<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Octane;

use App\Enums\DateFormatEnum;
use App\Enums\FieldTypeEnum;
use App\Helpers\FieldValueFormatter;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\Test;
use Tests\Fixtures\Concerns\RunsRequestsOnOneWorker;
use Tests\TestCase;

final class LocaleIsolationTest extends TestCase
{
    use RefreshDatabase;
    use RunsRequestsOnOneWorker;

    #[Test]
    public function it_answers_each_person_in_their_own_language_and_formats(): void
    {
        $jim = User::factory()->create(['locale' => 'fr_FR', 'timezone' => 'Europe/Paris']);
        $dwight = User::factory()->create(['locale' => 'en', 'timezone' => 'America/New_York', 'date_format' => DateFormatEnum::YearFirst]);
        $date = new FieldValue(['value_date' => '1984-02-03'])->setRelation('field', new Field(['type' => FieldTypeEnum::Date]));
        $number = new FieldValue(['value_number' => '1234.5'])->setRelation('field', new Field(['type' => FieldTypeEnum::Number]));

        Route::middleware(['web', 'auth'])->get('branch-sheet', fn (Request $request): array => [
            'title' => __('Vaults'),
            'timezone' => $request->user()->timezone,
            'date' => new FieldValueFormatter($request->user())->format($date),
            'number' => new FieldValueFormatter($request->user())->format($number),
        ]);

        $french = $this->onWorker($this->pageRequest($jim, 'branch-sheet'))->assertOk();
        $english = $this->onWorker($this->pageRequest($dwight, 'branch-sheet'))->assertOk();

        $french->assertExactJson(['title' => 'Coffres', 'timezone' => 'Europe/Paris', 'date' => '03/02/1984', 'number' => "1\u{00A0}234,5"]);
        $english->assertExactJson(['title' => 'Vaults', 'timezone' => 'America/New_York', 'date' => '1984-02-03', 'number' => '1,234.5']);
    }

    #[Test]
    public function it_answers_a_route_that_sets_no_language_in_the_language_of_the_instance(): void
    {
        $jim = User::factory()->create(['locale' => 'fr_FR']);
        Route::get('break-room', fn (): string => __('Vaults'));

        $this->onWorker($this->pageRequest($jim, route('vaults.index')))->assertSee('Coffres');

        $this->onWorker($this->pageRequest(null, 'break-room'))->assertContent('Vaults');
    }
}
