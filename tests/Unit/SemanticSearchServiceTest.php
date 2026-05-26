<?php

namespace Tests\Unit;

use App\Models\Note;
use App\Services\EmbeddingService;
use App\Services\SemanticSearchService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SemanticSearchServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_cosine_similarity_ranks_relevant_note_higher(): void
    {
        $embeddingService = app(EmbeddingService::class);
        $searchService = app(SemanticSearchService::class);

        $relevant = Note::factory()->create([
            'title' => 'PHP Laravel backend',
            'content' => 'Building REST APIs with Laravel and MySQL.',
        ]);
        $irrelevant = Note::factory()->create([
            'title' => 'Cooking pasta',
            'content' => 'Boil water, add salt, cook spaghetti al dente.',
        ]);

        $embeddingService->generateForNote($relevant);
        $embeddingService->generateForNote($irrelevant);

        $results = $searchService->search('Laravel API development');

        $this->assertGreaterThan(0, $results->count());
        $this->assertSame($relevant->id, $results->first()['note']->id);
    }
}
