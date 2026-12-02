<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * A tiny wrapper around the Google Gemini API.
 *
 * Every AI feature in MODA uses this class, so all the "talk to Google"
 * code lives in ONE place. If the API ever changes, only this file changes.
 */
class GeminiService
{
    private const BASE_URL = 'https://generativelanguage.googleapis.com/v1beta/models/';

    /**
     * Send a prompt to Gemini and get plain text back.
     * Returns null if anything goes wrong (no key, timeout, API error),
     * so the caller can show a friendly fallback message instead of crashing.
     *
     * @param string $prompt       What we are asking (includes the user's message)
     * @param string $instructions "System instructions": the AI's role and rules
     * @param bool   $json         true = force Gemini to reply with valid JSON
     */
    public function ask(string $prompt, string $instructions = '', bool $json = false): ?string
    {
        $apiKey = config('services.gemini.api_key');
        $model  = config('services.gemini.model');

        if (empty($apiKey)) {
            Log::warning('Gemini: GEMINI_API_KEY is missing in .env');
            return null;
        }

        $body = [
            'contents' => [
                ['role' => 'user', 'parts' => [['text' => $prompt]]],
            ],
            'generationConfig' => [
                'temperature' => 0.4, // low = more focused, less "creative"
            ],
        ];

        if ($instructions !== '') {
            $body['systemInstruction'] = ['parts' => [['text' => $instructions]]];
        }

        if ($json) {
            $body['generationConfig']['responseMimeType'] = 'application/json';
        }

        try {
            $response = Http::timeout(20)
                ->withHeaders(['x-goog-api-key' => $apiKey]) // key in a header, not the URL
                ->post(self::BASE_URL . $model . ':generateContent', $body);

            if ($response->failed()) {
                Log::error('Gemini API error', [
                    'status' => $response->status(),
                    'body'   => $response->json('error.message'),
                ]);
                return null;
            }

            // The answer text lives at: candidates[0].content.parts[0].text
            return $response->json('candidates.0.content.parts.0.text');
        } catch (\Throwable $e) {
            Log::error('Gemini request failed: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Same as ask(), but decodes the JSON reply into a PHP array.
     */
    public function askJson(string $prompt, string $instructions = ''): ?array
    {
        $text = $this->ask($prompt, $instructions, json: true);

        if ($text === null) {
            return null;
        }

        $data = json_decode($text, true);

        return is_array($data) ? $data : null;
    }
}
