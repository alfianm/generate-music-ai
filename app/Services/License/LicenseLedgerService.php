<?php

namespace App\Services\License;

use App\Models\LicenseLedger;
use App\Models\MusicGeneration;
use App\Models\ThumbnailGeneration;
use Illuminate\Support\Facades\Storage;

class LicenseLedgerService
{
    public function recordMusicGeneration(MusicGeneration $generation): LicenseLedger
    {
        return LicenseLedger::create([
            'project_id' => $generation->project_id,
            'music_generation_id' => $generation->id,
            'asset_type' => 'music',
            'provider' => $generation->provider,
            'model' => $generation->model,
            'prompt' => $generation->prompt,
            'negative_prompt' => $generation->negative_prompt,
            'license_type' => 'ai-generated',
            'commercial_use_allowed' => true,
            'license_snapshot' => 'AI-generated content. Usage subject to provider terms.',
            'asset_hash' => $generation->audio_path ? md5(Storage::disk('local')->get($generation->audio_path)) : null,
            'generated_at' => now(),
            'raw_metadata' => $generation->provider_response,
        ]);
    }

    public function recordThumbnailGeneration(ThumbnailGeneration $generation): LicenseLedger
    {
        return LicenseLedger::create([
            'project_id' => $generation->project_id,
            'thumbnail_generation_id' => $generation->id,
            'asset_type' => 'thumbnail',
            'provider' => $generation->provider,
            'model' => $generation->model,
            'prompt' => $generation->prompt,
            'license_type' => 'ai-generated',
            'commercial_use_allowed' => true,
            'license_snapshot' => 'AI-generated content. Usage subject to provider terms.',
            'asset_hash' => $generation->image_path ? md5(Storage::disk('local')->get($generation->image_path)) : null,
            'generated_at' => now(),
            'raw_metadata' => $generation->provider_response,
        ]);
    }
}
