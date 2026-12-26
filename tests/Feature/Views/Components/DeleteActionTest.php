<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Views\Components;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class DeleteActionTest extends TestCase
{
    private const string CALL = '<x-delete-action title="Delete the list?" confirm="Delete the list" action="/lists/1" label="Delete"><p>Every value goes with it.</p></x-delete-action>';

    #[Test]
    public function it_always_warns_that_the_action_is_final(): void
    {
        $this->blade(self::CALL)
            ->assertSee('Every value goes with it.', escape: false);
    }

    #[Test]
    public function it_asks_before_it_destroys(): void
    {
        $this->blade(self::CALL)
            ->assertSee('role="dialog"', escape: false)
            ->assertSee('aria-modal="true"', escape: false)
            ->assertSee('action="/lists/1"', escape: false);
    }

    #[Test]
    public function the_trigger_opens_the_card_rather_than_submitting_anything(): void
    {
        $this->blade(self::CALL)
            ->assertSee('type="button"', escape: false)
            ->assertSee('open = true', escape: false);
    }

    #[Test]
    public function it_hands_its_form_to_the_credential_card_when_asked_to(): void
    {
        $rendered = $this->blade(
            '<x-delete-action title="Fire Ryan?" confirm="Fire him" label="Fire Ryan" action="/admin/configuration/1" confirms-password><p>Dunder Mifflin loses its temp.</p></x-delete-action>',
        );

        $rendered->assertSee("\$dispatch('confirm-password', { form: \$el.form })", escape: false);
    }
}
