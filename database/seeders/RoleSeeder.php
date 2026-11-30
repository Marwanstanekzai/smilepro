<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Seed de vaste gebruikersrollen van SmilePro (herhaalbaar zonder duplicaten).
     */
    public function run(): void
    {
        $roles = [
            ['slug' => Role::ADMIN, 'name' => 'Praktijkmanager / Admin'],
            ['slug' => Role::DENTIST, 'name' => 'Tandarts'],
            ['slug' => Role::ASSISTANT, 'name' => 'Tandartsassistent'],
            ['slug' => Role::PATIENT, 'name' => 'Patiënt'],
        ];

        foreach ($roles as $role) {
            Role::query()->updateOrCreate(
                ['slug' => $role['slug']],
                ['name' => $role['name']]
            );
        }
    }
}
