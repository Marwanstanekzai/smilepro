<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class RoleMiddlewareTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware(['web', 'role:admin'])->get('/_test/admin-only', function () {
            return response('Admin dashboard', 200);
        });

        Route::middleware(['web', 'role:patient,dentist'])->get('/_test/multi-role', function () {
            return response('Allowed area', 200);
        });
    }

    public function test_guest_cannot_access_role_protected_route(): void
    {
        $response = $this->get('/_test/admin-only');

        $response->assertStatus(403);
        $response->assertSee('Geen toegang');
        $response->assertDontSee('Admin dashboard');
    }

    public function test_guest_is_redirected_to_login_when_login_route_exists(): void
    {
        Route::get('/_test/login', fn () => 'Login')->name('login');
        app('router')->getRoutes()->refreshNameLookups();

        $response = $this->get('/_test/admin-only');

        $response->assertRedirect(route('login'));
    }

    public function test_patient_cannot_access_admin_route(): void
    {
        $patient = User::factory()->make();
        $patient->setAttribute('role', 'patient');

        $response = $this->actingAs($patient)->get('/_test/admin-only');

        $response->assertStatus(403);
        $response->assertSee('Je hebt geen toegang tot deze pagina.');
        $response->assertDontSee('Admin dashboard');
    }

    public function test_admin_can_access_admin_route(): void
    {
        $admin = User::factory()->make();
        $admin->setAttribute('role', 'admin');

        $response = $this->actingAs($admin)->get('/_test/admin-only');

        $response->assertStatus(200);
        $response->assertSee('Admin dashboard');
    }

    public function test_role_object_with_slug_is_supported(): void
    {
        $dentist = User::factory()->make();
        $dentist->setRelation('role', (object) ['slug' => 'dentist']);

        $response = $this->actingAs($dentist)->get('/_test/multi-role');

        $response->assertStatus(200);
        $response->assertSee('Allowed area');
    }

    public function test_user_without_role_is_blocked_with_403(): void
    {
        $userWithoutRole = User::factory()->make();

        $response = $this->actingAs($userWithoutRole)->get('/_test/admin-only');

        $response->assertStatus(403);
        $response->assertDontSee('Admin dashboard');
    }

    public function test_unknown_route_renders_dutch_404_page(): void
    {
        $response = $this->get('/deze-pagina-bestaat-niet-smilepro');

        $response->assertStatus(404);
        $response->assertSee('Pagina niet gevonden');
        $response->assertSee('SmilePro');
    }
}
