<?php

namespace Database\Seeders;

use App\Models\Note;
use App\Services\EmbeddingService;
use Illuminate\Database\Seeder;

class NoteSeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            [
                'title' => 'Laravel API Design',
                'content' => 'Notes on building REST APIs with Laravel: validation, resources, pagination, and rate limiting.',
            ],
            [
                'title' => 'Product Launch Meeting',
                'content' => 'Discussed go-to-market timeline, beta users, and marketing channels for the new release.',
            ],
            [
                'title' => 'Weekend Hiking Plan',
                'content' => 'Trail options near the lake, packing list, and weather check for Saturday morning.',
            ],
        ];

        $embeddingService = app(EmbeddingService::class);

        foreach ($samples as $sample) {
            $note = Note::query()->create($sample);
            $embeddingService->generateForNote($note);
        }
    }
}
