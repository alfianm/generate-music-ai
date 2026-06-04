<?php

namespace App\Services\Quality;

use App\Models\Project;
use App\Models\QualityCheck;

class QualityCheckService
{
    public function run(Project $project, array $checklist = []): QualityCheck
    {
        $selectedMusic = $project->selectedMusic;
        $selectedThumbnail = $project->selectedThumbnail;
        $selectedMetadata = $project->selectedMetadata;

        // Generate mock scores for MVP
        $originality = rand(60, 95) + rand(0, 99) / 100;
        $repetition = rand(5, 40) + rand(0, 99) / 100;
        $audioArtifact = rand(5, 30) + rand(0, 99) / 100;
        $dynamicRange = rand(50, 90) + rand(0, 99) / 100;
        $loopSmoothness = rand(60, 95) + rand(0, 99) / 100;
        $thumbnailUniqueness = rand(60, 95) + rand(0, 99) / 100;
        $metadataSpam = rand(5, 30) + rand(0, 99) / 100;

        // Overall score formula from PRD
        $overall = ($originality * 0.25) +
            ((100 - $repetition) * 0.15) +
            ((100 - $audioArtifact) * 0.20) +
            ($dynamicRange * 0.10) +
            ($loopSmoothness * 0.10) +
            ($thumbnailUniqueness * 0.10) +
            ((100 - $metadataSpam) * 0.10);

        $warnings = [];
        if ($overall < 70) {
            $warnings[] = 'Overall quality score is below the minimum threshold.';
        }
        if ($repetition > 60) {
            $warnings[] = 'High repetition detected in the music.';
        }
        if ($metadataSpam > 50) {
            $warnings[] = 'Metadata may contain spam-like content.';
        }

        $recommendations = [];
        if ($originality < 70) {
            $recommendations[] = 'Consider adjusting the prompt for more originality.';
        }
        if ($dynamicRange < 60) {
            $recommendations[] = 'The track may benefit from more dynamic variation.';
        }

        $allChecklistCompleted = !empty($checklist) && !in_array(false, $checklist, true);
        $passed = $overall >= config('moodtrack.min_quality_score_to_export')
            && $selectedMusic !== null
            && $selectedThumbnail !== null
            && $selectedMetadata !== null
            && $allChecklistCompleted;

        $qualityCheck = QualityCheck::create([
            'project_id' => $project->id,
            'music_generation_id' => $selectedMusic?->id,
            'thumbnail_generation_id' => $selectedThumbnail?->id,
            'metadata_generation_id' => $selectedMetadata?->id,
            'overall_score' => round($overall, 2),
            'originality_score' => round($originality, 2),
            'repetition_score' => round($repetition, 2),
            'audio_artifact_score' => round($audioArtifact, 2),
            'dynamic_range_score' => round($dynamicRange, 2),
            'loop_smoothness_score' => round($loopSmoothness, 2),
            'thumbnail_uniqueness_score' => round($thumbnailUniqueness, 2),
            'metadata_spam_score' => round($metadataSpam, 2),
            'checklist' => $checklist,
            'warnings' => $warnings,
            'recommendations' => $recommendations,
            'passed' => $passed,
        ]);

        if ($passed) {
            $project->update(['status' => Project::STATUS_READY_TO_EXPORT]);
        } else {
            $project->update(['status' => Project::STATUS_REVIEW_REQUIRED]);
        }

        return $qualityCheck;
    }
}
