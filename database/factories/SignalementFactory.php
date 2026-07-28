<?php

namespace Database\Factories;

use App\Models\Signalement;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Signalement>
 */
class SignalementFactory extends Factory
{
    protected $model = Signalement::class;

    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'department_id' => \App\Models\Department::factory(),
            'incident_id' => fake()->optional()->randomElement([\App\Models\Incident::factory(), null]),
            'description' => fake()->sentence(12),
            'latitude' => fake()->latitude(31.0, 33.0),
            'longitude' => fake()->longitude(35.0, 37.0),
            'category' => fake()->randomElement(['Road', 'Lighting', 'Water', 'Accessibility', 'Green Spaces', 'Waste']),
            'priority' => fake()->randomElement(['low', 'medium', 'high']),
            'urgency' => fake()->numberBetween(1, 5),
            'summary' => fake()->sentence(8),
            'status' => fake()->randomElement(['new', 'in_progress', 'resolved', 'rejected']),
        ];
    }
}
