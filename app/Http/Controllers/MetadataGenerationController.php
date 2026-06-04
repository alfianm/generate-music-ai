<?php

namespace App\Http\Controllers;

use App\Models\MetadataGeneration;
use App\Models\Project;
use App\Services\AI\Text\TextProviderInterface;
use Illuminate\Http\Request;

class MetadataGenerationController extends Controller
{
    public function store(Request $request, Project $project, TextProviderInterface $textProvider)
    {
        $this->authorize('update', $project);

        $result = $textProvider->generate([
            'type' => 'metadata',
            'title' => $project->title,
            'genre' => $project->genre,
            'mood' => $project->mood,
        ]);

        if ($result->success) {
            // Clean the JSON string (AI sometimes wraps it in ```json)
            $jsonText = $result->text;
            if (preg_match('/```json\s*(.*?)\s*```/s', $jsonText, $matches)) {
                $jsonText = $matches[1];
            } elseif (preg_match('/```\s*(.*?)\s*```/s', $jsonText, $matches)) {
                $jsonText = $matches[1];
            }
            
            $metadata = json_decode(trim($jsonText), true);

            if (!$metadata) {
                return back()->with('error', 'Failed to parse metadata JSON. AI Response: ' . substr($result->text, 0, 100) . '...');
            }

            // Check forbidden metadata terms
            $forbiddenTerms = config('ai_safety.forbidden_metadata_terms', []);
            $warnings = [];
            $text = ($metadata['title'] ?? '') . ' ' . ($metadata['description'] ?? '');
            foreach ($forbiddenTerms as $term) {
                if (stripos($text, $term) !== false) {
                    $warnings[] = "Metadata contains potentially problematic term: \"{$term}\"";
                }
            }

            $generation = MetadataGeneration::create([
                'project_id' => $project->id,
                'title' => $metadata['title'] ?? $project->title,
                'description' => $metadata['description'] ?? '',
                'tags' => $metadata['tags'] ?? [],
                'hashtags' => $metadata['hashtags'] ?? [],
                'status' => 'draft',
                'warnings' => $warnings,
                'metadata_score' => empty($warnings) ? rand(75, 95) : rand(50, 70),
            ]);

            $project->update(['status' => Project::STATUS_METADATA_READY]);

            return back()->with('success', 'Metadata generated successfully!');
        }

        return back()->with('error', 'Metadata generation failed: ' . $result->errorMessage);
    }

    public function select(Project $project, MetadataGeneration $metadataGeneration)
    {
        $this->authorize('update', $project);

        $project->metadataGenerations()->update(['is_selected' => false]);
        $metadataGeneration->update(['is_selected' => true]);

        return back()->with('success', 'Metadata selected!');
    }

    public function update(Request $request, Project $project, MetadataGeneration $metadataGeneration)
    {
        $this->authorize('update', $project);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:5000'],
            'tags' => ['nullable', 'string'],
        ]);

        if (!empty($validated['tags'])) {
            $validated['tags'] = array_map('trim', explode(',', $validated['tags']));
        }

        $metadataGeneration->update($validated);

        return back()->with('success', 'Metadata updated successfully!');
    }
}
