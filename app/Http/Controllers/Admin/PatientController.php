<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdatePatientRequest;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PatientController extends Controller
{
    /**
     * Toon het overzicht van geregistreerde patiënten met zoek-, filter- en pagineringsopties.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Patient::class);

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:active,inactive'],
        ], [
            'status.in' => 'Ongeldige statusfilter gekozen.',
        ]);

        $search = isset($validated['search']) ? trim($validated['search']) : null;
        $status = $validated['status'] ?? null;

        $patients = Patient::query()
            ->with('user')
            ->withCount('appointments')
            ->when($search, function (Builder $query) use ($search): void {
                $query->where(function (Builder $inner) use ($search): void {
                    $inner
                        ->where('city', 'like', '%'.$search.'%')
                        ->orWhere('insurance_number', 'like', '%'.$search.'%')
                        ->orWhereHas('user', function (Builder $userQuery) use ($search): void {
                            $userQuery
                                ->where('name', 'like', '%'.$search.'%')
                                ->orWhere('email', 'like', '%'.$search.'%');
                        });
                });
            })
            ->when($status, function (Builder $query) use ($status): void {
                $isActive = $status === 'active';
                $query->whereHas('user', fn (Builder $userQuery) => $userQuery->where('is_active', $isActive));
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.patients.index', [
            'patients' => $patients,
            'search' => $search,
            'status' => $status,
        ]);
    }

    /**
     * Toon de detailpagina van een specifieke patiënt.
     */
    public function show(Patient $patient): View
    {
        $this->authorize('view', $patient);

        $patient->load([
            'user',
            'appointments' => fn ($query) => $query
                ->with('dentist.user')
                ->orderByDesc('appointment_date')
                ->orderByDesc('start_time')
                ->limit(10),
        ]);

        return view('admin.patients.show', [
            'patient' => $patient,
        ]);
    }

    /**
     * Toon het formulier waarmee de admin patiëntgegevens beheert.
     */
    public function edit(Patient $patient): View
    {
        $this->authorize('update', $patient);

        $patient->load('user');

        return view('admin.patients.edit', [
            'patient' => $patient,
        ]);
    }

    /**
     * Werk de patiëntgegevens en accountstatus bij vanuit de adminomgeving.
     */
    public function update(UpdatePatientRequest $request, Patient $patient): RedirectResponse
    {
        $this->authorize('update', $patient);

        $validated = $request->validated();

        DB::transaction(function () use ($patient, $validated): void {
            $patient->user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'is_active' => (bool) $validated['is_active'],
            ]);

            $patient->update([
                'date_of_birth' => $validated['date_of_birth'] ?? null,
                'address' => $validated['address'] ?? null,
                'postal_code' => $validated['postal_code'] ?? null,
                'city' => $validated['city'] ?? null,
                'insurance_number' => $validated['insurance_number'] ?? null,
                'emergency_contact' => $validated['emergency_contact'] ?? null,
            ]);
        });

        return redirect()
            ->route('admin.patients.show', $patient)
            ->with('status', 'De patiëntgegevens zijn succesvol bijgewerkt.');
    }
}
