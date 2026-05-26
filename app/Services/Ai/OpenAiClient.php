<?php

namespace App\Services\Ai;

use App\Contracts\AiClientInterface;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class OpenAiClient implements AiClientInterface
{
    public function embed(string $text): array
    {
        $response = $this->client()->post('/embeddings', [
            'model' => config('ai.openai.embedding_model'),
            'input' => $text,
        ])->throw();

        $embedding = $response->json('data.0.embedding');

        if (! is_array($embedding)) {
            throw new RuntimeException('Invalid embedding response from OpenAI.');
        }

        return array_map('floatval', $embedding);
    }

    // public function summarize(string $content): string
    // {
    //     $response = $this->client()->post('/chat/completions', [
    //         'model' => config('ai.openai.chat_model'),
    //         'temperature' => 0.3,
    //         'messages' => [
    //             [
    //                 'role' => 'system',
    //                 'content' => 'You summarize notes concisely in 2-4 sentences. Preserve key facts.',
    //             ],
    //             [
    //                 'role' => 'user',
    //                 'content' => $content,
    //             ],
    //         ],
    //     ])->throw();

    //     $summary = $response->json('choices.0.message.content');

    //     if (! is_string($summary) || trim($summary) === '') {
    //         throw new RuntimeException('Invalid summary response from OpenAI.');
    //     }

    //     return trim($summary);
    // }

    public function summarize(string $content): string
{
    try {

        $response = $this->client()
            ->post('/chat/completions', [
                'model' => config('ai.openai.chat_model'),
                'temperature' => 0.3,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' =>
                        'Summarize professionally in 2-4 sentences.'
                    ],
                    [
                        'role' => 'user',
                        'content' => $content,
                    ]
                ],
            ])
            ->throw();

        return trim(
            $response->json(
                'choices.0.message.content'
            )
        );

    } catch (\Exception $e) {

        logger($e->getMessage());

        return 'AI summary unavailable. OpenAI quota exceeded.';
    }
}

    private function client()
    {
        $apiKey = config('ai.openai.api_key');

        if (! $apiKey) {
            throw new RuntimeException('OPENAI_API_KEY is not configured.');
        }

        return Http::baseUrl(config('ai.openai.base_url'))
            ->withToken($apiKey)
            ->acceptJson()
            ->timeout(30)
            ->retry(2, 200, function ($exception) {
                return $exception instanceof RequestException
                    && $exception->response?->status() === 429;
            });
    }
}
