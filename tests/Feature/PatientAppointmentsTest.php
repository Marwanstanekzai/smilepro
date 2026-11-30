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

class PatientAppointmentsTest extends TestCase
{
    use RefreshDatabase;

    private User $patientUser;

    private Patient $patient;

    private Dentist $dentist;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);

        $patientRole = Role::query()->where('slug', Role::PATIENT)->firstOrFail();
        $dentistRole = Role::query()->where('slug', Role::DENTIST)->firstOrFail();

        $this->patientUser = User::factory()->create([
            'role_id' => $patientRole->id,
            'name' => 'Test Patiënt',
        ]);

        $this->patient = Patient::query()->create([
            'user_id' => $this->patientUser->id,
        ]);

        $dentistUser = User::factory()->create([
            'role_id' => $dentistRole->id,
            'name' => 'Dr. L. Bakker',
        ]);

        $this->dentist = Dentist::query()->create([
            'user_id' => $dentistUser->id,
            'specialization' => 'Algemene tandheelkunde',
        ]);
    }

    public function test_patient_can_view_available_appointments(): void
    {
        $futureDate = Carbon::tomorrow();

        Availability::query()->create([
            'dentist_id' => $this->dentist->id,
            'day_of_week' => $futureDate->dayOfWeekIso,
            'specific_date' => $futureDate->toDateString(),
            'start_time' => '09:00:00',
            'end_time' => '09:30:00',
            'is_available' => true,
        ]);

        Availability::query()->create([
            'dentist_id' => $this->dentist->id,
            'day_of_week' => $futureDate->dayOfWeekIso,
            'specific_date' => $futureDate->toDateString(),
            'start_time' => '10:00:00',
            'end_time' => '10:30:00',
            'is_available' => false,
        ]);

        $response = $this->actingAs($this->patientUser)
            ->get(route('patient.availabilities.index'));

        $response->assertStatus(200);
        $response->assertSee('Beschikbare afspraken bekijken');
        $response->assertSee('Dr. L. Bakker');
        $response->assertSee('09:00 – 09:30');
        $response->assertDontSee('10:00 – 10:30');
    }

    public function test_agenda_shows_available_slots_and_only_patients_own_appointments(): void
    {
        $slotDate = Carbon::tomorrow();

        Availability::query()->create([
            'dentist_id' => $this->dentist->id,
            'day_of_week' => $slotDate->dayOfWeekIso,
            'specific_date' => $slotDate->toDateString(),
            'start_time' => '11:00:00',
            'end_time' => '11:30:00',
            'is_available' => true,
        ]);

        Appointment::query()->create([
            'patient_id' => $this->patient->id,
            'dentist_id' => $this->dentist->id,
            'created_by_user_id' => $this->patientUser->id,
            'appointment_date' => $slotDate->toDateString(),
            'start_time' => '14:00:00',
            'end_time' => '14:30:00',
            'status' => Appointment::STATUS_CONFIRMED,
            'notes' => 'Eigen controle afspraak',
            'confirmed_at' => now(),
        ]);

        $otherPatientUser = User::factory()->create([
            'role_id' => $this->patientUser->role_id,
        ]);
        $otherPatient = Patient::query()->create(['user_id' => $otherPatientUser->id]);

        Appointment::query()->create([
            'patient_id' => $otherPatient->id,
            'dentist_id' => $this->dentist->id,
            'created_by_user_id' => $otherPatientUser->id,
            'appointment_date' => $slotDate->toDateString(),
            'start_time' => '15:00:00',
            'end_time' => '15:30:00',
            'status' => Appointment::STATUS_CONFIRMED,
            'notes' => 'Geheime opmerking andere patiënt',
            'confirmed_at' => now(),
        ]);

        $response = $this->actingAs($this->patientUser)
            ->get(route('patient.agenda.index', ['week' => $slotDate->toDateString()]));

        $response->assertStatus(200);
        $response->assertSee('Agenda bekijken');
        $response->assertSee('11:00 – 11:30');
        $response->assertSee('14:00 – 14:30');
        $response->assertSee('Eigen controle afspraak');
        $response->assertDontSee('Geheime opmerking andere patiënt');
    }

    public function test_patient_can_book_an_online_appointment_and_saves_to_database(): void
    {
        $futureDate = Carbon::tomorrow();

        $availability = Availability::query()->create([
            'dentist_id' => $this->dentist->id,
            'day_of_week' => $futureDate->dayOfWeekIso,
            'specific_date' => $futureDate->toDateString(),
            'start_time' => '09:00:00',
            'end_time' => '09:30:00',
            'is_available' => true,
        ]);

        $response = $this->actingAs($this->patientUser)
            ->post(route('patient.appointments.store'), [
                'availability_id' => $availability->id,
                'notes' => 'Halfjaarlijkse controle',
            ]);

        $response->assertRedirect(route('patient.agenda.index', ['week' => $futureDate->toDateString()]));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('appointments', [
            'patient_id' => $this->patient->id,
            'dentist_id' => $this->dentist->id,
            'availability_id' => $availability->id,
            'created_by_user_id' => $this->patientUser->id,
            'start_time' => '09:00:00',
            'end_time' => '09:30:00',
            'status' => Appointment::STATUS_CONFIRMED,
            'notes' => 'Halfjaarlijkse controle',
        ]);

        $this->assertFalse($availability->fresh()->is_available);
    }

    public function test_guest_cannot_view_or_create_online_appointment(): void
    {
        $this->get(route('patient.availabilities.index'))->assertRedirect(route('login'));
        $this->get(route('patient.agenda.index'))->assertRedirect(route('login'));
        $this->get(route('patient.appointments.create'))->assertRedirect(route('login'));
        $this->post(route('patient.appointments.store'), [
            'availability_id' => 1,
        ])->assertRedirect(route('login'));

        $this->assertDatabaseCount('appointments', 0);
    }

    public function test_non_patient_role_cannot_book_online_appointment(): void
    {
        $adminRole = Role::query()->where('slug', Role::ADMIN)->firstOrFail();
        $admin = User::factory()->create(['role_id' => $adminRole->id]);

        $this->actingAs($admin)->get(route('patient.availabilities.index'))->assertStatus(403);
        $this->actingAs($admin)->get(route('patient.agenda.index'))->assertStatus(403);
        $this->actingAs($admin)->post(route('patient.appointments.store'), [
            'availability_id' => 1,
        ])->assertStatus(403);
    }

    public function test_invalid_or_past_time_slot_is_rejected(): void
    {
        $pastDate = Carbon::yesterday();

        $pastSlot = Availability::query()->create([
            'dentist_id' => $this->dentist->id,
            'day_of_week' => $pastDate->dayOfWeekIso,
            'specific_date' => $pastDate->toDateString(),
            'start_time' => '09:00:00',
            'end_time' => '09:30:00',
            'is_available' => true,
        ]);

        $responsePast = $this->actingAs($this->patientUser)
            ->from(route('patient.appointments.create'))
            ->post(route('patient.appointments.store'), [
                'availability_id' => $pastSlot->id,
            ]);

        $responsePast->assertRedirect(route('patient.appointments.create'));
        $responsePast->assertSessionHasErrors('availability_id');

        $responseNonExisting = $this->actingAs($this->patientUser)
            ->from(route('patient.appointments.create'))
            ->post(route('patient.appointments.store'), [
                'availability_id' => 999999,
            ]);

        $responseNonExisting->assertRedirect(route('patient.appointments.create'));
        $responseNonExisting->assertSessionHasErrors('availability_id');

        $this->assertDatabaseCount('appointments', 0);
    }

    public function test_double_booking_same_time_slot_is_rejected(): void
    {
        $futureDate = Carbon::tomorrow();

        $availability = Availability::query()->create([
            'dentist_id' => $this->dentist->id,
            'day_of_week' => $futureDate->dayOfWeekIso,
            'specific_date' => $futureDate->toDateString(),
            'start_time' => '10:00:00',
            'end_time' => '10:30:00',
            'is_available' => true,
        ]);

        $this->actingAs($this->patientUser)
            ->post(route('patient.appointments.store'), [
                'availability_id' => $availability->id,
            ])
            ->assertRedirect();

        $secondPatientUser = User::factory()->create([
            'role_id' => $this->patientUser->role_id,
        ]);

        $secondResponse = $this->actingAs($secondPatientUser)
            ->from(route('patient.appointments.create'))
            ->post(route('patient.appointments.store'), [
                'availability_id' => $availability->id,
            ]);

        $secondResponse->assertRedirect(route('patient.appointments.create'));
        $secondResponse->assertSessionHasErrors('availability_id');
        $this->assertDatabaseCount('appointments', 1);
    }

    public function test_invalid_form_input_is_handled_gracefully(): void
    {
        $response = $this->actingAs($this->patientUser)
            ->from(route('patient.appointments.create'))
            ->post(route('patient.appointments.store'), [
                'availability_id' => '',
                'notes' => str_repeat('a', 550),
            ]);

        $response->assertRedirect(route('patient.appointments.create'));
        $response->assertSessionHasErrors(['availability_id', 'notes']);
        $this->assertDatabaseCount('appointments', 0);
    }
}
