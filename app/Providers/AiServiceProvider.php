<?php

namespace App\Providers;

use App\Contracts\AiClientInterface;
use App\Services\Ai\MockAiClient;
use App\Services\Ai\OpenAiClient;
use Illuminate\Support\ServiceProvider;

class AiServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(AiClientInterface::class, function () {
            return match (config('ai.provider')) {
                'openai' => new OpenAiClient,
                default => new MockAiClient,
            };
        });
    }
}
