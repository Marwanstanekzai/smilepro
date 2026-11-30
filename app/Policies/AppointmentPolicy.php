<?php

namespace App\Policies;

use App\Models\Appointment;
use App\Models\Role;
use App\Models\User;

class AppointmentPolicy
{
    /**
     * Alleen ingelogde patiënten mogen het patiënt-afsprakenoverzicht bekijken.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasRole(Role::PATIENT);
    }

    /**
     * Een patiënt mag uitsluitend eigen afspraken bekijken.
     */
    public function view(User $user, Appointment $appointment): bool
    {
        return $user->hasRole(Role::PATIENT)
            && $appointment->patient?->user_id === $user->id;
    }

    /**
     * Alleen ingelogde patiënten mogen online een afspraak maken.
     */
    public function create(User $user): bool
    {
        return $user->hasRole(Role::PATIENT);
    }
}
