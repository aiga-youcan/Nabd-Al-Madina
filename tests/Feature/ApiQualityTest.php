<?php

namespace Tests\Feature;

use App\Models\Signalement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiQualityTest extends TestCase
{
    use RefreshDatabase;

    public function test_invalid_credentials_return_validation_error(): void
    {
        $response = $this->postJson('/api/login', [
            'email' => 'missing@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    public function test_duplicate_signalement_ids_are_rejected_during_grouping_validation(): void
    {
        $agent = User::factory()->create(['role' => 'agent']);
        $signalement = Signalement::factory()->create();

        $token = $agent->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/incidents/validate-grouping', [
                'signalement_ids' => [$signalement->id, $signalement->id],
                'title' => 'Duplicate grouping test',
            ]);

        $response->assertStatus(422);
    }

    public function test_grouping_requires_an_incident_target(): void
    {
        $agent = User::factory()->create(['role' => 'agent']);
        $signalement = Signalement::factory()->create();

        $token = $agent->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/incidents/validate-grouping', [
                'signalement_ids' => [$signalement->id],
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['incident_id', 'title']);
    }
}
