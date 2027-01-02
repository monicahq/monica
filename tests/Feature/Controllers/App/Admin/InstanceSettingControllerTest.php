<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Admin;

use App\Enums\InstanceSettingEnum;
use App\Helpers\InstanceSettings;
use App\Jobs\LogAdministratorAction;
use App\Models\Administrator;
use App\Models\InstanceSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class InstanceSettingControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_saves_a_change(): void
    {
        Queue::fake();

        $response = $this->actingAs($this->administrator())
            ->put('/admin/configuration/'.InstanceSettingEnum::FreeContactLimit->value, ['value' => '5']);

        $response->assertRedirect(route('admin.configuration.index'));
        $response->assertSessionHas('status');
        $this->assertDatabaseHas('instance_settings', ['name' => 'free_contact_limit']);
    }

    #[Test]
    public function it_refuses_a_value_the_setting_cannot_take_and_stores_nothing(): void
    {
        Queue::fake();

        $response = $this->actingAs($this->administrator())
            ->put('/admin/configuration/'.InstanceSettingEnum::FreeContactLimit->value, ['value' => 'nonsense']);

        $response->assertSessionHasErrors('value');
        $this->assertDatabaseMissing('instance_settings', ['name' => 'free_contact_limit']);
    }

    #[Test]
    public function it_does_not_know_a_setting_the_catalogue_does_not_carry(): void
    {
        $response = $this->actingAs($this->administrator())
            ->put('/admin/configuration/a-setting-that-does-not-exist', ['value' => '5']);

        $response->assertStatus(404);
    }

    #[Test]
    public function it_puts_a_setting_back_to_what_the_deployment_supplies(): void
    {
        Queue::fake();
        config()->set('monica.free_contact_limit', 30);
        InstanceSettings::stashDeploymentValues();
        InstanceSetting::factory()->create([
            'name' => InstanceSettingEnum::FreeContactLimit->value,
            'value' => '5',
        ]);

        $response = $this->actingAs($this->administrator())
            ->delete('/admin/configuration/'.InstanceSettingEnum::FreeContactLimit->value);

        $response->assertRedirect(route('admin.configuration.index'));
        $this->assertDatabaseMissing('instance_settings', ['name' => 'free_contact_limit']);

        InstanceSettings::apply();

        $this->assertSame(30, config('monica.free_contact_limit'));
    }

    #[Test]
    public function it_lets_an_administrator_switch_testimonials_off_and_journals_it(): void
    {
        Queue::fake();

        $response = $this->actingAs($this->administrator())
            ->put('/admin/configuration/'.InstanceSettingEnum::TestimonialsEnabled->value, ['value' => '0']);

        $response->assertRedirect(route('admin.configuration.index'));
        $this->assertDatabaseHas('instance_settings', ['name' => 'testimonials_enabled']);
        Queue::assertPushed(LogAdministratorAction::class);

        InstanceSettings::apply();

        $this->assertFalse(config('monica.testimonials_enabled'));
    }

    #[Test]
    public function it_names_the_environment_variable_testimonials_are_switched_with(): void
    {
        $this->actingAs($this->administrator())
            ->get(route('admin.configuration.index'))
            ->assertOk()
            ->assertSee('TESTIMONIALS_ENABLED');
    }

    #[Test]
    public function it_hands_testimonials_back_to_the_environment_variable_when_reverted(): void
    {
        Queue::fake();
        config()->set('monica.testimonials_enabled', false);
        InstanceSettings::stashDeploymentValues();
        InstanceSetting::factory()->create([
            'name' => InstanceSettingEnum::TestimonialsEnabled->value,
            'value' => '1',
        ]);

        $this->actingAs($this->administrator())
            ->delete('/admin/configuration/'.InstanceSettingEnum::TestimonialsEnabled->value)
            ->assertRedirect(route('admin.configuration.index'));

        InstanceSettings::apply();

        $this->assertFalse(config('monica.testimonials_enabled'));
    }

    #[Test]
    public function it_removes_a_value_the_product_no_longer_reads(): void
    {
        Queue::fake();
        InstanceSetting::factory()->create(['name' => 'a_setting_that_was_dropped']);

        $response = $this->actingAs($this->administrator())
            ->delete('/admin/configuration/orphans/a_setting_that_was_dropped');

        $response->assertRedirect(route('admin.configuration.index'));
        $this->assertDatabaseMissing('instance_settings', ['name' => 'a_setting_that_was_dropped']);
    }

    #[Test]
    public function it_asks_for_a_credential_before_a_change(): void
    {
        Queue::fake();
        $user = User::factory()->create();
        Administrator::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)
            ->put('/admin/configuration/'.InstanceSettingEnum::FreeContactLimit->value, ['value' => '5']);

        $response->assertRedirect(route('auth.confirmPassword.new'));
        $this->assertDatabaseMissing('instance_settings', ['name' => 'free_contact_limit']);
    }

    private function administrator(): User
    {
        $user = User::factory()->create();
        Administrator::factory()->create(['user_id' => $user->id]);
        $this->session(['auth.password_confirmed_at' => time()]);

        return $user;
    }
}
