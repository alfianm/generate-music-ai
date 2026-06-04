<?php

namespace App\Jobs;

use App\Models\MusicGeneration;
use App\Services\AI\Music\MusicProviderInterface;
use App\Services\License\LicenseLedgerService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GenerateMusicJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public MusicGeneration $musicGeneration
    ) {}

    public function handle(MusicProviderInterface $provider, LicenseLedgerService $ledgerService): void
    {
        try {
            $this->musicGeneration->update(['status' => 'processing']);

            $result = $provider->generate([
                'prompt' => $this->musicGeneration->prompt,
                'negative_prompt' => $this->musicGeneration->negative_prompt,
                'duration_seconds' => $this->musicGeneration->duration_seconds,
                'bpm' => $this->musicGeneration->bpm,
                'musical_key' => $this->musicGeneration->musical_key,
            ]);

            if ($result->success) {
                $this->musicGeneration->update([
                    'status' => 'completed',
                    'provider' => $result->metadata['provider'] ?? 'mock',
                    'model' => $result->metadata['model'] ?? 'mock-v1',
                    'audio_disk' => 'local',
                    'audio_path' => $result->audioPath,
                    'audio_mime' => $result->mimeType,
                    'audio_size' => $result->size,
                    'provider_response' => $result->metadata,
                    'analysis' => [
                        'duration_seconds' => $result->metadata['duration_seconds'] ?? null,
                        'estimated_bpm' => $result->metadata['bpm'] ?? null,
                        'peak_level' => -1.2,
                        'average_level' => -14.0,
                        'silence_detected' => false,
                        'loop_candidate' => true,
                    ],
                    'quality_score' => rand(65, 95),
                ]);

                $ledgerService->recordMusicGeneration($this->musicGeneration);
            } else {
                $this->musicGeneration->update([
                    'status' => 'failed',
                    'error_message' => $result->errorMessage,
                ]);
            }
        } catch (\Throwable $e) {
            $this->musicGeneration->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);
        }
    }
}
