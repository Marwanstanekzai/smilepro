<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomePageTest extends TestCase
{
    public function test_smilepro_homepage_loads_successfully(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('SmilePro');
        $response->assertSee('Deskundige mondzorg voor een gezonde en stralende glimlach');
        $response->assertDontSee("Let's get started");
    }

    public function test_smilepro_homepage_displays_practice_sections_and_team_composition(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Tandartsen');
        $response->assertSee('Mondhygiënisten');
        $response->assertSee('Tandartsassistenten');
        $response->assertSee('Behandelingen');
        $response->assertSee('Patiëntportaal');
        $response->assertSee('Openingstijden');
    }

    public function test_smilepro_homepage_contains_responsive_mobile_navigation_controls(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('data-mobile-menu-toggle', false);
        $response->assertSee('id="mobile-navigation"', false);
    }
}
