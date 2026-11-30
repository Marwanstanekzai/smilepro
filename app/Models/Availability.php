<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

#[Fillable([
    'dentist_id',
    'day_of_week',
    'specific_date',
    'start_time',
    'end_time',
    'is_available',
])]
class Availability extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'specific_date' => 'date',
            'is_available' => 'boolean',
        ];
    }

    /**
     * Behandelaar waaraan dit tijdslot gekoppeld is.
     *
     * @return BelongsTo<Dentist, $this>
     */
    public function dentist(): BelongsTo
    {
        return $this->belongsTo(Dentist::class);
    }

    /**
     * Eventuele afspraak die op dit tijdslot is geboekt.
     *
     * @return HasOne<Appointment, $this>
     */
    public function appointment(): HasOne
    {
        return $this->hasOne(Appointment::class);
    }

    /**
     * Filter alleen toekomstige, vrij beschikbare tijdsloten zonder actieve afspraak.
     *
     * @param  Builder<Availability>  $query
     * @return Builder<Availability>
     */
    public function scopeBookable(Builder $query): Builder
    {
        $now = Carbon::now();
        $today = $now->toDateString();
        $currentTime = $now->format('H:i:s');

        return $query
            ->where('is_available', true)
            ->where(function (Builder $dateQuery) use ($today, $currentTime): void {
                $dateQuery
                    ->whereDate('specific_date', '>', $today)
                    ->orWhere(function (Builder $todayQuery) use ($today, $currentTime): void {
                        $todayQuery
                            ->whereDate('specific_date', '=', $today)
                            ->where('start_time', '>', $currentTime);
                    });
            })
            ->whereDoesntHave('appointment', function (Builder $appointmentQuery): void {
                $appointmentQuery->where('status', '!=', Appointment::STATUS_CANCELLED);
            });
    }

    /**
     * Filter boekbare tijdsloten en sluit tijdsloten uit die overlappen met bestaande afspraken van deze patiënt.
     *
     * @param  Builder<Availability>  $query
     * @return Builder<Availability>
     */
    public function scopeBookableForPatient(Builder $query, ?Patient $patient): Builder
    {
        $query->bookable();

        if (! $patient) {
            return $query;
        }

        return $query->whereNotExists(function ($subQuery) use ($patient): void {
            $subQuery
                ->selectRaw('1')
                ->from('appointments')
                ->where('appointments.patient_id', $patient->id)
                ->where('appointments.status', '!=', Appointment::STATUS_CANCELLED)
                ->whereRaw('DATE(appointments.appointment_date) = DATE(availabilities.specific_date)')
                ->whereColumn('appointments.start_time', '<', 'availabilities.end_time')
                ->whereColumn('appointments.end_time', '>', 'availabilities.start_time');
        });
    }

    /**
     * Controleer of dit tijdslot in het verleden ligt.
     */
    public function isInPast(): bool
    {
        $slotStart = Carbon::parse($this->specific_date->toDateString().' '.$this->start_time);

        return $slotStart->lte(Carbon::now());
    }

    /**
     * Leesbare tijdweergave (bijv. 09:00 – 09:30).
     */
    public function formattedTimeRange(): string
    {
        return substr($this->start_time, 0, 5).' – '.substr($this->end_time, 0, 5);
    }
}
