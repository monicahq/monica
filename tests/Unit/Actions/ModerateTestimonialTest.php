<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\ApproveTestimonial;
use App\Actions\PublishTestimonial;
use App\Actions\RejectTestimonial;
use App\Actions\WithdrawTestimonial;
use App\Enums\AdministratorActionEnum;
use App\Enums\TestimonialEventKindEnum;
use App\Enums\TestimonialModerationStatusEnum;
use App\Enums\TestimonialPublicationStatusEnum;
use App\Exceptions\TestimonialIsRefused;
use App\Jobs\LogAdministratorAction;
use App\Models\Administrator;
use App\Models\Testimonial;
use App\Models\User;
use App\Notifications\TestimonialApproved;
use App\Notifications\TestimonialRejected;
use Carbon\CarbonImmutable;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ModerateTestimonialTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_approves_without_publishing_and_emails_the_author(): void
    {
        Queue::fake();
        Notification::fake();
        $pam = User::factory()->create();
        $testimonial = Testimonial::factory()->pending()->create(['user_id' => $pam->id]);

        new ApproveTestimonial(administrator: $this->administrator(), testimonial: $testimonial, version: 1)->execute();

        $testimonial->refresh();
        $this->assertSame(TestimonialModerationStatusEnum::Approved, $testimonial->moderation_status);
        $this->assertSame(TestimonialPublicationStatusEnum::Unpublished, $testimonial->publication_status);
        $this->assertInstanceOf(CarbonImmutable::class, $testimonial->approved_at);
        $this->assertSame('Jan Levinson', $testimonial->events()->first()->actor_name);
        Notification::assertSentTo($pam, TestimonialApproved::class);
        Queue::assertPushed(LogAdministratorAction::class, fn (LogAdministratorAction $job): bool => $job->action === AdministratorActionEnum::TestimonialApproved);
    }

    #[Test]
    public function it_refuses_a_decision_on_a_version_the_author_edited_since(): void
    {
        $testimonial = Testimonial::factory()->pending()->create(['version' => 2]);

        $this->expectException(TestimonialIsRefused::class);

        new ApproveTestimonial(administrator: $this->administrator(), testimonial: $testimonial, version: 1)->execute();
    }

    #[Test]
    public function it_refuses_to_approve_anything_but_a_pending_testimonial(): void
    {
        foreach ([Testimonial::factory()->approved(), Testimonial::factory()->rejected(), Testimonial::factory()->published(), Testimonial::factory()->removalRequested()] as $factory) {
            try {
                new ApproveTestimonial(administrator: $this->administrator(), testimonial: $factory->create(), version: 1)->execute();
                $this->fail('A testimonial that was not pending was approved.');
            } catch (TestimonialIsRefused) {
                $this->addToAssertionCount(1);
            }
        }
    }

    #[Test]
    public function it_does_not_exist_for_somebody_who_is_not_an_administrator(): void
    {
        $testimonial = Testimonial::factory()->pending()->create();
        $dwight = User::factory()->create();

        $this->expectException(ModelNotFoundException::class);

        new ApproveTestimonial(administrator: $dwight, testimonial: $testimonial, version: 1)->execute();
    }

    #[Test]
    public function it_rejects_with_a_reason_the_author_is_emailed(): void
    {
        Queue::fake();
        Notification::fake();
        $pam = User::factory()->create();
        $testimonial = Testimonial::factory()->pending()->create(['user_id' => $pam->id]);

        new RejectTestimonial(administrator: $this->administrator(), testimonial: $testimonial, version: 1, reason: '  Please say more.  ')->execute();

        $testimonial->refresh();
        $this->assertSame(TestimonialModerationStatusEnum::Rejected, $testimonial->moderation_status);
        $this->assertSame('Please say more.', $testimonial->rejection_reason);
        $this->assertSame(TestimonialEventKindEnum::Rejected, $testimonial->events()->first()->kind);
        Notification::assertSentTo($pam, TestimonialRejected::class, fn (TestimonialRejected $notification): bool => $notification->reason === 'Please say more.');
    }

    #[Test]
    public function it_refuses_a_rejection_without_a_reason(): void
    {
        $testimonial = Testimonial::factory()->pending()->create();

        try {
            new RejectTestimonial(administrator: $this->administrator(), testimonial: $testimonial, version: 1, reason: '   ')->execute();
            $this->fail('A rejection without a reason was accepted.');
        } catch (TestimonialIsRefused) {
            $this->assertSame(TestimonialModerationStatusEnum::Pending, $testimonial->fresh()->moderation_status);
        }
    }

    #[Test]
    public function it_publishes_an_approved_testimonial(): void
    {
        Queue::fake();
        $testimonial = Testimonial::factory()->approved()->create();

        new PublishTestimonial(administrator: $this->administrator(), testimonial: $testimonial, version: 1)->execute();

        $testimonial->refresh();
        $this->assertSame(TestimonialPublicationStatusEnum::Published, $testimonial->publication_status);
        $this->assertInstanceOf(CarbonImmutable::class, $testimonial->published_at);
        $this->assertSame(TestimonialEventKindEnum::Published, $testimonial->events()->first()->kind);
    }

    #[Test]
    public function it_refuses_to_publish_a_pending_testimonial_or_one_whose_earlier_version_is_still_online(): void
    {
        $pam = User::factory()->create();
        Testimonial::factory()->removalRequested()->create(['user_id' => $pam->id]);

        foreach ([Testimonial::factory()->pending()->create(), Testimonial::factory()->approved()->create(['user_id' => $pam->id])] as $testimonial) {
            try {
                new PublishTestimonial(administrator: $this->administrator(), testimonial: $testimonial, version: 1)->execute();
                $this->fail('A testimonial that could not be published was published.');
            } catch (AuthorizationException) {
                $this->assertNull($testimonial->fresh()->published_at);
            }
        }
    }

    #[Test]
    public function it_does_not_let_a_user_who_is_not_an_administrator_publish(): void
    {
        $this->expectException(ModelNotFoundException::class);

        new PublishTestimonial(administrator: User::factory()->create(), testimonial: Testimonial::factory()->approved()->create(), version: 1)->execute();
    }

    #[Test]
    public function it_refuses_decisions_when_the_version_changes_after_loading(): void
    {
        Queue::fake();
        Notification::fake();
        $administrator = $this->administrator();
        $pending = Testimonial::factory()->pending()->create();
        $approved = Testimonial::factory()->approved()->create();
        foreach ([$pending, $approved] as $record) {
            Testimonial::query()->whereKey($record->id)->update(['version' => 2, 'body' => 'Revised text']);
        }

        foreach ([
            new ApproveTestimonial($administrator, $pending, 1),
            new RejectTestimonial($administrator, $pending, 1, 'Too short.'),
            new PublishTestimonial($administrator, $approved, 1),
        ] as $decision) {
            try {
                $decision->execute();
                $this->fail('A decision on an outdated version succeeded.');
            } catch (TestimonialIsRefused) {
                $this->assertSame(TestimonialModerationStatusEnum::Pending, $pending->fresh()->moderation_status);
                $this->assertSame(TestimonialPublicationStatusEnum::Unpublished, $approved->fresh()->publication_status);
            }
        }
        Notification::assertNothingSent();
    }

    #[Test]
    public function it_queues_withdrawal_when_publication_finishes_after_loading(): void
    {
        Queue::fake();
        Notification::fake();
        $author = User::factory()->create();
        $testimonial = Testimonial::factory()->approved()->create(['user_id' => $author->id]);
        $withdrawal = new WithdrawTestimonial($author, $testimonial);

        new PublishTestimonial($this->administrator(), Testimonial::query()->findOrFail($testimonial->id), 1)->execute();
        $withdrawal->execute();

        $this->assertSame(TestimonialPublicationStatusEnum::RemovalRequested, $testimonial->refresh()->publication_status);
        $this->assertInstanceOf(CarbonImmutable::class, $testimonial->consent_revoked_at);
    }

    private function administrator(): User
    {
        $jan = User::factory()->create(['first_name' => 'Jan', 'last_name' => 'Levinson']);
        Administrator::factory()->create(['user_id' => $jan->id]);

        return $jan;
    }
}
