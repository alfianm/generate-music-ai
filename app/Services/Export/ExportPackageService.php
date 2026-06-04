<?php

namespace App\Services\Export;

use App\Models\Export;
use App\Models\Project;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class ExportPackageService
{
    public function create(Project $project): Export
    {
        $project->load(['selectedMusic', 'selectedThumbnail', 'selectedMetadata', 'licenseLedgers']);

        $export = Export::create([
            'project_id' => $project->id,
            'status' => 'processing',
        ]);

        try {
            $zipFileName = 'exports/' . $project->slug . '-' . now()->format('Ymd-His') . '.zip';
            $zipFullPath = storage_path('app/' . $zipFileName);

            $zipDir = dirname($zipFullPath);
            if (!is_dir($zipDir)) {
                mkdir($zipDir, 0755, true);
            }

            $zip = new ZipArchive();
            if ($zip->open($zipFullPath, ZipArchive::CREATE) !== true) {
                throw new \RuntimeException('Cannot create ZIP file.');
            }

            // Add audio
            if ($project->selectedMusic && $project->selectedMusic->audio_path) {
                $audioContent = Storage::disk('local')->get($project->selectedMusic->audio_path);
                $zip->addFromString('audio/final-track.mp3', $audioContent);
                $export->mp3_path = 'audio/final-track.mp3';
            }

            // Add thumbnail
            if ($project->selectedThumbnail && $project->selectedThumbnail->image_path) {
                $imageContent = Storage::disk('local')->get($project->selectedThumbnail->image_path);
                $zip->addFromString('thumbnail/thumbnail.png', $imageContent);
                $export->thumbnail_path = 'thumbnail/thumbnail.png';
            }

            // Add metadata files
            if ($project->selectedMetadata) {
                $zip->addFromString('metadata/youtube-title.txt', $project->selectedMetadata->title);
                $zip->addFromString('metadata/youtube-description.txt', $project->selectedMetadata->description ?? '');
                $zip->addFromString('metadata/youtube-tags.txt', implode(', ', $project->selectedMetadata->tags ?? []));
            }

            // Add license ledger
            $ledgerData = $project->licenseLedgers->map(function ($ledger) {
                return [
                    'asset_type' => $ledger->asset_type,
                    'provider' => $ledger->provider,
                    'model' => $ledger->model,
                    'license_type' => $ledger->license_type,
                    'commercial_use_allowed' => $ledger->commercial_use_allowed,
                    'asset_hash' => $ledger->asset_hash,
                    'generated_at' => $ledger->generated_at?->toIso8601String(),
                ];
            })->toArray();
            $zip->addFromString('license/license-ledger.json', json_encode($ledgerData, JSON_PRETTY_PRINT));

            // Add manifest
            $manifest = [
                'project' => [
                    'title' => $project->title,
                    'genre' => $project->genre,
                    'mood' => $project->mood,
                    'duration_seconds' => $project->duration_seconds,
                    'bpm' => $project->bpm,
                    'key' => $project->musical_key,
                ],
                'selected_assets' => [
                    'audio' => 'audio/final-track.mp3',
                    'thumbnail' => 'thumbnail/thumbnail.png',
                    'metadata' => 'metadata/youtube-title.txt',
                ],
                'quality' => [
                    'overall_score' => $project->latestQualityCheck?->overall_score,
                    'passed' => $project->latestQualityCheck?->passed ?? false,
                ],
                'license' => [
                    'commercial_use_allowed' => true,
                    'provider' => $project->selectedMusic?->provider ?? 'mock',
                    'model' => $project->selectedMusic?->model ?? 'mock-v1',
                ],
                'generated_at' => now()->toIso8601String(),
            ];
            $zip->addFromString('manifest.json', json_encode($manifest, JSON_PRETTY_PRINT));

            $zip->close();

            $export->update([
                'status' => 'completed',
                'zip_disk' => 'local',
                'zip_path' => $zipFileName,
                'zip_size' => filesize($zipFullPath),
                'manifest' => $manifest,
            ]);

            $project->update(['status' => Project::STATUS_EXPORTED]);

            return $export;
        } catch (\Throwable $e) {
            $export->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);
            $project->update(['status' => Project::STATUS_FAILED]);
            throw $e;
        }
    }
}
