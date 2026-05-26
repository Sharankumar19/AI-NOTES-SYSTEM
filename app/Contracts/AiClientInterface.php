<?php

namespace App\Contracts;

interface AiClientInterface
{
    /**
     * @return array<int, float>
     */
    public function embed(string $text): array;

    public function summarize(string $content): string;
}
