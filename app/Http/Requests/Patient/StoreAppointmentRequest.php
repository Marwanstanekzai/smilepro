<?php

namespace App\Http\Requests\Patient;

use App\Models\Role;
use Illuminate\Foundation\Http\FormRequest;

class StoreAppointmentRequest extends FormRequest
{
    /**
     * Alleen een ingelogde patiënt mag een online afspraak indienen.
     */
    public function authorize(): bool
    {
        return $this->user()?->hasRole(Role::PATIENT) ?? false;
    }

    /**
     * Validatieregels voor het aanmaken van een online afspraak.
     *
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'availability_id' => ['required', 'integer', 'exists:availabilities,id'],
            'notes' => ['nullable', 'string', 'max:500'],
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
            'availability_id.required' => 'Kies eerst een beschikbaar tijdslot voor uw afspraak.',
            'availability_id.integer' => 'Het gekozen tijdslot is ongeldig.',
            'availability_id.exists' => 'Het gekozen tijdslot bestaat niet of is niet meer beschikbaar.',
            'notes.string' => 'De opmerking moet geldige tekst zijn.',
            'notes.max' => 'De opmerking mag maximaal 500 tekens bevatten.',
        ];
    }
}
