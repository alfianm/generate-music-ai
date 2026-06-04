<?php

namespace App\Services\AI\Text;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class OpenAICompatibleTextProvider implements TextProviderInterface
{
    public function generate(array $payload): TextGenerationResult
    {
        $user = Auth::user();
        
        // If in background job, we might need to get user from payload
        if (!$user && isset($payload['user_id'])) {
            $user = \App\Models\User::find($payload['user_id']);
        }

        $setting = $user?->getAiSetting();

        if (!$setting || empty($setting->text_api_key)) {
            // Fallback to mock
            return (new MockTextProvider())->generate($payload);
        }

        $type = $payload['type'] ?? 'brief';
        $systemPrompt = $this->buildSystemPrompt($type);
        $userPrompt = $this->buildUserPrompt($type, $payload);

        try {
            $headers = [
                'Content-Type' => 'application/json',
                'Authorization' => 'Bearer ' . $setting->text_api_key,
            ];

            $body = [
                'model' => $setting->text_model,
                'messages' => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user', 'content' => $userPrompt],
                ],
                'temperature' => 0.7,
                'max_tokens' => 2000,
            ];

            // For metadata, request JSON response
            if ($type === 'metadata') {
                $body['response_format'] = ['type' => 'json_object'];
            }

            $response = Http::withHeaders($headers)
                ->timeout(120)
                ->post(rtrim($setting->text_base_url, '/') . '/chat/completions', $body);

            if ($response->successful()) {
                $text = $response->json('choices.0.message.content', '');

                return new TextGenerationResult(
                    success: true,
                    text: $text,
                    metadata: [
                        'provider' => $setting->text_provider,
                        'model' => $setting->text_model,
                        'type' => $type,
                        'usage' => $response->json('usage', []),
                    ],
                );
            }

            return new TextGenerationResult(
                success: false,
                text: '',
                metadata: ['error' => $response->body()],
                errorMessage: 'API Error: HTTP ' . $response->status() . ' - ' . $response->body(),
            );
        } catch (\Throwable $e) {
            return new TextGenerationResult(
                success: false,
                text: '',
                metadata: ['error' => $e->getMessage()],
                errorMessage: $e->getMessage(),
            );
        }
    }

    protected function buildSystemPrompt(string $type): string
    {
        return match ($type) {
            'brief' => "You are a professional music producer assistant. Create a detailed, creative brief for AI music generation. The brief should include specific musical direction: mood, tempo, structure, instrumentation, mix direction, and things to avoid. Be specific and technical. Output only the brief text, no additional commentary. Write in English.",

            'metadata' => 'You are a YouTube SEO specialist. Generate optimized YouTube metadata for a music video. Output a JSON object with these keys: "title" (max 100 chars, engaging), "description" (detailed 500-1000 chars with timestamps, mood, and use cases), "tags" (array of 10-15 relevant SEO tags), "hashtags" (array of 3-5 hashtags). Do NOT use copyrighted artist names or misleading clickbait.',

            'music_prompt' => 'You are an expert at prompt engineering for AI Music models like Suno, Udio, and Stable Audio. Transform a creative music brief into a concise, high-impact prompt (max 200 words). Focus on genre, mood, instruments, and style tags. Output ONLY the prompt string. Use English.',

            default => 'You are a helpful assistant for music production.',
        };
    }

    protected function buildUserPrompt(string $type, array $payload): string
    {
        return match ($type) {
            'brief' => $this->buildBriefPrompt($payload),
            'metadata' => $this->buildMetadataPrompt($payload),
            'music_prompt' => "Convert this music brief into a high-quality prompt for AI generation:\n\n" . ($payload['brief'] ?? '') . "\n\nTarget Genre: " . ($payload['genre'] ?? '') . "\nTarget Mood: " . ($payload['mood'] ?? '') . "\n\nSpecific User Instructions: " . ($payload['user_instruction'] ?? 'No specific instructions, use your best judgment.'),
            default => $payload['prompt'] ?? 'Generate content.',
        };
    }

    protected function buildBriefPrompt(array $payload): string
    {
        $genre = $payload['genre'] ?? 'lofi';
        $mood = $payload['mood'] ?? 'calm';
        $bpm = $payload['bpm'] ?? 76;
        $key = $payload['musical_key'] ?? 'D minor';
        $duration = $payload['duration_seconds'] ?? 120;
        $instruments = $payload['instruments'] ?? [];
        $useCase = $payload['use_case'] ?? 'background music';
        $negative = $payload['negative_prompt'] ?? '';

        $instrumentList = is_array($instruments) ? implode(', ', $instruments) : $instruments;
        $minutes = intval($duration / 60);
        $seconds = $duration % 60;

        $prompt = "Create a production brief for an original {$genre} instrumental track.\n\n";
        $prompt .= "Specifications:\n";
        $prompt .= "- Mood: {$mood}\n";
        $prompt .= "- Tempo: {$bpm} BPM\n";
        $prompt .= "- Key: {$key}\n";
        $prompt .= "- Duration: {$minutes}m {$seconds}s\n";
        $prompt .= "- Use case: {$useCase}\n";

        if ($instrumentList) {
            $prompt .= "- Instruments: {$instrumentList}\n";
        }

        if ($negative) {
            $prompt .= "\nThings to avoid: {$negative}\n";
        }

        $prompt .= "\nIMPORTANT: Do NOT reference any real artists, songs, or copyrighted works. Describe musical characteristics only.";

        return $prompt;
    }

    protected function buildMetadataPrompt(array $payload): string
    {
        $title = $payload['title'] ?? 'Untitled';
        $genre = $payload['genre'] ?? 'lofi';
        $mood = $payload['mood'] ?? 'calm';

        return "Generate YouTube metadata for this track:\n\n" .
            "Title: {$title}\n" .
            "Genre: {$genre}\n" .
            "Mood: {$mood}\n\n" .
            "Requirements:\n" .
            "- Title should be catchy but not clickbait\n" .
            "- Description should mention the mood, use cases (study, coding, sleep, etc)\n" .
            "- Tags should be SEO-optimized for YouTube discovery\n" .
            "- Do NOT mention any real artist names\n" .
            "- Output valid JSON only";
    }
}
