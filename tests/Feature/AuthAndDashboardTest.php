<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);
        $this->seed(AdminUserSeeder::class);
    }

    public function test_login_page_loads_successfully(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('Inloggen bij SmilePro');
        $response->assertSee('E-mailadres');
        $response->assertSee('Wachtwoord');
    }

    public function test_admin_seeder_hashes_password_and_is_idempotent(): void
    {
        $this->seed(AdminUserSeeder::class);

        $this->assertSame(1, User::query()->where('email', 'admin@smilepro.test')->count());

        $admin = User::query()->with('role')->where('email', 'admin@smilepro.test')->firstOrFail();

        $this->assertSame(Role::ADMIN, $admin->role?->slug);
        $this->assertNotSame('SmileProAdmin2026!', $admin->getRawOriginal('password'));
        $this->assertTrue(Hash::check('SmileProAdmin2026!', $admin->getRawOriginal('password')));
    }

    public function test_admin_can_login_and_is_redirected_to_admin_dashboard(): void
    {
        $response = $this->post('/login', [
            'email' => 'admin@smilepro.test',
            'password' => 'SmileProAdmin2026!',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();

        $dashboard = $this->get('/admin');
        $dashboard->assertStatus(200);
        $dashboard->assertSee('Admin-dashboard');
        $dashboard->assertSee('SmilePro Admin');
    }

    public function test_wrong_password_returns_error_message_and_denies_login(): void
    {
        $response = $this->from('/login')->post('/login', [
            'email' => 'admin@smilepro.test',
            'password' => 'VerkeerdWachtwoord123!',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_validation_rejects_empty_or_invalid_input(): void
    {
        $response = $this->from('/login')->post('/login', [
            'email' => 'geen-geldig-emailadres',
            'password' => '',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors(['email', 'password']);
        $this->assertGuest();
    }

    public function test_guest_cannot_access_admin_dashboard(): void
    {
        $response = $this->get('/admin');

        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_patient_cannot_access_admin_dashboard(): void
    {
        $patientRole = Role::query()->where('slug', Role::PATIENT)->firstOrFail();
        $patient = User::factory()->create([
            'role_id' => $patientRole->id,
            'password' => Hash::make('PatientPass2026!'),
        ]);

        $response = $this->actingAs($patient)->get('/admin');

        $response->assertStatus(403);
        $response->assertSee('Geen toegang');
        $response->assertDontSee('SmilePro Admin');
    }

    public function test_dentist_and_assistant_cannot_access_admin_dashboard(): void
    {
        $dentistRole = Role::query()->where('slug', Role::DENTIST)->firstOrFail();
        $assistantRole = Role::query()->where('slug', Role::ASSISTANT)->firstOrFail();

        $dentist = User::factory()->create(['role_id' => $dentistRole->id]);
        $assistant = User::factory()->create(['role_id' => $assistantRole->id]);

        $this->actingAs($dentist)->get('/admin')->assertStatus(403);
        $this->actingAs($assistant)->get('/admin')->assertStatus(403);
    }

    public function test_roles_are_redirected_to_their_own_dashboards(): void
    {
        $patientRole = Role::query()->where('slug', Role::PATIENT)->firstOrFail();
        $patient = User::factory()->create([
            'role_id' => $patientRole->id,
            'email' => 'patient@smilepro.test',
            'password' => Hash::make('PatientPass2026!'),
        ]);

        $response = $this->post('/login', [
            'email' => 'patient@smilepro.test',
            'password' => 'PatientPass2026!',
        ]);

        $response->assertRedirect(route('patient.dashboard'));
        $this->get('/patient')->assertStatus(200)->assertSee('Patiëntportaal');
    }

    public function test_logout_logs_user_out_and_blocks_admin_access(): void
    {
        $admin = User::query()->where('email', 'admin@smilepro.test')->firstOrFail();

        $this->actingAs($admin);
        $this->assertAuthenticated();

        $response = $this->post('/logout');

        $response->assertRedirect('/login');
        $this->assertGuest();

        $this->get('/admin')->assertRedirect('/login');
    }
}
