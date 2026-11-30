<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['role_id', 'name', 'email', 'password', 'is_active'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Rol van deze gebruiker.
     *
     * @return BelongsTo<Role, $this>
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Patiëntprofiel van deze gebruiker (indien patiënt).
     *
     * @return HasOne<Patient, $this>
     */
    public function patient(): HasOne
    {
        return $this->hasOne(Patient::class);
    }

    /**
     * Tandartsprofiel van deze gebruiker (indien behandelaar).
     *
     * @return HasOne<Dentist, $this>
     */
    public function dentist(): HasOne
    {
        return $this->hasOne(Dentist::class);
    }

    /**
     * Controleer of de gebruiker een van de opgegeven rol-slugs heeft.
     */
    public function hasRole(string ...$roles): bool
    {
        $slug = $this->role?->slug;

        return is_string($slug) && in_array($slug, $roles, true);
    }

    /**
     * Bepaal de standaard dashboard-route voor de rol van de gebruiker.
     */
    public function dashboardRouteName(): string
    {
        return match ($this->role?->slug) {
            Role::ADMIN => 'admin.dashboard',
            Role::DENTIST => 'dentist.dashboard',
            Role::ASSISTANT => 'assistant.dashboard',
            Role::PATIENT => 'patient.dashboard',
            default => 'home',
        };
    }
}
