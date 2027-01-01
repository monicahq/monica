<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels\Settings\Account\Logs;

use App\Models\EmailSent;
use App\Models\User;
use App\ViewModels\Settings\Account\Logs\EmailsSentViewModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class EmailsSentViewModelTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_gives_the_emails_sent_newest_first(): void
    {
        $user = User::factory()->create();
        EmailSent::factory()->create([
            'account_id' => $user->account_id,
            'user_id' => $user->id,
            'subject' => 'Confirm your email address',
            'sent_at' => now()->subDays(3),
        ]);
        EmailSent::factory()->create([
            'account_id' => $user->account_id,
            'user_id' => $user->id,
            'subject' => 'A sign-in from a new place',
            'sent_at' => now()->subDay(),
        ]);

        $viewModel = new EmailsSentViewModel(user: $user);

        $this->assertCount(2, $viewModel->emailsSent());
        $this->assertEquals('A sign-in from a new place', $viewModel->emailsSent()->first()->subject);
    }

    #[Test]
    public function it_leaves_out_no_email_sent_in_the_same_second(): void
    {
        $user = User::factory()->create();
        $emails = EmailSent::factory()->count(12)->create([
            'account_id' => $user->account_id,
            'user_id' => $user->id,
            'sent_at' => '2026-12-31 09:00:00',
        ]);

        $first = new EmailsSentViewModel(user: $user)->emailsSent();
        $this->app['request']->merge(['cursor' => $first->nextCursor()?->encode()]);
        $second = new EmailsSentViewModel(user: $user)->emailsSent();

        $this->assertSame(
            $emails->pluck('id')->reverse()->values()->all(),
            array_column([...$first->items(), ...$second->items()], 'id'),
        );
    }

    #[Test]
    public function it_hides_the_emails_sent_to_somebody_else(): void
    {
        $user = User::factory()->create();
        $stranger = User::factory()->create();
        EmailSent::factory()->create([
            'account_id' => $stranger->account_id,
            'user_id' => $stranger->id,
        ]);

        $viewModel = new EmailsSentViewModel(user: $user);

        $this->assertCount(0, $viewModel->emailsSent());
    }
}
