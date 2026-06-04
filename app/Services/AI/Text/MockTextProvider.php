<?php

namespace App\Services\AI\Text;

class MockTextProvider implements TextProviderInterface
{
    public function generate(array $payload): TextGenerationResult
    {
        $type = $payload['type'] ?? 'brief';

        $text = match ($type) {
            'brief' => $this->generateBrief($payload),
            'metadata' => $this->generateMetadata($payload),
            default => 'Generated text content.',
        };

        return new TextGenerationResult(
            success: true,
            text: $text,
            metadata: [
                'provider' => 'mock',
                'model' => 'mock-v1',
                'type' => $type,
            ],
        );
    }

    protected function generateBrief(array $payload): string
    {
        $genre = $payload['genre'] ?? 'lofi';
        $mood = $payload['mood'] ?? 'calm';
        $bpm = $payload['bpm'] ?? 76;
        $key = $payload['musical_key'] ?? 'D minor';
        $duration = $payload['duration_seconds'] ?? 120;
        $instruments = $payload['instruments'] ?? ['piano', 'bass', 'drums'];

        $instrumentList = is_array($instruments) ? implode(', ', $instruments) : $instruments;
        $minutes = intval($duration / 60);
        $seconds = $duration % 60;
        $durationText = $seconds > 0 ? "{$minutes} minutes {$seconds} seconds" : "{$minutes} minutes";

        return "Create an original instrumental {$genre} track.\n\n" .
            "Mood:\n{$mood}, atmospheric, immersive.\n\n" .
            "Tempo:\n{$bpm} BPM.\n\n" .
            "Key:\n{$key}.\n\n" .
            "Duration:\nAround {$durationText}.\n\n" .
            "Instrumentation:\n{$instrumentList}.\n\n" .
            "Structure:\n8-bar intro, 32-bar main groove, 16-bar melodic variation, 8-bar outro.\n\n" .
            "Mix Direction:\nWarm, soft high-end, no harsh cymbals, no vocals.\n\n" .
            "Avoid:\nFamous artist imitation, recognizable melodies, copyrighted song references, excessive repetition.";
    }

    protected function generateMetadata(array $payload): string
    {
        $title = $payload['title'] ?? 'Untitled Track';
        $genre = $payload['genre'] ?? 'lofi';
        $mood = $payload['mood'] ?? 'calm';

        return json_encode([
            'title' => "{$title} — {$mood} {$genre} beats for deep focus",
            'description' => "A calm instrumental {$genre} track designed for coding, studying, and deep focus.\n\nMood:\n{$mood}, warm atmosphere.\n\nBest for:\n- Coding\n- Studying\n- Reading\n- Deep work\n- Relaxing\n\nThis track was created as an original AI-assisted composition and reviewed before publishing.\n\nDo not reupload without permission.",
            'tags' => [$genre, 'study music', 'coding music', 'focus music', $mood, 'instrumental'],
            'hashtags' => ["#{$genre}", '#studymusic', '#codingmusic', '#focusmusic'],
        ]);
    }
}
