<?php

namespace App\Http\Requests\Admin;

use App\Models\Patient;
use App\Models\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePatientRequest extends FormRequest
{
    /**
     * Alleen de admin/praktijkmanager mag patiëntgegevens beheren via dit verzoek.
     */
    public function authorize(): bool
    {
        return $this->user()?->hasRole(Role::ADMIN) ?? false;
    }

    /**
     * Validatieregels voor het beheren van patiëntgegevens door de admin.
     *
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        /** @var Patient|null $patient */
        $patient = $this->route('patient');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($patient?->user_id),
            ],
            'is_active' => ['required', 'boolean'],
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
            'name.required' => 'Vul de volledige naam van de patiënt in.',
            'email.required' => 'Vul het e-mailadres van de patiënt in.',
            'email.email' => 'Vul een geldig e-mailadres in.',
            'email.unique' => 'Dit e-mailadres is al gekoppeld aan een ander account.',
            'is_active.required' => 'Geef aan of het account actief is.',
            'date_of_birth.date' => 'Vul een geldige geboortedatum in.',
            'date_of_birth.before' => 'De geboortedatum moet in het verleden liggen.',
        ];
    }
}
