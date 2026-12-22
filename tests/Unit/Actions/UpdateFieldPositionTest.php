<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\UpdateFieldPosition;
use App\Enums\UserActionEnum;
use App\Enums\VersionStatusEnum;
use App\Exceptions\PublishedVersionIsFrozen;
use App\Jobs\LogUserAction;
use App\Models\Field;
use App\Models\Section;
use App\Models\SectionVersion;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class UpdateFieldPositionTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_moves_a_field_up_the_section(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $section = Section::factory()->create(['account_id' => $user->account_id, 'name' => 'Address']);
        $version = SectionVersion::factory()->create(['section_id' => $section->id]);
        $street = Field::factory()->create(['section_version_id' => $version->id, 'position' => 1]);
        $city = Field::factory()->create(['section_version_id' => $version->id, 'position' => 2]);
        $country = Field::factory()->create(['section_version_id' => $version->id, 'label' => 'Country', 'position' => 3]);

        new UpdateFieldPosition(user: $user, field: $country, position: 1)->execute();

        $this->assertEquals(1, $country->fresh()->position);
        $this->assertEquals(2, $street->fresh()->position);
        $this->assertEquals(3, $city->fresh()->position);

        Queue::assertPushedOn('low', LogUserAction::class, function (LogUserAction $job): bool {
            return $job->action === UserActionEnum::FieldPositionUpdate
                && $job->parameters === ['label' => 'Country', 'name' => 'Address'];
        });
    }

    #[Test]
    public function it_reads_the_section_version_once_whatever_the_number_of_fields(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $version = SectionVersion::factory()->create(['account_id' => $user->account_id]);
        $fields = Field::factory()->count(6)->sequence(fn ($sequence): array => ['position' => $sequence->index + 1])->create(['section_version_id' => $version->id]);
        $field = Field::query()->findOrFail($fields->last()->id);

        $reads = 0;
        DB::listen(function (QueryExecuted $query) use (&$reads): void {
            if (str_starts_with(str_replace(['"', '`'], '', $query->sql), 'select * from section_versions')) {
                $reads++;
            }
        });

        new UpdateFieldPosition(user: $user, field: $field, position: 1)->execute();

        $this->assertSame(1, $reads);
        $this->assertEquals(1, $field->fresh()->position);
    }

    #[Test]
    public function it_puts_a_field_last_when_the_position_is_past_the_end(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $version = SectionVersion::factory()->create(['account_id' => $user->account_id]);
        $street = Field::factory()->create(['section_version_id' => $version->id, 'position' => 1]);
        $city = Field::factory()->create(['section_version_id' => $version->id, 'position' => 2]);

        new UpdateFieldPosition(user: $user, field: $street, position: 99)->execute();

        $this->assertEquals(1, $city->fresh()->position);
        $this->assertEquals(2, $street->fresh()->position);
    }

    #[Test]
    public function it_moves_a_field_among_its_own_siblings_only(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $version = SectionVersion::factory()->create(['account_id' => $user->account_id]);
        $outside = Field::factory()->create(['section_version_id' => $version->id, 'position' => 1]);
        $repeater = Field::factory()->repeater()->create(['section_version_id' => $version->id, 'position' => 2]);
        $label = Field::factory()->create([
            'section_version_id' => $version->id,
            'parent_field_id' => $repeater->id,
            'position' => 1,
        ]);
        $number = Field::factory()->create([
            'section_version_id' => $version->id,
            'parent_field_id' => $repeater->id,
            'position' => 2,
        ]);

        new UpdateFieldPosition(user: $user, field: $number, position: 1)->execute();

        $this->assertEquals(1, $number->fresh()->position);
        $this->assertEquals(2, $label->fresh()->position);
        $this->assertEquals(1, $outside->fresh()->position);
    }

    #[Test]
    public function it_refuses_to_reorder_a_published_section(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $version = SectionVersion::factory()->create(['account_id' => $user->account_id]);
        $field = Field::factory()->create(['section_version_id' => $version->id, 'position' => 1]);
        $version->update(['status' => VersionStatusEnum::Published, 'published_at' => now()]);

        $this->expectException(PublishedVersionIsFrozen::class);

        new UpdateFieldPosition(user: $user, field: $field->fresh(), position: 1)->execute();
    }

    #[Test]
    public function it_refuses_a_field_from_another_account(): void
    {
        Queue::fake();

        $michael = User::factory()->create();
        $field = Field::factory()->create();

        $this->expectException(ModelNotFoundException::class);

        new UpdateFieldPosition(user: $michael, field: $field, position: 1)->execute();
    }
}
