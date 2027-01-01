<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Policies;

use App\Models\Contact;
use App\Models\Entity;
use App\Models\StructureVersion;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class TemplatePolicyTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_allows_deleting_a_template_nothing_renders_while_another_contact_template_remains(): void
    {
        $user = User::factory()->create();
        Template::factory()->published()->create(['account_id' => $user->account_id]);
        $template = Template::factory()->published()->create(['account_id' => $user->account_id]);

        $this->assertTrue(Gate::forUser($user)->allows('delete', $template));
    }

    #[Test]
    public function it_refuses_deleting_a_template_records_still_render_with(): void
    {
        $user = User::factory()->create();
        Template::factory()->published()->create(['account_id' => $user->account_id]);
        $template = Template::factory()->create(['account_id' => $user->account_id]);
        StructureVersion::factory()->published()->used(9)->create(['structure_id' => $template->structure->id]);

        $response = Gate::forUser($user)->inspect('delete', $template);

        $this->assertSame('The template still renders records and stays.', $response->message());
    }

    #[Test]
    public function it_refuses_deleting_a_template_a_contact_in_the_trash_would_come_back_to(): void
    {
        $user = User::factory()->create();
        Template::factory()->published()->create(['account_id' => $user->account_id]);
        $template = Template::factory()->published()->create(['account_id' => $user->account_id]);
        Contact::factory()->create(['account_id' => $user->account_id, 'structure_version_id' => $template->versions()->sole()->id])->delete();

        $response = Gate::forUser($user)->inspect('delete', $template);

        $this->assertSame('The template still renders records and stays.', $response->message());
    }

    #[Test]
    public function it_refuses_deleting_a_template_an_animal_in_the_trash_would_come_back_to(): void
    {
        $user = User::factory()->create();
        $template = Template::factory()->forEntity()->published()->create(['account_id' => $user->account_id]);
        Entity::factory()->create(['account_id' => $user->account_id, 'structure_version_id' => $template->versions()->sole()->id])->delete();

        $response = Gate::forUser($user)->inspect('delete', $template);

        $this->assertSame('The template still renders records and stays.', $response->message());
    }

    #[Test]
    public function it_allows_deleting_a_template_only_a_deleted_vault_used(): void
    {
        $user = User::factory()->create();
        Template::factory()->published()->create(['account_id' => $user->account_id]);
        $template = Template::factory()->published()->create(['account_id' => $user->account_id]);
        Contact::factory()->create([
            'account_id' => $user->account_id,
            'structure_version_id' => $template->versions()->sole()->id,
            'deleted_with_vault' => true,
        ])->delete();

        $this->assertTrue(Gate::forUser($user)->allows('delete', $template));
    }

    #[Test]
    public function it_refuses_deleting_the_last_template_for_contacts(): void
    {
        $user = User::factory()->create();
        Template::factory()->create(['account_id' => $user->account_id]);
        $template = Template::factory()->published()->create(['account_id' => $user->account_id]);

        $response = Gate::forUser($user)->inspect('delete', $template);

        $this->assertSame('This is the last template for contacts, and a new vault needs one, so it stays.', $response->message());
    }

    #[Test]
    public function it_allows_deleting_the_last_template_for_an_animal(): void
    {
        $user = User::factory()->create();
        Template::factory()->published()->create(['account_id' => $user->account_id]);
        $template = Template::factory()->forEntity()->published()->create(['account_id' => $user->account_id]);

        $this->assertTrue(Gate::forUser($user)->allows('delete', $template));
    }

    #[Test]
    public function it_refuses_when_nobody_is_signed_in(): void
    {
        $user = User::factory()->create();
        Template::factory()->published()->create(['account_id' => $user->account_id]);
        $template = Template::factory()->published()->create(['account_id' => $user->account_id]);

        $this->assertFalse(Gate::forUser(null)->allows('delete', $template));
    }
}
