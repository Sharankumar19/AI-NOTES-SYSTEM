<?php

namespace Tests\Feature;

use App\Models\Note;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NoteApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_note(): void
    {
        $response = $this->postJson('/api/notes', [
            'title' => 'Test Note',
            'content' => 'This is test content for embedding.',
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.title', 'Test Note')
            ->assertJsonPath('data.has_embedding', true);

        $this->assertDatabaseHas('notes', ['title' => 'Test Note']);
    }

    public function test_create_note_validation_fails(): void
    {
        $response = $this->postJson('/api/notes', []);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['title', 'content']);
    }

    public function test_can_list_notes_with_pagination(): void
    {
        Note::factory()->count(15)->create();

        $response = $this->getJson('/api/notes?page=1&limit=10');

        $response->assertOk()
            ->assertJsonCount(10, 'data')
            ->assertJsonStructure([
                'data',
                'links',
                'meta' => ['current_page', 'last_page', 'per_page', 'total'],
            ]);
    }

    public function test_can_show_update_and_delete_note(): void
    {
        $note = Note::factory()->create();

        $this->getJson("/api/notes/{$note->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $note->id);

        $this->putJson("/api/notes/{$note->id}", [
            'title' => 'Updated Title',
        ])->assertOk()
            ->assertJsonPath('data.title', 'Updated Title');

        $this->deleteJson("/api/notes/{$note->id}")
            ->assertOk();

        $this->assertDatabaseMissing('notes', ['id' => $note->id]);
    }

    public function test_semantic_search_returns_results(): void
    {
        $note = Note::factory()->create([
            'title' => 'Project planning',
            'content' => 'We discussed roadmap and milestones for Q3.',
        ]);

        app(\App\Services\EmbeddingService::class)->generateForNote($note);

        $response = $this->getJson('/api/notes/search?q=roadmap milestones');

        $response->assertOk()
            ->assertJsonStructure(['data', 'meta' => ['query', 'count']]);
    }

    public function test_summary_endpoint_generates_summary(): void
    {
        $note = Note::factory()->create([
            'content' => 'Laravel is a PHP framework. It provides routing, ORM, and queues.',
        ]);

        $response = $this->postJson("/api/notes/{$note->id}/summary");

        $response->assertOk()
            ->assertJsonStructure(['data' => ['note_id', 'summary']]);

        $note->refresh();
        $this->assertNotNull($note->ai_summary);
    }
}
