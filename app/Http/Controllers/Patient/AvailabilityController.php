<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Availability;
use App\Models\Dentist;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AvailabilityController extends Controller
{
    /**
     * US01 – Beschikbare afspraken bekijken.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Appointment::class);

        $validated = $request->validate([
            'dentist_id' => ['nullable', 'integer', 'exists:dentists,id'],
            'date' => ['nullable', 'date'],
        ], [
            'dentist_id.exists' => 'De gekozen tandarts bestaat niet.',
            'date.date' => 'Vul een geldige datum in om te filteren.',
        ]);

        $selectedDentistId = $validated['dentist_id'] ?? null;
        $selectedDate = $validated['date'] ?? null;

        $patient = $request->user()->patient;

        $availabilitiesQuery = Availability::query()
            ->bookableForPatient($patient)
            ->with('dentist.user')
            ->orderBy('specific_date')
            ->orderBy('start_time');

        if ($selectedDentistId) {
            $availabilitiesQuery->where('dentist_id', $selectedDentistId);
        }

        if ($selectedDate) {
            $availabilitiesQuery->whereDate('specific_date', $selectedDate);
        }

        $availabilities = $availabilitiesQuery->get();

        $dentists = Dentist::query()
            ->with('user')
            ->orderBy('id')
            ->get();

        return view('patient.availabilities.index', [
            'availabilities' => $availabilities,
            'dentists' => $dentists,
            'selectedDentistId' => $selectedDentistId,
            'selectedDate' => $selectedDate,
        ]);
    }
}
