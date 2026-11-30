<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterPatientRequest extends FormRequest
{
    /**
     * Iedere niet-ingelogde bezoeker mag zich registreren als patiënt.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validatieregels voor patiëntregistratie en account aanmaken.
     *
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'address' => ['nullable', 'string', 'max:255'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'city' => ['nullable', 'string', 'max:255'],
            'insurance_number' => ['nullable', 'string', 'max:100'],
            'emergency_contact' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * Duidelijke Nederlandstalige foutmeldingen.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Vul uw volledige naam in.',
            'email.required' => 'Vul uw e-mailadres in.',
            'email.email' => 'Vul een geldig e-mailadres in.',
            'email.unique' => 'Er bestaat al een account met dit e-mailadres.',
            'password.required' => 'Vul een wachtwoord in.',
            'password.confirmed' => 'De wachtwoordbevestiging komt niet overeen.',
            'password.min' => 'Het wachtwoord moet minimaal 8 tekens bevatten.',
            'date_of_birth.date' => 'Vul een geldige geboortedatum in.',
            'date_of_birth.before' => 'De geboortedatum moet in het verleden liggen.',
        ];
    }
}
