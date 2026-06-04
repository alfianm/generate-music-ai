<?php

namespace App\Jobs;

use App\Models\ThumbnailGeneration;
use App\Services\AI\Image\ImageProviderInterface;
use App\Services\License\LicenseLedgerService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GenerateThumbnailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public ThumbnailGeneration $thumbnailGeneration
    ) {}

    public function handle(ImageProviderInterface $provider, LicenseLedgerService $ledgerService): void
    {
        try {
            $this->thumbnailGeneration->update(['status' => 'processing']);

            $result = $provider->generate([
                'prompt' => $this->thumbnailGeneration->prompt,
                'style' => $this->thumbnailGeneration->style,
                'title' => $this->thumbnailGeneration->project->title,
                'user_id' => $this->thumbnailGeneration->project->user_id,
            ]);

            if ($result->success) {
                $this->thumbnailGeneration->update([
                    'status' => 'completed',
                    'provider' => $result->metadata['provider'] ?? 'mock',
                    'model' => $result->metadata['model'] ?? 'mock-v1',
                    'image_disk' => 'public',
                    'image_path' => $result->imagePath,
                    'image_mime' => $result->mimeType,
                    'image_size' => $result->size,
                    'provider_response' => $result->metadata,
                    'quality_score' => rand(65, 95),
                ]);

                $ledgerService->recordThumbnailGeneration($this->thumbnailGeneration);
            } else {
                $this->thumbnailGeneration->update([
                    'status' => 'failed',
                    'error_message' => $result->errorMessage,
                ]);
            }
        } catch (\Throwable $e) {
            $this->thumbnailGeneration->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);
        }
    }
}
