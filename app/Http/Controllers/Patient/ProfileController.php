<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Http\Requests\Patient\UpdatePatientProfileRequest;
use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Toon het formulier waarmee de ingelogde patiënt zijn eigen gegevens wijzigt.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();
        $patient = Patient::query()->firstOrCreate([
            'user_id' => $user->id,
        ]);

        $this->authorize('update', $patient);

        return view('patient.profile.edit', [
            'user' => $user,
            'patient' => $patient,
        ]);
    }

    /**
     * Sla de gewijzigde gegevens van uitsluitend de ingelogde patiënt veilig op.
     */
    public function update(UpdatePatientProfileRequest $request): RedirectResponse
    {
        $user = $request->user();
        $patient = Patient::query()->firstOrCreate([
            'user_id' => $user->id,
        ]);

        $this->authorize('update', $patient);

        $validated = $request->validated();

        DB::transaction(function () use ($user, $patient, $validated): void {
            $user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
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
            ->route('patient.profile.edit')
            ->with('status', 'Uw persoonlijke gegevens zijn succesvol bijgewerkt.');
    }
}
