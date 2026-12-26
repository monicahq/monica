<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Mcp;

use App\Mcp\Servers\MonicaServer;
use App\Mcp\Tools\ApproveTestimonial;
use App\Mcp\Tools\ConfirmTestimonialRemoval;
use App\Mcp\Tools\GetTestimonial;
use App\Mcp\Tools\GetTestimonialForReview;
use App\Mcp\Tools\ListTestimonialQueue;
use App\Mcp\Tools\PublishTestimonial;
use App\Mcp\Tools\RejectTestimonial;
use App\Mcp\Tools\ReviseTestimonial;
use App\Mcp\Tools\SubmitTestimonial;
use App\Mcp\Tools\WithdrawTestimonial;
use App\Models\Administrator;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\PersonalAccessToken;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class McpTestimonialTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_lets_an_assistant_submit_read_and_withdraw_a_testimonial(): void
    {
        Queue::fake();
        Notification::fake();
        $this->userWithKey('Jan', true);
        $pam = $this->userWithKey('Pam', false);

        MonicaServer::actingAs($pam)->tool(SubmitTestimonial::class, ['display_name' => 'Pam B.', 'body' => 'I keep a note on everyone.', 'consent' => true])
            ->assertOk()
            ->assertSee('pending');
        MonicaServer::actingAs($pam)->tool(GetTestimonial::class)->assertOk()->assertSee('I keep a note on everyone.');
        MonicaServer::actingAs($pam)->tool(WithdrawTestimonial::class)->assertOk();

        $this->assertDatabaseCount('testimonials', 0);
    }

    #[Test]
    public function it_refuses_a_submission_without_the_agreement(): void
    {
        $this->userWithKey('Jan', true);
        $pam = $this->userWithKey('Pam', false);

        MonicaServer::actingAs($pam)->tool(SubmitTestimonial::class, ['display_name' => 'Pam B.', 'body' => 'Words', 'consent' => false])->assertHasErrors(['consent']);

        $this->assertDatabaseCount('testimonials', 0);
    }

    #[Test]
    public function it_lets_an_assistant_revise_a_rejected_testimonial(): void
    {
        Queue::fake();
        Notification::fake();
        $pam = $this->userWithKey('Pam', false);
        Testimonial::factory()->rejected()->create(['user_id' => $pam->id]);

        MonicaServer::actingAs($pam)->tool(ReviseTestimonial::class, ['display_name' => 'Pam B.', 'body' => 'More words.', 'consent' => true])
            ->assertOk()
            ->assertSee('More words.');
    }

    #[Test]
    public function it_lists_no_testimonial_tool_while_the_feature_is_off_and_nothing_was_written(): void
    {
        config(['monica.testimonials_enabled' => false]);
        $pam = $this->userWithKey('Pam', false);

        MonicaServer::actingAs($pam)->tools()->assertNotRegistered([SubmitTestimonial::class, GetTestimonial::class]);
    }

    #[Test]
    public function it_keeps_the_tools_of_an_author_who_already_wrote_one_while_the_feature_is_off(): void
    {
        config(['monica.testimonials_enabled' => false]);
        $pam = $this->userWithKey('Pam', false);
        Testimonial::factory()->pending()->create(['user_id' => $pam->id]);

        MonicaServer::actingAs($pam)->tools()->assertRegistered([GetTestimonial::class, WithdrawTestimonial::class]);
    }

    #[Test]
    public function it_gives_an_administrator_the_queue_and_the_decisions(): void
    {
        Queue::fake();
        Notification::fake();
        $jan = $this->userWithKey('Jan', true);
        $pending = Testimonial::factory()->pending()->create();

        MonicaServer::actingAs($jan)->tool(ListTestimonialQueue::class)->assertOk()->assertSee($pending->uuid);
        MonicaServer::actingAs($jan)->tool(GetTestimonialForReview::class, ['testimonial' => $pending->uuid])->assertOk()->assertSee('for_the_website');
        MonicaServer::actingAs($jan)->tool(ApproveTestimonial::class, ['testimonial' => $pending->uuid, 'version' => 1])->assertOk()->assertSee('approved');
        MonicaServer::actingAs($jan)->tool(PublishTestimonial::class, ['testimonial' => $pending->uuid, 'version' => 1])->assertOk()->assertSee('published');
    }

    #[Test]
    public function it_rejects_with_a_reason_and_confirms_a_removal(): void
    {
        Queue::fake();
        Notification::fake();
        $jan = $this->userWithKey('Jan', true);
        $pending = Testimonial::factory()->pending()->create();
        $queued = Testimonial::factory()->authorDeleted()->create();

        MonicaServer::actingAs($jan)->tool(RejectTestimonial::class, ['testimonial' => $pending->uuid, 'version' => 1, 'reason' => 'Too short.'])->assertOk()->assertSee('Too short.');
        MonicaServer::actingAs($jan)->tool(ConfirmTestimonialRemoval::class, ['testimonial' => $queued->uuid])->assertOk();

        $this->assertModelMissing($queued);
    }

    #[Test]
    public function it_offers_the_administration_tools_to_nobody_else(): void
    {
        $pam = $this->userWithKey('Pam', false);
        $testimonial = Testimonial::factory()->pending()->create();

        MonicaServer::actingAs($pam)->tools()->assertNotRegistered([ListTestimonialQueue::class, ApproveTestimonial::class, ConfirmTestimonialRemoval::class]);
        MonicaServer::actingAs($pam)->tool(ApproveTestimonial::class, ['testimonial' => $testimonial->uuid, 'version' => 1])->assertHasErrors();

        $this->assertSame('pending', $testimonial->fresh()->moderation_status->value);
    }

    #[Test]
    public function it_reports_a_testimonial_that_does_not_exist(): void
    {
        $jan = $this->userWithKey('Jan', true);

        MonicaServer::actingAs($jan)->tool(GetTestimonialForReview::class, ['testimonial' => 'not-an-id'])->assertHasErrors(['does not exist']);
    }

    private function userWithKey(string $name, bool $administrator): User
    {
        $user = User::factory()->create(['first_name' => $name]);

        if ($administrator) {
            Administrator::factory()->create(['user_id' => $user->id]);
        }

        $user->withAccessToken(PersonalAccessToken::findToken($user->createToken('Assistant', ['*', 'administration'])->plainTextToken));

        return $user;
    }
}
