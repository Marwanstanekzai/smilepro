<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterPatientRequest;
use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Toon het registratieformulier voor nieuwe patiënten.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Registreer een nieuw patiëntaccount en bijbehorend patiëntprofiel in één transactie.
     */
    public function store(RegisterPatientRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated): void {
            $patientRole = Role::query()->firstOrCreate(
                ['slug' => Role::PATIENT],
                ['name' => 'Patiënt']
            );

            $user = User::query()->create([
                'role_id' => $patientRole->id,
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'is_active' => true,
            ]);

            Patient::query()->create([
                'user_id' => $user->id,
                'date_of_birth' => $validated['date_of_birth'] ?? null,
                'address' => $validated['address'] ?? null,
                'postal_code' => $validated['postal_code'] ?? null,
                'city' => $validated['city'] ?? null,
                'insurance_number' => $validated['insurance_number'] ?? null,
                'emergency_contact' => $validated['emergency_contact'] ?? null,
            ]);
        });

        return redirect()
            ->route('login')
            ->with('status', 'Uw patiëntaccount is succesvol aangemaakt. U kunt nu inloggen met uw e-mailadres en wachtwoord.');
    }
}
