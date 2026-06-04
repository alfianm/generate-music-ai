<?php

namespace App\Services\AI\Image;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class OpenAICompatibleImageProvider implements ImageProviderInterface
{
    public function generate(array $payload): ImageGenerationResult
    {
        $user = Auth::user();
        
        // If in background job, we might need to get user from payload
        if (!$user && isset($payload['user_id'])) {
            $user = \App\Models\User::find($payload['user_id']);
        }

        $setting = $user?->getAiSetting();

        if (!$setting || empty($setting->image_api_key) || $setting->image_provider === 'mock') {
            return (new MockImageProvider())->generate($payload);
        }

        try {
            $prompt = $this->buildPrompt($payload);

            $headers = [
                'Content-Type' => 'application/json',
                'Authorization' => 'Bearer ' . $setting->image_api_key,
            ];

            $body = [
                'model' => $setting->image_model ?? 'canva-image',
                'prompt' => $prompt,
                'n' => 1,
                'size' => '1024x1024',
                'response_format' => 'url', // Most proxies prefer URL
            ];

            $response = Http::withHeaders($headers)
                ->timeout(120)
                ->post(rtrim($setting->image_base_url, '/') . '/images/generations', $body);

            \Illuminate\Support\Facades\Log::info('Image Generation Response', [
                'status' => $response->status(),
                'body' => $response->json(),
            ]);

            if ($response->successful()) {
                // Try B64 format first
                $imageData = $response->json('data.0.b64_json');
                if ($imageData) {
                    $generatedPath = 'thumbnail-generations/' . uniqid('thumb_') . '.png';
                    $decodedImage = base64_decode($imageData);
                    Storage::disk('public')->put($generatedPath, $decodedImage);

                    return new ImageGenerationResult(
                        success: true,
                        imagePath: $generatedPath,
                        mimeType: 'image/png',
                        size: strlen($decodedImage),
                        metadata: [
                            'provider' => $setting->image_provider,
                            'model' => $setting->image_model,
                            'revised_prompt' => $response->json('data.0.revised_prompt', ''),
                        ],
                    );
                }

                // Try URL format
                $imageUrl = $response->json('data.0.url');
                if ($imageUrl) {
                    $imageContent = Http::timeout(60)->get($imageUrl)->body();
                    if ($imageContent) {
                        $generatedPath = 'thumbnail-generations/' . uniqid('thumb_') . '.png';
                        Storage::disk('public')->put($generatedPath, $imageContent);

                        return new ImageGenerationResult(
                            success: true,
                            imagePath: $generatedPath,
                            mimeType: 'image/png',
                            size: strlen($imageContent),
                            metadata: [
                                'provider' => $setting->image_provider,
                                'model' => $setting->image_model,
                            ],
                        );
                    }
                }
            }

            // Extract error message from JSON if available
            $errorMessage = $response->json('error.message') 
                ?? $response->json('message') 
                ?? ('API Error: HTTP ' . $response->status());

            return new ImageGenerationResult(
                success: false,
                imagePath: '',
                mimeType: '',
                size: 0,
                metadata: ['error' => $response->body()],
                errorMessage: $errorMessage,
            );
        } catch (\Throwable $e) {
            return new ImageGenerationResult(
                success: false,
                imagePath: '',
                mimeType: '',
                size: 0,
                metadata: ['error' => $e->getMessage()],
                errorMessage: $e->getMessage(),
            );
        }
    }

    protected function generateStability($setting, string $prompt): ImageGenerationResult
    {
        $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $setting->image_api_key,
                'Accept' => 'application/json',
            ])
            ->timeout(120)
            ->post(rtrim($setting->image_base_url, '/') . '/generation/' . ($setting->image_model ?? 'stable-diffusion-xl-1024-v1-0') . '/text-to-image', [
                'text_prompts' => [['text' => $prompt, 'weight' => 1]],
                'cfg_scale' => 7,
                'width' => 1344,
                'height' => 768,
                'samples' => 1,
                'steps' => 30,
            ]);

        if ($response->successful()) {
            $imageData = $response->json('artifacts.0.base64');
            if ($imageData) {
                $generatedPath = 'thumbnail-generations/' . uniqid('thumb_') . '.png';
                $decodedImage = base64_decode($imageData);
                Storage::disk('public')->put($generatedPath, $decodedImage);

                return new ImageGenerationResult(
                    success: true,
                    imagePath: $generatedPath,
                    mimeType: 'image/png',
                    size: strlen($decodedImage),
                    metadata: ['provider' => 'stability', 'model' => $setting->image_model],
                );
            }
        }

        return new ImageGenerationResult(
            success: false, imagePath: '', mimeType: '', size: 0,
            metadata: ['error' => $response->body()],
            errorMessage: 'Stability API Error: HTTP ' . $response->status(),
        );
    }

    protected function buildPrompt(array $payload): string
    {
        $title = $payload['title'] ?? 'Music';
        $style = $payload['style'] ?? 'cinematic';
        $prompt = $payload['prompt'] ?? '';

        if ($prompt) {
            return $prompt . "\n\nStyle: Professional YouTube music thumbnail. No text overlays. 16:9 aspect ratio.";
        }

        return "Create a visually stunning YouTube thumbnail for a music track titled \"{$title}\".\n\n" .
            "Style: {$style}, polished digital illustration, cinematic lighting, vibrant colors.\n" .
            "Format: Wide 16:9 YouTube thumbnail.\n" .
            "The image should evoke the mood of the music.\n" .
            "IMPORTANT: No text, no words, no letters in the image. No real celebrity faces. No copyrighted characters.";
    }
}
