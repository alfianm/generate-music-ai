<?php

namespace App\Services\Project;

use App\Models\Project;
use App\Services\AI\Text\TextProviderInterface;

class ProjectBriefService
{
    public function __construct(
        protected TextProviderInterface $textProvider
    ) {}

    public function generate(Project $project): string
    {
        $result = $this->textProvider->generate([
            'type' => 'brief',
            'genre' => $project->genre,
            'mood' => $project->mood,
            'bpm' => $project->bpm,
            'musical_key' => $project->musical_key,
            'duration_seconds' => $project->duration_seconds,
            'instruments' => $project->instruments,
            'use_case' => $project->use_case,
            'negative_prompt' => $project->negative_prompt,
        ]);

        if ($result->success) {
            $project->update([
                'creative_brief' => $result->text,
                'status' => Project::STATUS_BRIEF_READY,
            ]);
            return $result->text;
        }

        throw new \RuntimeException('Failed to generate creative brief: ' . $result->errorMessage);
    }
}
