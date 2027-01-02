<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\ConfirmTestimonialRemoval;
use App\Actions\WithdrawTestimonial;
use App\Enums\AdministratorActionEnum;
use App\Enums\TestimonialPublicationStatusEnum;
use App\Exceptions\TestimonialIsRefused;
use App\Jobs\LogAdministratorAction;
use App\Jobs\LogUserAction;
use App\Models\Administrator;
use App\Models\Testimonial;
use App\Models\TestimonialEvent;
use App\Models\User;
use App\Notifications\TestimonialRemovalRequested;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class WithdrawTestimonialTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_deletes_an_unpublished_testimonial_and_its_photo_at_once(): void
    {
        Queue::fake();
        Notification::fake();
        Storage::fake('local');
        $pam = User::factory()->create();

        foreach ([Testimonial::factory()->pending(), Testimonial::factory()->approved(), Testimonial::factory()->rejected()] as $factory) {
            $testimonial = $factory->create(['user_id' => $pam->id, 'photo_disk' => 'local', 'photo_path' => 'x']);
            $testimonial->update(['photo_path' => Testimonial::directoryFor($testimonial->uuid).'/p.webp']);
            Storage::disk('local')->put($testimonial->photo_path, 'webp');

            new WithdrawTestimonial(user: $pam, testimonial: $testimonial)->execute();

            $this->assertModelMissing($testimonial);
            Storage::disk('local')->assertMissing($testimonial->photo_path);
        }

        Notification::assertNothingSent();
        Queue::assertPushed(LogUserAction::class, 3);
    }

    #[Test]
    public function it_queues_a_published_testimonial_for_removal_and_tells_the_administrators(): void
    {
        Queue::fake();
        Notification::fake();
        $jan = User::factory()->create();
        Administrator::factory()->create(['user_id' => $jan->id]);
        $pam = User::factory()->create();
        $testimonial = Testimonial::factory()->published()->create(['user_id' => $pam->id]);

        new WithdrawTestimonial(user: $pam, testimonial: $testimonial)->execute();

        $testimonial->refresh();
        $this->assertSame(TestimonialPublicationStatusEnum::RemovalRequested, $testimonial->publication_status);
        $this->assertInstanceOf(CarbonImmutable::class, $testimonial->consent_revoked_at);
        $this->assertInstanceOf(CarbonImmutable::class, $testimonial->withdrawn_at);
        $this->assertCount(1, $testimonial->events);
        Notification::assertSentTo($jan, TestimonialRemovalRequested::class, fn (TestimonialRemovalRequested $n): bool => ! $n->accountDeleted);
    }

    #[Test]
    public function it_works_while_testimonials_are_switched_off(): void
    {
        Queue::fake();
        config(['monica.testimonials_enabled' => false]);
        $pam = User::factory()->create();
        $testimonial = Testimonial::factory()->pending()->create(['user_id' => $pam->id]);

        new WithdrawTestimonial(user: $pam, testimonial: $testimonial)->execute();

        $this->assertModelMissing($testimonial);
    }

    #[Test]
    public function it_does_not_exist_for_somebody_else(): void
    {
        $testimonial = Testimonial::factory()->pending()->create();

        $this->expectException(ModelNotFoundException::class);

        new WithdrawTestimonial(user: User::factory()->create(), testimonial: $testimonial)->execute();
    }

    #[Test]
    public function it_refuses_to_withdraw_one_that_already_waits_for_removal(): void
    {
        $pam = User::factory()->create();
        $testimonial = Testimonial::factory()->removalRequested()->create(['user_id' => $pam->id]);

        $this->expectException(TestimonialIsRefused::class);

        new WithdrawTestimonial(user: $pam, testimonial: $testimonial)->execute();
    }

    #[Test]
    public function it_deletes_the_text_the_history_and_the_photo_once_an_administrator_confirms(): void
    {
        Queue::fake();
        Storage::fake('local');
        $testimonial = Testimonial::factory()->authorDeleted()->create(['photo_disk' => 'local']);
        $testimonial->update(['photo_path' => Testimonial::directoryFor($testimonial->uuid).'/p.webp']);
        Storage::disk('local')->put($testimonial->photo_path, 'webp');
        TestimonialEvent::factory()->create(['testimonial_id' => $testimonial->id]);

        new ConfirmTestimonialRemoval(administrator: $this->administrator(), testimonial: $testimonial)->execute();

        $this->assertModelMissing($testimonial);
        $this->assertDatabaseCount('testimonial_events', 0);
        Storage::disk('local')->assertMissing($testimonial->photo_path);
        Queue::assertPushed(LogAdministratorAction::class, fn (LogAdministratorAction $job): bool => $job->action === AdministratorActionEnum::TestimonialRemovalConfirmed
            && ! str_contains(json_encode($job->parameters), '@'));
    }

    #[Test]
    public function it_refuses_to_confirm_the_removal_of_a_testimonial_nobody_withdrew(): void
    {
        $testimonial = Testimonial::factory()->published()->create();

        try {
            new ConfirmTestimonialRemoval(administrator: $this->administrator(), testimonial: $testimonial)->execute();
            $this->fail('A published testimonial was deleted.');
        } catch (TestimonialIsRefused) {
            $this->assertModelExists($testimonial);
        }
    }

    #[Test]
    public function it_does_not_let_a_user_who_is_not_an_administrator_confirm_a_removal(): void
    {
        $testimonial = Testimonial::factory()->removalRequested()->create();

        $this->expectException(ModelNotFoundException::class);

        new ConfirmTestimonialRemoval(administrator: User::factory()->create(), testimonial: $testimonial)->execute();
    }

    private function administrator(): User
    {
        $jan = User::factory()->create(['first_name' => 'Jan', 'last_name' => 'Levinson']);
        Administrator::factory()->create(['user_id' => $jan->id]);

        return $jan;
    }
}
