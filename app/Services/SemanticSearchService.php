<?php

namespace App\Services;

use App\Models\Note;
use Illuminate\Support\Collection;

class SemanticSearchService
{
    public function __construct(
        private readonly EmbeddingService $embeddingService,
    ) {}

    /**
     * @return Collection<int, array{note: Note, score: float}>
     */
    public function search(string $query, ?int $limit = null): Collection
    {
        $queryVector = $this->embeddingService->embedQuery($query);
        $minScore = config('ai.semantic_search.min_score');
        $maxResults = $limit ?? config('ai.semantic_search.max_results');

        return Note::query()
            ->whereNotNull('embedding')
            ->get()
            ->map(function (Note $note) use ($queryVector) {
                return [
                    'note' => $note,
                    'score' => $this->cosineSimilarity($queryVector, $note->embedding ?? []),
                ];
            })
            ->filter(fn (array $row) => $row['score'] >= $minScore)
            ->sortByDesc('score')
            ->take($maxResults)
            ->values();
    }

    /**
     * @param  array<int, float>  $a
     * @param  array<int, float>  $b
     */
    private function cosineSimilarity(array $a, array $b): float
    {
        if ($a === [] || $b === []) {
            return 0.0;
        }

        $length = min(count($a), count($b));
        $dot = 0.0;
        $normA = 0.0;
        $normB = 0.0;

        for ($i = 0; $i < $length; $i++) {
            $dot += $a[$i] * $b[$i];
            $normA += $a[$i] ** 2;
            $normB += $b[$i] ** 2;
        }

        if ($normA === 0.0 || $normB === 0.0) {
            return 0.0;
        }

        return $dot / (sqrt($normA) * sqrt($normB));
    }
}
