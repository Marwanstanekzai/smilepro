<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Seed het lokale test-adminaccount (uitsluitend voor lokale ontwikkeling en tests).
     */
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        $adminRole = Role::query()->firstOrCreate(
            ['slug' => Role::ADMIN],
            ['name' => 'Praktijkmanager / Admin']
        );

        User::query()->updateOrCreate(
            ['email' => 'admin@smilepro.test'],
            [
                'role_id' => $adminRole->id,
                'name' => 'SmilePro Praktijkmanager',
                'password' => Hash::make('SmileProAdmin2026!'),
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );
    }
}
