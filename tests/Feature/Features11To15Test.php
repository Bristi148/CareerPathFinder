<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\GeoRegion;
use App\Models\Opportunity;
use App\Models\Collection;
use App\Models\Application;
use App\Models\Document;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Carbon\Carbon;

class Features11To15Test extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->user = User::first();
    }

    /**
     * Feature 11: Bookmark and Collections Test
     */
    public function test_feature_11_bookmark_and_collections(): void
    {
        $this->actingAs($this->user);

        // 1. Create a custom folder
        $response = $this->post(route('collections.store'), [
            'name' => 'Ivy League Universities',
        ]);
        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('collections', [
            'user_id' => $this->user->id,
            'name' => 'Ivy League Universities',
        ]);

        $folder = Collection::where('user_id', $this->user->id)->where('name', 'Ivy League Universities')->first();

        // 2. Bookmark an opportunity into that folder
        $opp = Opportunity::first();
        $this->assertNotNull($opp);

        $response = $this->post(route('bookmarks.store', $opp), [
            'collection_id' => $folder->id,
        ]);
        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('collection_opportunity', [
            'collection_id' => $folder->id,
            'opportunity_id' => $opp->id,
        ]);

        // 3. Test bookmarks index with sorting and filtering
        $response = $this->get(route('bookmarks.index', ['sort' => 'deadline', 'folder' => 'Ivy League Universities']));
        $response->assertStatus(200);
        $response->assertSee($opp->title);

        // 4. Test promote to application tracker
        $response = $this->post(route('bookmarks.moveToTracker', $opp));
        $response->assertRedirect(route('applications.tracker'));
        $this->assertDatabaseHas('applications', [
            'user_id' => $this->user->id,
            'opportunity_id' => $opp->id,
        ]);
    }

    /**
     * Feature 12: Application Tracker (Kanban Board) Test
     */
    public function test_feature_12_application_tracker_kanban(): void
    {
        $this->actingAs($this->user);

        // 1. View tracker
        $response = $this->get(route('applications.tracker'));
        $response->assertStatus(200);
        $response->assertSee('Application Tracker');

        // 2. Create new application
        $opp = Opportunity::first();
        $response = $this->post(route('applications.store'), [
            'opportunity_id' => $opp->id,
            'status' => 'Interested',
        ]);
        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('applications', [
            'user_id' => $this->user->id,
            'opportunity_id' => $opp->id,
            'status' => 'Interested',
        ]);

        $app = Application::where('user_id', $this->user->id)->where('opportunity_id', $opp->id)->first();

        // 3. Move status
        $response = $this->patch(route('applications.updateStatus', $app), [
            'status' => 'Under Review',
        ]);
        $response->assertSessionHasNoErrors();
        $this->assertEquals('Under Review', $app->fresh()->status);
    }

    /**
     * Feature 13: Document Vault with Version History
     */
    public function test_feature_13_document_vault_version_history(): void
    {
        $this->actingAs($this->user);

        // 1. View Document Vault
        $response = $this->get(route('documents.index'));
        $response->assertStatus(200);

        // 2. Upload a document (v1)
        $app = Application::where('user_id', $this->user->id)->first();
        $this->assertNotNull($app);

        $response = $this->post(route('documents.store'), [
            'application_id' => $app->id,
            'name' => 'Statement of Purpose (SOP) Draft',
        ]);
        $response->assertSessionHasNoErrors();

        $doc = Document::where('application_id', $app->id)->where('name', 'Statement of Purpose (SOP) Draft')->first();
        $this->assertNotNull($doc);
        $this->assertEquals(1, $doc->version_number);

        // 3. Upload a new version (v2)
        $response = $this->post(route('documents.uploadVersion', $doc));
        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('documents', [
            'application_id' => $app->id,
            'name' => 'Statement of Purpose (SOP) Draft',
            'version_number' => 2,
        ]);
    }

    /**
     * Feature 14: Application Progress Assistant
     */
    public function test_feature_14_application_progress_assistant(): void
    {
        $this->actingAs($this->user);

        // 1. View progress assistant index
        $response = $this->get(route('progress-assistant.index'));
        $response->assertStatus(200);
        $response->assertSee('Application Progress Assistant');

        // 2. View specific application audit
        $app = Application::where('user_id', $this->user->id)->first();
        $this->assertNotNull($app);

        $response = $this->get(route('progress-assistant.show', $app));
        $response->assertStatus(200);

        // Verify audit structure
        $audit = $app->readiness_audit;
        $this->assertArrayHasKey('percentage', $audit);
        $this->assertArrayHasKey('status', $audit);
        $this->assertArrayHasKey('attached_docs', $audit);
        $this->assertArrayHasKey('missing_docs', $audit);
    }

    /**
     * Feature 15: Deadline Buffer Planner
     */
    public function test_feature_15_deadline_buffer_planner(): void
    {
        $this->actingAs($this->user);

        // 1. View buffer planner index
        $response = $this->get(route('deadline-planner.index'));
        $response->assertStatus(200);
        $response->assertSee('Deadline Buffer Planner');

        // 2. Add custom buffer milestone
        $app = Application::where('user_id', $this->user->id)->first();
        $response = $this->post(route('deadline-planner.storeTask'), [
            'application_id' => $app->id,
            'description' => 'Contact 2 Alumni for Application Review',
            'due_date' => Carbon::now()->addDays(10)->toDateString(),
            'buffer_days' => 10,
        ]);
        $response->assertSessionHasNoErrors();

        $task = Task::where('application_id', $app->id)->where('description', 'Contact 2 Alumni for Application Review')->first();
        $this->assertNotNull($task);
        $this->assertFalse($task->completed);

        // 3. Toggle task completion
        $response = $this->patch(route('deadline-planner.toggleTask', $task));
        $response->assertSessionHasNoErrors();
        $this->assertTrue($task->fresh()->completed);
    }
}
