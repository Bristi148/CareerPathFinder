<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\GeoRegion;
use App\Models\Opportunity;
use App\Models\Report;
use App\Models\Notification;
use App\Models\Application;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CareerPathfinderFeaturesTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected User $admin;
    protected Opportunity $opportunity;

    protected function setUp(): void
    {
        parent::setUp();

        // Create standard user
        $this->user = User::create([
            'name' => 'John Seeker',
            'email' => 'user@example.com',
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);

        // Create admin user
        $this->admin = User::create([
            'name' => 'Sarah Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Create mock Geo Region
        $region = GeoRegion::create(['name' => 'Europe']);

        // Create mock Opportunity
        $this->opportunity = Opportunity::create([
            'title' => 'Erasmus Mundus Joint Masters',
            'geo_region_id' => $region->id,
            'type' => 'Scholarship',
            'country' => 'Germany',
            'funding_amount' => 24000.00,
            'deadline' => now()->addMonths(6)->toDateString(),
            'min_gpa' => 3.50,
            'required_field' => 'Computer Science',
        ]);

        // Create mock Intelligence Report
        Report::create([
            'opportunity_id' => $this->opportunity->id,
            'acceptance_rate' => 3.50,
            'avg_gpa' => 3.85,
            'common_essay_prompts' => 'Prompt 1',
            'interview_experiences' => 'Experience 1',
        ]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/opportunities');
        $response->assertRedirect('/login');
    }

    public function test_user_can_view_opportunities_list(): void
    {
        $response = $this->actingAs($this->user)->get('/opportunities');
        $response->assertStatus(200);
        $response->assertSee('Erasmus Mundus Joint Masters');
    }

    public function test_intelligence_report_is_locked_by_default(): void
    {
        $response = $this->actingAs($this->user)->get("/opportunities/{$this->opportunity->id}");
        $response->assertStatus(200);
        $response->assertSee('Report Locked');
        $response->assertDontSee('3.85'); // Average GPA should be hidden
    }

    public function test_user_submitting_outcome_unlocks_report_and_creates_notification(): void
    {
        // 1. Submit outcome
        $response = $this->actingAs($this->user)->post("/opportunities/{$this->opportunity->id}/outcome", [
            'status' => 'Awarded'
        ]);

        $response->assertRedirect("/opportunities/{$this->opportunity->id}");

        // 2. Report should now be unlocked
        $responseDetail = $this->actingAs($this->user)->get("/opportunities/{$this->opportunity->id}");
        $responseDetail->assertStatus(200);
        $responseDetail->assertDontSee('Report Locked');
        $responseDetail->assertSee('3.85'); // Average GPA should be visible
        $responseDetail->assertSee('Prompt 1');

        // 3. Notification should exist (Feature 18)
        $this->assertDatabaseHas('notifications', [
            'user_id' => $this->user->id,
            'is_read' => false,
        ]);
    }

    public function test_user_can_post_success_story(): void
    {
        $response = $this->actingAs($this->user)->post("/opportunities/{$this->opportunity->id}/success-story", [
            'content' => 'My awesome journey writing essays.'
        ]);

        $response->assertRedirect("/opportunities/{$this->opportunity->id}");

        $this->assertDatabaseHas('success_stories', [
            'opportunity_id' => $this->opportunity->id,
            'user_id' => $this->user->id,
            'content' => 'My awesome journey writing essays.',
        ]);
    }

    public function test_user_can_view_notifications_and_mark_as_read(): void
    {
        $notif = Notification::create([
            'user_id' => $this->user->id,
            'message' => 'Test alert',
            'channel' => 'in-app',
            'sent_at' => now(),
            'is_read' => false,
        ]);

        // View notifications
        $response = $this->actingAs($this->user)->get('/notifications');
        $response->assertStatus(200);
        $response->assertSee('Test alert');

        // Mark as read
        $responseRead = $this->actingAs($this->user)->post("/notifications/{$notif->id}/read");
        $responseRead->assertStatus(302);

        $this->assertTrue($notif->fresh()->is_read);
    }

    public function test_non_admin_cannot_access_admin_panel(): void
    {
        $response = $this->actingAs($this->user)->get('/admin/opportunities');
        $response->assertStatus(403);

        $responseAnalytics = $this->actingAs($this->user)->get('/admin/analytics');
        $responseAnalytics->assertStatus(403);
    }

    public function test_admin_can_access_admin_panel_and_analytics(): void
    {
        // Access admin opportunities CRUD
        $response = $this->actingAs($this->admin)->get('/admin/opportunities');
        $response->assertStatus(200);
        $response->assertSee('Admin: Manage Listings');

        // Access admin analytics
        $responseAnalytics = $this->actingAs($this->admin)->get('/admin/analytics');
        $responseAnalytics->assertStatus(200);
        $responseAnalytics->assertSee('Admin: Analytics');
    }
}
