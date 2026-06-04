<?php

namespace App\Services\AI\Music;

use Illuminate\Support\Facades\Storage;

class MockMusicProvider implements MusicProviderInterface
{
    public function generate(array $payload): MusicGenerationResult
    {
        $samplePath = 'mock/audio/sample-lofi.mp3';

        if (!Storage::disk('local')->exists($samplePath)) {
            // Create a minimal valid MP3 file (silence) for testing
            $mockDir = storage_path('app/mock/audio');
            if (!is_dir($mockDir)) {
                mkdir($mockDir, 0755, true);
            }

            // Generate a simple silent WAV-like placeholder
            $filePath = $mockDir . '/sample-lofi.mp3';
            $silence = str_repeat("\x00", 8192);
            // Minimal MP3 frame header + silence
            $header = "\xFF\xFB\x90\x00";
            file_put_contents($filePath, $header . $silence);
        }

        $fullPath = storage_path('app/' . $samplePath);
        $size = filesize($fullPath);

        // Copy to a unique path for this generation
        $generatedPath = 'music-generations/' . uniqid('track_') . '.mp3';
        Storage::disk('local')->copy($samplePath, $generatedPath);

        return new MusicGenerationResult(
            success: true,
            audioPath: $generatedPath,
            mimeType: 'audio/mpeg',
            size: $size,
            metadata: [
                'provider' => 'mock',
                'model' => 'mock-v1',
                'duration_seconds' => $payload['duration_seconds'] ?? 120,
                'bpm' => $payload['bpm'] ?? 76,
                'musical_key' => $payload['musical_key'] ?? 'D minor',
            ],
        );
    }
}
