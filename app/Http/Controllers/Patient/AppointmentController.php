<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Http\Requests\Patient\StoreAppointmentRequest;
use App\Models\Appointment;
use App\Models\Availability;
use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    /**
     * US03 – Formulier tonen om een online afspraak te maken.
     */
    public function create(Request $request): View
    {
        $this->authorize('create', Appointment::class);

        $patient = $request->user()->patient;

        $availabilities = Availability::query()
            ->bookableForPatient($patient)
            ->with('dentist.user')
            ->orderBy('specific_date')
            ->orderBy('start_time')
            ->get();

        $selectedAvailabilityId = $request->integer('availability_id') ?: null;

        return view('patient.appointments.create', [
            'availabilities' => $availabilities,
            'selectedAvailabilityId' => $selectedAvailabilityId,
        ]);
    }

    /**
     * US03 – Online afspraak veilig valideren en opslaan in een database-transactie.
     */
    public function store(StoreAppointmentRequest $request): RedirectResponse
    {
        $this->authorize('create', Appointment::class);

        $validated = $request->validated();
        $user = $request->user();

        $appointment = DB::transaction(function () use ($validated, $user): Appointment {
            $availability = Availability::query()
                ->whereKey($validated['availability_id'])
                ->lockForUpdate()
                ->first();

            if (! $availability || $availability->isInPast()) {
                throw ValidationException::withMessages([
                    'availability_id' => 'Dit tijdslot is niet meer beschikbaar. Kies een ander moment.',
                ]);
            }

            $patient = Patient::query()
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->first();

            if (! $patient) {
                $patient = Patient::query()->create([
                    'user_id' => $user->id,
                ]);
            }

            $patientHasOverlappingAppointment = Appointment::query()
                ->where('patient_id', $patient->id)
                ->whereDate('appointment_date', $availability->specific_date->toDateString())
                ->where('status', '!=', Appointment::STATUS_CANCELLED)
                ->where(function ($query) use ($availability): void {
                    $query
                        ->where('start_time', '<', $availability->end_time)
                        ->where('end_time', '>', $availability->start_time);
                })
                ->lockForUpdate()
                ->exists();

            if ($patientHasOverlappingAppointment) {
                throw ValidationException::withMessages([
                    'availability_id' => 'U heeft op dit tijdstip al een afspraak. Kies een ander moment.',
                ]);
            }

            if (! $availability->is_available) {
                throw ValidationException::withMessages([
                    'availability_id' => 'Dit tijdslot is niet meer beschikbaar. Kies een ander moment.',
                ]);
            }

            $dentistHasOverlappingAppointment = Appointment::query()
                ->where('dentist_id', $availability->dentist_id)
                ->whereDate('appointment_date', $availability->specific_date->toDateString())
                ->where('status', '!=', Appointment::STATUS_CANCELLED)
                ->where(function ($query) use ($availability): void {
                    $query
                        ->where('start_time', '<', $availability->end_time)
                        ->where('end_time', '>', $availability->start_time);
                })
                ->lockForUpdate()
                ->exists();

            if ($dentistHasOverlappingAppointment) {
                throw ValidationException::withMessages([
                    'availability_id' => 'Dit tijdslot is zojuist door iemand anders geboekt. Kies een ander beschikbaar moment.',
                ]);
            }

            $createdAppointment = Appointment::query()->create([
                'patient_id' => $patient->id,
                'dentist_id' => $availability->dentist_id,
                'availability_id' => $availability->id,
                'created_by_user_id' => $user->id,
                'appointment_date' => $availability->specific_date->toDateString(),
                'start_time' => $availability->start_time,
                'end_time' => $availability->end_time,
                'status' => Appointment::STATUS_CONFIRMED,
                'notes' => $validated['notes'] ?? null,
                'confirmed_at' => now(),
            ]);

            $availability->update([
                'is_available' => false,
            ]);

            return $createdAppointment;
        });

        return redirect()
            ->route('patient.agenda.index', ['week' => $appointment->appointment_date->toDateString()])
            ->with('status', 'Uw afspraak op '.$appointment->appointment_date->format('d-m-Y').' om '.substr($appointment->start_time, 0, 5).' is succesvol ingepland.');
    }
}
