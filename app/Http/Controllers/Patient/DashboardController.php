<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Availability;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Toon het aparte patiëntdashboard met eigen afspraken en snelle navigatie.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $patient = $user->patient;

        $upcomingAppointments = $patient
            ? Appointment::query()
                ->with('dentist.user')
                ->where('patient_id', $patient->id)
                ->where('status', '!=', Appointment::STATUS_CANCELLED)
                ->whereDate('appointment_date', '>=', today())
                ->orderBy('appointment_date')
                ->orderBy('start_time')
                ->limit(5)
                ->get()
            : collect();

        $availableSlotsCount = Availability::query()
            ->bookableForPatient($patient)
            ->count();

        return view('patient.dashboard', [
            'user' => $user,
            'upcomingAppointments' => $upcomingAppointments,
            'availableSlotsCount' => $availableSlotsCount,
        ]);
    }
}
