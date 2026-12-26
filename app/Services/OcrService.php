<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class OcrService
{
    public function extractText(string $filePath): string
    {
        $response = Http::attach(
            'file',
            file_get_contents($filePath),
            basename($filePath)
        )->post('https://api.ocr.space/parse/image', [
            'apikey' => env('OCR_API_KEY'),
            'language' => 'eng',
            'isOverlayRequired' => 'false',
            'OCREngine' => '2',
        ]);

        if (!$response->successful()) {
            throw new \Exception('OCR API request failed.');
        }

        $result = $response->json();

        return $result['ParsedResults'][0]['ParsedText'] ?? '';
    }
}