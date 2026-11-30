<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PatientManagementTest extends TestCase
{
    use RefreshDatabase;

    private Role $adminRole;

    private Role $patientRole;

    private Role $dentistRole;

    private Role $assistantRole;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);

        $this->adminRole = Role::query()->where('slug', Role::ADMIN)->firstOrFail();
        $this->patientRole = Role::query()->where('slug', Role::PATIENT)->firstOrFail();
        $this->dentistRole = Role::query()->where('slug', Role::DENTIST)->firstOrFail();
        $this->assistantRole = Role::query()->where('slug', Role::ASSISTANT)->firstOrFail();
    }

    public function test_patient_registration_page_loads(): void
    {
        $response = $this->get(route('register'));

        $response->assertStatus(200);
        $response->assertSee('Patiëntaccount aanmaken');
        $response->assertSee('Volledige naam');
        $response->assertSee('E-mailadres');
    }

    public function test_valid_patient_registration_creates_hashed_account_patient_profile_and_can_login(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Fatima El Amrani',
            'email' => 'fatima@smilepro.test',
            'password' => 'VeiligWachtwoord2026!',
            'password_confirmation' => 'VeiligWachtwoord2026!',
            'date_of_birth' => '1998-03-15',
            'address' => 'Vredenburg 40',
            'postal_code' => '3511 BD',
            'city' => 'Utrecht',
            'insurance_number' => 'NL-ZORG-9988',
            'emergency_contact' => 'Karim 06-12345678',
            'role' => Role::ADMIN,
            'role_id' => $this->adminRole->id,
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('status');

        $user = User::query()->with(['role', 'patient'])->where('email', 'fatima@smilepro.test')->firstOrFail();

        $this->assertSame(Role::PATIENT, $user->role?->slug);
        $this->assertNotSame('VeiligWachtwoord2026!', $user->getRawOriginal('password'));
        $this->assertTrue(Hash::check('VeiligWachtwoord2026!', $user->getRawOriginal('password')));
        $this->assertNotNull($user->patient);
        $this->assertSame('Utrecht', $user->patient->city);
        $this->assertSame('NL-ZORG-9988', $user->patient->insurance_number);

        $loginResponse = $this->post(route('login.store'), [
            'email' => 'fatima@smilepro.test',
            'password' => 'VeiligWachtwoord2026!',
        ]);

        $loginResponse->assertRedirect(route('patient.dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->get('/admin')->assertStatus(403);
    }

    public function test_registration_rejects_invalid_email_and_short_password(): void
    {
        $response = $this->from(route('register'))->post(route('register.store'), [
            'name' => '',
            'email' => 'geen-emailadres',
            'password' => 'kort',
            'password_confirmation' => 'anders',
        ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors(['name', 'email', 'password']);
        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('patients', 0);
    }

    public function test_registration_rejects_duplicate_email(): void
    {
        User::factory()->create([
            'role_id' => $this->patientRole->id,
            'email' => 'bestaand@smilepro.test',
        ]);

        $response = $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Dubbele Gebruiker',
            'email' => 'bestaand@smilepro.test',
            'password' => 'VeiligWachtwoord2026!',
            'password_confirmation' => 'VeiligWachtwoord2026!',
        ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors('email');
        $this->assertSame(1, User::query()->where('email', 'bestaand@smilepro.test')->count());
    }

    public function test_patient_can_update_own_profile_data(): void
    {
        $patientUser = User::factory()->create([
            'role_id' => $this->patientRole->id,
            'name' => 'Oude Naam',
            'email' => 'oud@smilepro.test',
        ]);

        $patient = Patient::query()->create([
            'user_id' => $patientUser->id,
            'city' => 'Amersfoort',
        ]);

        $this->actingAs($patientUser)
            ->get(route('patient.profile.edit'))
            ->assertStatus(200)
            ->assertSee('Mijn gegevens wijzigen');

        $response = $this->actingAs($patientUser)
            ->put(route('patient.profile.update'), [
                'name' => 'Nieuwe Naam',
                'email' => 'nieuw@smilepro.test',
                'date_of_birth' => '1995-07-20',
                'address' => 'Oudegracht 100',
                'postal_code' => '3511 AW',
                'city' => 'Utrecht',
                'insurance_number' => 'POLIS-12345',
                'emergency_contact' => 'Partner 06-87654321',
            ]);

        $response->assertRedirect(route('patient.profile.edit'));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('users', [
            'id' => $patientUser->id,
            'name' => 'Nieuwe Naam',
            'email' => 'nieuw@smilepro.test',
        ]);

        $this->assertDatabaseHas('patients', [
            'id' => $patient->id,
            'address' => 'Oudegracht 100',
            'city' => 'Utrecht',
            'insurance_number' => 'POLIS-12345',
        ]);
    }

    public function test_patient_cannot_update_another_patients_data(): void
    {
        $patientAUser = User::factory()->create([
            'role_id' => $this->patientRole->id,
            'name' => 'Patiënt A',
            'email' => 'a@smilepro.test',
        ]);
        Patient::query()->create(['user_id' => $patientAUser->id, 'city' => 'Utrecht']);

        $patientBUser = User::factory()->create([
            'role_id' => $this->patientRole->id,
            'name' => 'Patiënt B',
            'email' => 'b@smilepro.test',
        ]);
        $patientB = Patient::query()->create(['user_id' => $patientBUser->id, 'city' => 'Rotterdam']);

        // Poging 1: direct via admin-beheerroute voor patiënt B wordt geblokkeerd met 403
        $this->actingAs($patientAUser)
            ->put(route('admin.patients.update', $patientB), [
                'name' => 'Gehackt',
                'email' => 'b@smilepro.test',
                'is_active' => true,
            ])
            ->assertStatus(403);

        // Poging 2: meegestuurd patient_id / user_id op eigen profielroute wijzigt patiënt B niet
        $this->actingAs($patientAUser)
            ->put(route('patient.profile.update'), [
                'patient_id' => $patientB->id,
                'user_id' => $patientBUser->id,
                'name' => 'Patiënt A Aangepast',
                'email' => 'a@smilepro.test',
                'city' => 'Haarlem',
            ])
            ->assertRedirect(route('patient.profile.edit'));

        $this->assertDatabaseHas('users', [
            'id' => $patientBUser->id,
            'name' => 'Patiënt B',
        ]);

        $this->assertDatabaseHas('patients', [
            'id' => $patientB->id,
            'city' => 'Rotterdam',
        ]);
    }

    public function test_patient_profile_update_rejects_invalid_and_duplicate_email(): void
    {
        $otherUser = User::factory()->create([
            'role_id' => $this->patientRole->id,
            'email' => 'bezet@smilepro.test',
        ]);

        $patientUser = User::factory()->create([
            'role_id' => $this->patientRole->id,
            'email' => 'eigen@smilepro.test',
        ]);
        Patient::query()->create(['user_id' => $patientUser->id]);

        $response = $this->actingAs($patientUser)
            ->from(route('patient.profile.edit'))
            ->put(route('patient.profile.update'), [
                'name' => '',
                'email' => $otherUser->email,
                'date_of_birth' => now()->addYear()->toDateString(),
            ]);

        $response->assertRedirect(route('patient.profile.edit'));
        $response->assertSessionHasErrors(['name', 'email', 'date_of_birth']);
    }

    public function test_admin_can_view_search_paginate_and_manage_patients(): void
    {
        $admin = User::factory()->create(['role_id' => $this->adminRole->id]);

        $targetUser = User::factory()->create([
            'role_id' => $this->patientRole->id,
            'name' => 'Yasmin Bakker',
            'email' => 'yasmin@smilepro.test',
            'is_active' => true,
        ]);
        $targetPatient = Patient::query()->create([
            'user_id' => $targetUser->id,
            'city' => 'Utrecht',
            'insurance_number' => 'INS-777',
        ]);

        $otherUser = User::factory()->create([
            'role_id' => $this->patientRole->id,
            'name' => 'Pieter Visser',
            'email' => 'pieter@smilepro.test',
            'is_active' => false,
        ]);
        Patient::query()->create([
            'user_id' => $otherUser->id,
            'city' => 'Groningen',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.patients.index', ['search' => 'Yasmin']))
            ->assertStatus(200)
            ->assertSee('Yasmin Bakker')
            ->assertDontSee('Pieter Visser');

        $this->actingAs($admin)
            ->get(route('admin.patients.index', ['status' => 'inactive']))
            ->assertStatus(200)
            ->assertSee('Pieter Visser')
            ->assertDontSee('Yasmin Bakker');

        $this->actingAs($admin)
            ->get(route('admin.patients.show', $targetPatient))
            ->assertStatus(200)
            ->assertSee('Yasmin Bakker')
            ->assertSee('INS-777');

        $this->actingAs($admin)
            ->get(route('admin.patients.edit', $targetPatient))
            ->assertStatus(200)
            ->assertSee('Patiëntgegevens bewerken');

        $updateResponse = $this->actingAs($admin)
            ->put(route('admin.patients.update', $targetPatient), [
                'name' => 'Yasmin Bakker-De Jong',
                'email' => 'yasmin@smilepro.test',
                'is_active' => '0',
                'address' => 'Maliebaan 5',
                'postal_code' => '3581 CA',
                'city' => 'Utrecht',
                'insurance_number' => 'INS-888',
            ]);

        $updateResponse->assertRedirect(route('admin.patients.show', $targetPatient));
        $updateResponse->assertSessionHas('status');

        $this->assertDatabaseHas('users', [
            'id' => $targetUser->id,
            'name' => 'Yasmin Bakker-De Jong',
            'is_active' => false,
        ]);

        $this->assertDatabaseHas('patients', [
            'id' => $targetPatient->id,
            'address' => 'Maliebaan 5',
            'insurance_number' => 'INS-888',
        ]);
    }

    public function test_unauthorized_roles_and_guests_cannot_access_protected_patient_management_routes(): void
    {
        $patientUser = User::factory()->create(['role_id' => $this->patientRole->id]);
        $patient = Patient::query()->create(['user_id' => $patientUser->id]);

        $dentist = User::factory()->create(['role_id' => $this->dentistRole->id]);
        $assistant = User::factory()->create(['role_id' => $this->assistantRole->id]);

        // Gasten worden doorgestuurd naar /login
        $this->get(route('patient.profile.edit'))->assertRedirect(route('login'));
        $this->put(route('patient.profile.update'), [])->assertRedirect(route('login'));
        $this->get(route('admin.patients.index'))->assertRedirect(route('login'));
        $this->get(route('admin.patients.show', $patient))->assertRedirect(route('login'));
        $this->get(route('admin.patients.edit', $patient))->assertRedirect(route('login'));

        // Patiënt, tandarts en assistent krijgen 403 op admin-patiëntenbeheer
        foreach ([$patientUser, $dentist, $assistant] as $unauthorizedUser) {
            $this->actingAs($unauthorizedUser)->get(route('admin.patients.index'))->assertStatus(403);
            $this->actingAs($unauthorizedUser)->get(route('admin.patients.show', $patient))->assertStatus(403);
            $this->actingAs($unauthorizedUser)->get(route('admin.patients.edit', $patient))->assertStatus(403);
        }
    }
}
