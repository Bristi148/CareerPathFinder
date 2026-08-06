<?php

namespace Tests\Feature;

use App\Models\Opportunity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OpportunityTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_opportunity_library(): void
    {
        $user = User::factory()->create();

        Opportunity::create([
            'title' => 'AI Research Grant',
            'type' => 'Grant',
            'organization' => 'Tech for Good Foundation',
            'description' => 'Funding for community-based AI research.',
            'location' => 'Remote',
            'deadline' => '2026-12-15',
            'link' => 'https://example.com/grant',
        ]);

        $response = $this->actingAs($user)->get('/opportunities');

        $response->assertOk();
        $response->assertSee('Opportunity Library');
        $response->assertSee('AI Research Grant');
        $response->assertSee('Grant');
    }
}
