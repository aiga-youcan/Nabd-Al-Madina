<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Incident;
use App\Models\Signalement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SignalementAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_citizen_cannot_update_status_of_a_signalement(): void
    {
        $citizen = User::factory()->create(['role' => 'citizen']);
        $signalement = Signalement::factory()->create(['user_id' => $citizen->id]);

        $token = $citizen->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer '.$token)
            ->patchJson('/api/signalements/'.$signalement->id.'/status', ['status' => 'resolved']);

        $response->assertStatus(403);
    }

    public function test_citizen_cannot_assign_department_or_incident_when_creating_signalement(): void
    {
        $citizen = User::factory()->create(['role' => 'citizen']);
        $department = Department::factory()->create();
        $incident = Incident::factory()->create();

        $token = $citizen->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/signalements', [
                'description' => 'A new citizen report',
                'latitude' => 31.2,
                'longitude' => 35.3,
                'department_id' => $department->id,
                'incident_id' => $incident->id,
            ]);

        $response->assertCreated();

        $signalement = Signalement::latest()->first();
        $this->assertNull($signalement->department_id);
        $this->assertNull($signalement->incident_id);
    }
}
