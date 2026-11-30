<?php

namespace Database\Seeders;

use App\Models\Availability;
use App\Models\Dentist;
use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class AppointmentDemoSeeder extends Seeder
{
    /**
     * Seed lokale testgegevens voor tandartsen, een testpatiënt en beschikbare tijdsloten.
     */
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        $patientRole = Role::query()->firstOrCreate(
            ['slug' => Role::PATIENT],
            ['name' => 'Patiënt']
        );

        $dentistRole = Role::query()->firstOrCreate(
            ['slug' => Role::DENTIST],
            ['name' => 'Tandarts']
        );

        $patientUser = User::query()->updateOrCreate(
            ['email' => 'patient@smilepro.test'],
            [
                'role_id' => $patientRole->id,
                'name' => 'Sanne de Vries',
                'password' => Hash::make('SmileProPatient2026!'),
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        Patient::query()->updateOrCreate(
            ['user_id' => $patientUser->id],
            [
                'date_of_birth' => '1996-05-14',
                'address' => 'Kerkstraat 12',
                'postal_code' => '3511 AB',
                'city' => 'Utrecht',
            ]
        );

        $dentistDefinitions = [
            [
                'email' => 'tandarts.bakker@smilepro.test',
                'name' => 'Dr. L. Bakker',
                'specialization' => 'Algemene tandheelkunde',
                'big_number' => '19000100102',
                'staff_type' => Dentist::TYPE_DENTIST,
            ],
            [
                'email' => 'tandarts.jansen@smilepro.test',
                'name' => 'Dr. M. Jansen',
                'specialization' => 'Restauratieve tandheelkunde',
                'big_number' => '19000100202',
                'staff_type' => Dentist::TYPE_DENTIST,
            ],
            [
                'email' => 'tandarts.elmansouri@smilepro.test',
                'name' => 'Dr. N. El Mansouri',
                'specialization' => 'Parodontologie & preventie',
                'big_number' => '19000100302',
                'staff_type' => Dentist::TYPE_DENTIST,
            ],
        ];

        $dentists = [];

        foreach ($dentistDefinitions as $definition) {
            $dentistUser = User::query()->updateOrCreate(
                ['email' => $definition['email']],
                [
                    'role_id' => $dentistRole->id,
                    'name' => $definition['name'],
                    'password' => Hash::make('SmileProDentist2026!'),
                    'email_verified_at' => now(),
                    'is_active' => true,
                ]
            );

            $dentists[] = Dentist::query()->updateOrCreate(
                ['user_id' => $dentistUser->id],
                [
                    'specialization' => $definition['specialization'],
                    'big_number' => $definition['big_number'],
                    'staff_type' => $definition['staff_type'],
                ]
            );
        }

        $timeSlots = [
            ['09:00:00', '09:30:00'],
            ['10:00:00', '10:30:00'],
            ['11:00:00', '11:30:00'],
            ['14:00:00', '14:30:00'],
            ['15:00:00', '15:30:00'],
        ];

        $date = Carbon::tomorrow();
        $seededWeekdays = 0;

        while ($seededWeekdays < 5) {
            if (! $date->isWeekend()) {
                foreach ($dentists as $dentist) {
                    foreach ($timeSlots as [$startTime, $endTime]) {
                        Availability::query()->firstOrCreate(
                            [
                                'dentist_id' => $dentist->id,
                                'specific_date' => $date->toDateString(),
                                'start_time' => $startTime,
                            ],
                            [
                                'day_of_week' => $date->dayOfWeekIso,
                                'end_time' => $endTime,
                                'is_available' => true,
                            ]
                        );
                    }
                }

                $seededWeekdays++;
            }

            $date = $date->addDay();
        }
    }
}
