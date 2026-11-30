<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Availability;
use App\Models\Dentist;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class AgendaController extends Controller
{
    /**
     * US02 – Agenda bekijken (weekoverzicht van beschikbare tijdsloten en eigen afspraken).
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Appointment::class);

        $validated = $request->validate([
            'week' => ['nullable', 'date'],
            'dentist_id' => ['nullable', 'integer', 'exists:dentists,id'],
        ], [
            'week.date' => 'De opgegeven weekdatum is ongeldig.',
            'dentist_id.exists' => 'De gekozen tandarts bestaat niet.',
        ]);

        $selectedDentistId = $validated['dentist_id'] ?? null;
        $referenceDate = isset($validated['week'])
            ? Carbon::parse($validated['week'])
            : Carbon::today();

        $weekStart = $referenceDate->copy()->startOfWeek(Carbon::MONDAY);
        $weekEnd = $weekStart->copy()->addDays(6);

        $patient = $request->user()->patient;

        $availabilitiesQuery = Availability::query()
            ->bookableForPatient($patient)
            ->with('dentist.user')
            ->whereBetween('specific_date', [$weekStart->toDateString(), $weekEnd->toDateString()])
            ->orderBy('specific_date')
            ->orderBy('start_time');

        if ($selectedDentistId) {
            $availabilitiesQuery->where('dentist_id', $selectedDentistId);
        }

        $availabilitiesByDate = $availabilitiesQuery
            ->get()
            ->groupBy(fn (Availability $slot) => $slot->specific_date->toDateString());

        $myAppointmentsByDate = $patient
            ? Appointment::query()
                ->with('dentist.user')
                ->where('patient_id', $patient->id)
                ->where('status', '!=', Appointment::STATUS_CANCELLED)
                ->whereBetween('appointment_date', [$weekStart->toDateString(), $weekEnd->toDateString()])
                ->when($selectedDentistId, fn ($query) => $query->where('dentist_id', $selectedDentistId))
                ->orderBy('appointment_date')
                ->orderBy('start_time')
                ->get()
                ->groupBy(fn (Appointment $appointment) => $appointment->appointment_date->toDateString())
            : collect();

        $days = collect();
        for ($i = 0; $i < 7; $i++) {
            $dayDate = $weekStart->copy()->addDays($i);
            $dateKey = $dayDate->toDateString();

            $days->push([
                'date' => $dayDate,
                'date_key' => $dateKey,
                'availabilities' => $availabilitiesByDate->get($dateKey, collect()),
                'appointments' => $myAppointmentsByDate->get($dateKey, collect()),
            ]);
        }

        $dentists = Dentist::query()
            ->with('user')
            ->orderBy('id')
            ->get();

        return view('patient.agenda.index', [
            'days' => $days,
            'weekStart' => $weekStart,
            'weekEnd' => $weekEnd,
            'previousWeek' => $weekStart->copy()->subWeek()->toDateString(),
            'nextWeek' => $weekStart->copy()->addWeek()->toDateString(),
            'dentists' => $dentists,
            'selectedDentistId' => $selectedDentistId,
        ]);
    }
}
