<?php

namespace Tests\Feature\Concerns\IntegrationTest;

trait Test_team_table_shows_2fa_statusOperation
{
    public function test_team_table_shows_2fa_status(): void
    {
        $this->actingAsAdmin();
        $response = $this->get(route('settings.index'));
        $response->assertStatus(200);
        $response->assertSee('2FA');
    }
}
