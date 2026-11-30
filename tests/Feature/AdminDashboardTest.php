<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Availability;
use App\Models\Dentist;
use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);

        $adminRole = Role::query()->where('slug', Role::ADMIN)->firstOrFail();

        $this->admin = User::factory()->create([
            'role_id' => $adminRole->id,
            'name' => 'SmilePro Praktijkmanager',
            'is_active' => true,
        ]);
    }

    public function test_admin_dashboard_displays_real_database_statistics_and_role_counts(): void
    {
        $dentistRole = Role::query()->where('slug', Role::DENTIST)->firstOrFail();
        $assistantRole = Role::query()->where('slug', Role::ASSISTANT)->firstOrFail();
        $patientRole = Role::query()->where('slug', Role::PATIENT)->firstOrFail();

        $dentistUser = User::factory()->create(['role_id' => $dentistRole->id, 'is_active' => true]);
        $dentist = Dentist::query()->create(['user_id' => $dentistUser->id]);

        User::factory()->count(2)->create(['role_id' => $assistantRole->id, 'is_active' => true]);

        $patientUser1 = User::factory()->create(['role_id' => $patientRole->id, 'is_active' => true]);
        $patientUser2 = User::factory()->create(['role_id' => $patientRole->id, 'is_active' => false]);
        $patient = Patient::query()->create(['user_id' => $patientUser1->id]);

        $tomorrow = Carbon::tomorrow();

        Availability::query()->create([
            'dentist_id' => $dentist->id,
            'day_of_week' => $tomorrow->dayOfWeekIso,
            'specific_date' => $tomorrow->toDateString(),
            'start_time' => '09:00:00',
            'end_time' => '09:30:00',
            'is_available' => true,
        ]);

        Availability::query()->create([
            'dentist_id' => $dentist->id,
            'day_of_week' => $tomorrow->dayOfWeekIso,
            'specific_date' => $tomorrow->toDateString(),
            'start_time' => '10:00:00',
            'end_time' => '10:30:00',
            'is_available' => false,
        ]);

        Appointment::query()->create([
            'patient_id' => $patient->id,
            'dentist_id' => $dentist->id,
            'created_by_user_id' => $patientUser1->id,
            'appointment_date' => $tomorrow->toDateString(),
            'start_time' => '10:00:00',
            'end_time' => '10:30:00',
            'status' => Appointment::STATUS_CONFIRMED,
            'confirmed_at' => now(),
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.dashboard');
        $response->assertViewHas('totalUsers', 6);
        $response->assertViewHas('activeUsers', 5);
        $response->assertViewHas('totalAppointments', 1);
        $response->assertViewHas('confirmedAppointments', 1);
        $response->assertViewHas('bookableSlotsCount', 1);

        $roles = $response->viewData('roles')->keyBy('slug');
        $this->assertSame(1, $roles[Role::ADMIN]->users_count);
        $this->assertSame(1, $roles[Role::DENTIST]->users_count);
        $this->assertSame(2, $roles[Role::ASSISTANT]->users_count);
        $this->assertSame(2, $roles[Role::PATIENT]->users_count);

        $response->assertSee('SmilePro Admin');
        $response->assertSee('Waarvan 5 actief');
        $response->assertSee('Totaal 1 in database');
    }

    public function test_only_admin_can_access_admin_dashboard(): void
    {
        $this->get('/admin')->assertRedirect('/login');

        foreach ([Role::PATIENT, Role::DENTIST, Role::ASSISTANT] as $slug) {
            $role = Role::query()->where('slug', $slug)->firstOrFail();
            $user = User::factory()->create(['role_id' => $role->id]);

            $this->actingAs($user)
                ->get('/admin')
                ->assertStatus(403)
                ->assertDontSee('SmilePro Admin');
        }

        $this->actingAs($this->admin)
            ->get('/admin')
            ->assertStatus(200)
            ->assertSee('Admin-dashboard');
    }

    public function test_admin_dashboard_contains_responsive_sidebar_toggle_and_logout_form(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('data-admin-sidebar-toggle', false);
        $response->assertSee('data-admin-sidebar', false);
        $response->assertSee('action="'.route('logout').'"', false);
        $response->assertSee('Uitloggen');
    }
}
