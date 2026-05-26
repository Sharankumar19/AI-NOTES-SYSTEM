<?php

namespace App\Services;

use App\Contracts\AiClientInterface;
use App\Models\Note;

class EmbeddingService
{
    public function __construct(
        private readonly AiClientInterface $aiClient,
    ) {}

    public function generateForNote(Note $note): void
    {
        $text = trim($note->title.' '.$note->content);
        $note->embedding = $this->aiClient->embed($text);
        $note->save();
    }

    /**
     * @return array<int, float>
     */
    public function embedQuery(string $query): array
    {
        return $this->aiClient->embed($query);
    }
}
