<?php

namespace App\Policies;

use App\Models\Patient;
use App\Models\Role;
use App\Models\User;

class PatientPolicy
{
    /**
     * Alleen de admin/praktijkmanager mag het volledige patiëntenoverzicht bekijken.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasRole(Role::ADMIN);
    }

    /**
     * Admin mag alle patiënten bekijken; een patiënt uitsluitend het eigen profiel.
     */
    public function view(User $user, Patient $patient): bool
    {
        if ($user->hasRole(Role::ADMIN)) {
            return true;
        }

        return $user->hasRole(Role::PATIENT) && $patient->user_id === $user->id;
    }

    /**
     * Admin mag patiëntgegevens beheren; een patiënt mag uitsluitend eigen gegevens wijzigen.
     */
    public function update(User $user, Patient $patient): bool
    {
        if ($user->hasRole(Role::ADMIN)) {
            return true;
        }

        return $user->hasRole(Role::PATIENT) && $patient->user_id === $user->id;
    }
}
