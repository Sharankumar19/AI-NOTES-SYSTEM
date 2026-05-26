<?php

namespace App\Services;

use App\Contracts\AiClientInterface;
use App\Models\Note;

class SummaryService
{
    public function __construct(
        private readonly AiClientInterface $aiClient,
    ) {}

    public function generate(Note $note): string
    {
        $summary = $this->aiClient->summarize($note->content);
        $note->ai_summary = $summary;
        $note->save();

        return $summary;
    }
}
