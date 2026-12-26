<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class EmbeddingService
{
    public function generateEmbedding(string $text): array
    {
        $apiKey = config('services.gemini.key');

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post(
            'https://generativelanguage.googleapis.com/v1beta/models/gemini-embedding-001:embedContent?key=' . $apiKey,
            [
                'model' => 'models/gemini-embedding-001',

                'content' => [
                    'parts' => [
                        [
                            'text' => $text,
                        ],
                    ],
                ],
            ]
        );

        if ($response->failed()) {
            throw new \Exception(
                'Gemini Embedding Error: ' . $response->body()
            );
        }

        return $response->json('embedding.values');
    }
}