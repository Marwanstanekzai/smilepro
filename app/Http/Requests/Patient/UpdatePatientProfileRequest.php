<?php

namespace App\Http\Requests\Patient;

use App\Models\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePatientProfileRequest extends FormRequest
{
    /**
     * Alleen een ingelogde patiënt mag het eigen profiel bijwerken.
     */
    public function authorize(): bool
    {
        return $this->user()?->hasRole(Role::PATIENT) ?? false;
    }

    /**
     * Validatieregels voor het wijzigen van eigen patiëntgegevens.
     *
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($this->user()?->id),
            ],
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
            'email.unique' => 'Dit e-mailadres is al in gebruik bij een ander account.',
            'date_of_birth.date' => 'Vul een geldige geboortedatum in.',
            'date_of_birth.before' => 'De geboortedatum moet in het verleden liggen.',
        ];
    }
}
