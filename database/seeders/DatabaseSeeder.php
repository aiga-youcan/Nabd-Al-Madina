<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Incident;
use App\Models\Signalement;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $departments = Department::factory(6)->create();

        $agents = User::factory(5)->create([
            'role' => 'agent',
        ]);

        $citizens = User::factory(5)->create([
            'role' => 'citizen',
        ]);

        $incidents = Incident::factory(5)->create();

        $users = $agents->merge($citizens);

        foreach (range(1, 30) as $index) {
            Signalement::factory()->create([
                'user_id' => $users->random()->id,
                'department_id' => $departments->random()->id,
                'incident_id' => $index % 3 === 0 ? $incidents->random()->id : null,
            ]);
        }
    }
}
