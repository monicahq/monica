<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Helpers\TaskFilters;
use App\Models\Contact;
use App\Models\KnowledgeFolder;
use App\Models\KnowledgeNote;
use App\Models\Task;
use App\Models\TaskAssignment;
use App\Models\TaskLink;
use App\Models\TaskRelationship;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class TaskFiltersTest extends TestCase
{
    use RefreshDatabase;

    private User $pam;

    private Vault $vault;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(CarbonImmutable::parse('2027-02-16 02:00:00', 'UTC'));
        $this->pam = User::factory()->create(['timezone' => 'America/New_York']);
        $this->vault = Vault::factory()->create(['account_id' => $this->pam->account_id]);
    }

    #[Test]
    public function by_default_they_come_by_day_with_the_undated_last(): void
    {
        $this->task('undated');
        $this->task('later', ['due_date' => '2027-03-01']);
        $this->task('sooner', ['due_date' => '2027-02-01']);
        $this->task('same day, written after', ['due_date' => '2027-02-01']);
        Task::factory()->create(['title' => 'elsewhere']);

        $this->assertSame(['sooner', 'same day, written after', 'later', 'undated'], $this->titles([]));
        $this->assertSame(['later', 'same day, written after', 'sooner', 'undated'], $this->titles(['sort' => '-due_date']));
        $this->assertSame(['later', 'same day, written after', 'sooner', 'undated'], $this->titles(['sort' => 'title']));
    }

    #[Test]
    public function overdue_is_read_where_the_reader_lives(): void
    {
        $this->task('yesterday', ['due_date' => '2027-02-14']);
        $this->task('today in Scranton', ['due_date' => '2027-02-15']);
        $this->task('done', ['due_date' => '2027-02-14', 'status' => 'completed']);
        $this->task('undated');

        $this->assertSame(['yesterday'], $this->titles(['overdue' => 'true']));
        $this->assertEqualsCanonicalizing(['today in Scranton', 'done', 'undated'], $this->titles(['overdue' => false]));
    }

    #[Test]
    public function days_leave_out_the_one_named(): void
    {
        foreach (['2027-02-01', '2027-02-02', '2027-02-03'] as $day) {
            $this->task($day, ['due_date' => $day]);
        }

        $this->task('undated');

        $this->assertSame(['2027-02-02'], $this->titles(['due_on' => '2027-02-02']));
        $this->assertSame(['2027-02-01'], $this->titles(['due_before' => '2027-02-02']));
        $this->assertSame(['2027-02-03'], $this->titles(['due_after' => '2027-02-02']));
        $this->assertSame(['2027-02-02'], $this->titles(['due_after' => '2027-02-01', 'due_before' => '2027-02-03']));
        $this->assertSame(['undated'], $this->titles(['has_due_date' => '0']));
        $this->assertCount(3, $this->titles(['has_due_date' => '1']));
    }

    #[Test]
    public function a_completion_belongs_to_the_day_it_was_where_the_reader_lives(): void
    {
        $this->task('late on the 10th', ['status' => 'completed', 'completed_at' => '2027-02-11 04:30:00']);
        $this->task('early on the 11th', ['status' => 'completed', 'completed_at' => '2027-02-11 05:30:00']);
        $this->task('pending');

        $this->assertSame(['late on the 10th'], $this->titles(['completed_before' => '2027-02-11']));
        $this->assertSame(['early on the 11th'], $this->titles(['completed_after' => '2027-02-10']));
        $this->assertSame([], $this->titles(['completed_after' => '2027-02-11']));
        $this->assertSame(['early on the 11th', 'late on the 10th', 'pending'], $this->titles(['sort' => '-completed_at']));
    }

    #[Test]
    public function people_are_named_by_their_id_or_as_me(): void
    {
        $bob = User::factory()->create();
        TaskAssignment::factory()->create(['task_id' => $this->task('mine', ['created_by_user_id' => $bob->id])->id, 'user_id' => $this->pam->id]);
        $this->task('nobody', ['created_by_user_id' => $this->pam->id, 'status' => 'completed', 'completed_by_user_id' => $bob->id]);

        $this->assertSame(['mine'], $this->titles(['assignee' => 'me']));
        $this->assertSame([], $this->titles(['assignee' => (string) $bob->id]));
        $this->assertSame(['nobody'], $this->titles(['unassigned' => 'true']));
        $this->assertSame(['mine'], $this->titles(['unassigned' => 'false']));
        $this->assertSame(['mine'], $this->titles(['created_by' => $bob->id]));
        $this->assertSame(['nobody'], $this->titles(['created_by' => 'me', 'completed_by' => $bob->id, 'status' => 'completed']));
    }

    #[Test]
    public function search_finds_every_word_in_the_title_or_the_description(): void
    {
        $this->task('Renew the INSURANCE', ['description' => 'Ask Bob Vance']);
        $this->task('Insurance papers');

        $this->assertSame(['Renew the INSURANCE'], $this->titles(['search' => 'insurance  vance']));
        $this->assertCount(2, $this->titles(['search' => 'insurance']));
        $this->assertSame([], $this->titles(['search' => '%papers renew']));
    }

    #[Test]
    public function a_record_leads_to_the_tasks_linked_to_it(): void
    {
        $note = KnowledgeNote::factory()->create(['knowledge_folder_id' => KnowledgeFolder::factory()->create(['vault_id' => $this->vault->id])->id]);
        $mose = TaskLink::factory()->create(['task_id' => $this->task('about Mose')->id])->linkable;
        TaskLink::factory()->create(['task_id' => $this->task('about a note')->id, 'linkable_type' => $note->getMorphClass(), 'linkable_id' => $note->id]);
        $this->task('about nothing');

        $this->assertSame(['about Mose'], $this->titles(['link_type' => 'contact']));
        $this->assertSame(['about Mose'], $this->titles(['link_type' => 'contact', 'link_id' => $mose->uuid]));
        $this->assertSame([], $this->titles(['link_type' => 'note', 'link_id' => $mose->uuid]));
        $this->assertSame(['about Mose'], $this->titles(['contact' => $mose->uuid]));
        $this->assertSame(['about a note'], $this->titles(['note' => $note->uuid]));

        $mose->delete();

        $this->assertSame([], $this->titles(['link_type' => 'contact']));
    }

    #[Test]
    public function a_record_of_another_vault_is_not_found(): void
    {
        $this->expectException(ModelNotFoundException::class);

        $this->titles(['contact' => Contact::factory()->create()->uuid]);
    }

    #[Test]
    public function a_task_leads_to_those_related_to_it(): void
    {
        $quotes = $this->task('quotes');
        $roofer = $this->task('roofer');
        $this->task('alone');
        TaskRelationship::factory()->create(['task_id' => $quotes->id, 'related_task_id' => $roofer->id]);

        $this->assertSame(['roofer'], $this->titles(['related_to' => $quotes->uuid]));
        $this->assertSame(['quotes'], $this->titles(['related_to' => $roofer->uuid]));
        $this->assertSame(['roofer'], $this->titles(['blocked' => 'true']));
        $this->assertSame(['quotes', 'alone'], $this->titles(['blocked' => 'false']));
    }

    /** @param  array<string, mixed>  $attributes */
    private function task(string $title, array $attributes = []): Task
    {
        return Task::factory()->create([...$attributes, 'vault_id' => $this->vault->id, 'title' => $title]);
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return list<string>
     */
    private function titles(array $filters): array
    {
        return array_values(new TaskFilters(reader: $this->pam, vault: $this->vault, filters: $filters)->query()->pluck('title')->all());
    }
}
