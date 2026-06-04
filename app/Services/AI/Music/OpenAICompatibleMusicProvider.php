<?php

namespace App\Services\AI\Music;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Exception;

class OpenAICompatibleMusicProvider implements MusicProviderInterface
{
    public function generate(array $payload): MusicGenerationResult
    {
        try {
            $user = Auth::user();
        
            // If in background job, we might need to get user from payload
            if (!$user && isset($payload['user_id'])) {
                $user = \App\Models\User::find($payload['user_id']);
            }

            $setting = $user?->getAiSetting();

            if (!$setting || empty($setting->music_api_key) || $setting->music_provider === 'mock') {
                return (new MockMusicProvider())->generate($payload);
            }

            $apiKey = $setting->music_api_key;
            $baseUrl = $setting->music_base_url;
            $model = $setting->music_model;

            // Note: OpenAI doesn't have a native music generation endpoint yet.
            // This implementation assumes a Suno/Udio compatible wrapper or a custom endpoint
            // that follows the OpenAI-style pattern (e.g., /audio/generations or /music/generations)
            
            $isLyria = str_contains($model, 'lyria') || str_contains($model, 'yep-gpt-audio');
            $url = rtrim($baseUrl, '/') . ($isLyria ? '/chat/completions' : '/audio/generations');
            
            // Map our generic payload to the provider's expected format
            // Assuming Suno-style prompt construction
            $prompt = $payload['prompt'] ?? 'A lofi chill hip hop track';
            if (isset($payload['bpm'])) {
                $prompt .= ", {$payload['bpm']} BPM";
            }
            if (isset($payload['musical_key'])) {
                $prompt .= ", in {$payload['musical_key']}";
            }

            Log::info('Music generation request', [
                'provider' => 'openai-compatible',
                'url' => $url,
                'model' => $model,
                'is_lyria' => $isLyria
            ]);

            $body = [
                'model' => $model,
            ];

            if ($isLyria) {
                $body['messages'] = [
                    ['role' => 'user', 'content' => $prompt]
                ];
            } else {
                $body['prompt'] = $prompt;
                $body['make_instrumental'] = $payload['instrumental'] ?? true;
                $body['wait_for_model'] = true;
            }

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Accept' => 'application/json',
            ])->timeout(120)->post($url, $body);

            if ($response->failed()) {
                throw new Exception('AI Music Provider Error: ' . ($response->json('error.message') ?? $response->body()));
            }

            // Handle different possible response formats
            // For Lyria/Chat, look for a URL in the content or data
            $audioUrl = $response->json('data.0.url') ?? $response->json('url');
            
            if (!$audioUrl && $isLyria) {
                $content = $response->json('choices.0.message.content', '');
                // Try to extract URL from content if AI returns it as text
                if (preg_match('/https?:\/\/[^\s"<>]+(?:\.mp3|\.wav|\.m4a)/i', $content, $matches)) {
                    $audioUrl = $matches[0];
                }
            }

            $base64 = $response->json('data.0.b64_json');

            if (!$audioUrl && !$base64) {
                throw new Exception('Invalid response format from music provider: ' . $response->body());
            }

            $uniqueId = uniqid('track_');
            $fileName = "music-generations/{$uniqueId}.mp3";

            if ($audioUrl) {
                $audioData = file_get_contents($audioUrl);
            } else {
                $audioData = base64_decode($base64);
            }

            Storage::disk('local')->put($fileName, $audioData);
            
            $fullPath = storage_path('app/' . $fileName);
            $size = filesize($fullPath);

            return new MusicGenerationResult(
                success: true,
                audioPath: $fileName,
                mimeType: 'audio/mpeg',
                size: $size,
                metadata: array_merge($response->json() ?? [], [
                    'provider' => 'openai-compatible',
                    'model' => $model,
                    'prompt' => $prompt
                ]),
            );

        } catch (Exception $e) {
            Log::error('Music Generation Failed', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return new MusicGenerationResult(
                success: false,
                audioPath: '',
                mimeType: '',
                size: 0,
                errorMessage: $e->getMessage()
            );
        }
    }
}
