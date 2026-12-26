<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Octane;

use App\Helpers\KnowledgeMarkdown;
use App\Models\KnowledgeFolder;
use App\Models\KnowledgeNote;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\Fixtures\Concerns\RunsRequestsOnOneWorker;
use Tests\TestCase;

final class MarkdownIsolationTest extends TestCase
{
    use RefreshDatabase;
    use RunsRequestsOnOneWorker;

    #[Test]
    public function it_draws_a_note_as_it_would_alone_after_the_note_of_another_account(): void
    {
        $michael = User::factory()->create();
        $toby = User::factory()->create();
        $screenplay = $this->noteOf($michael, "## Threat Level Midnight\n\n- [ ] Cast Goldenface\n- [x] Write the ending");
        $complaints = $this->noteOf($toby, "## Threat Level Midnight\n\n- [ ] File the complaint");
        $alone = KnowledgeMarkdown::toHtml($complaints->body);

        $this->onWorker($this->pageRequest($michael, route('knowledge.notes.show', [$screenplay->folder->vault, $screenplay])))
            ->assertOk()->assertSee('data-task="2"', escape: false);

        $this->onWorker($this->pageRequest($toby, route('knowledge.notes.show', [$complaints->folder->vault, $complaints])))
            ->assertOk()->assertSee(trim($alone), escape: false)->assertDontSee('Goldenface')->assertDontSee('data-task="2"', escape: false);
    }

    private function noteOf(User $user, string $body): KnowledgeNote
    {
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        return KnowledgeNote::factory()->create([
            'knowledge_folder_id' => KnowledgeFolder::factory()->create(['vault_id' => $vault->id])->id,
            'body' => $body,
        ]);
    }
}
