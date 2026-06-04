<?php

namespace App\Http\Controllers;

use App\Jobs\GenerateThumbnailJob;
use App\Models\Project;
use App\Models\ThumbnailGeneration;
use Illuminate\Http\Request;

class ThumbnailGenerationController extends Controller
{
    public function generatePrompt(Request $request, Project $project, TextProviderInterface $textProvider)
    {
        $this->authorize('update', $project);

        $result = $textProvider->generate([
            'type' => 'thumbnail_prompt',
            'title' => $project->title,
            'genre' => $project->genre,
            'mood' => $project->mood,
            'user_instruction' => $request->instruction,
        ]);

        if ($result->success) {
            return response()->json([
                'success' => true,
                'prompt' => $result->text
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $result->errorMessage
        ], 500);
    }

    public function store(Request $request, Project $project)
    {
        $this->authorize('update', $project);

        $project->update(['status' => Project::STATUS_GENERATING_THUMBNAIL]);

        $prompt = "Create a YouTube thumbnail for a {$project->genre} music video.\n\n" .
            "Mood: {$project->mood}.\n" .
            "Title: {$project->title}.\n" .
            "Style: Polished digital illustration, cinematic lighting.\n" .
            "Format: 16:9 YouTube thumbnail.\n" .
            "Avoid: Real celebrity faces, copyrighted characters, text artifacts.";

        $variationCount = config('moodtrack.default_thumbnail_variation_count', 3);

        for ($i = 0; $i < $variationCount; $i++) {
            $generation = ThumbnailGeneration::create([
                'project_id' => $project->id,
                'prompt' => $prompt,
                'style' => $request->input('style', 'default'),
                'status' => 'pending',
            ]);

            GenerateThumbnailJob::dispatch($generation);
        }

        return back()->with('success', "{$variationCount} thumbnails are being generated!");
    }

    public function select(Project $project, ThumbnailGeneration $thumbnailGeneration)
    {
        $this->authorize('update', $project);

        $project->thumbnailGenerations()->update(['is_selected' => false]);
        $thumbnailGeneration->update(['is_selected' => true]);

        $project->update(['status' => Project::STATUS_THUMBNAIL_READY]);

        return back()->with('success', 'Thumbnail selected!');
    }

    public function destroy(Project $project, ThumbnailGeneration $thumbnailGeneration)
    {
        $this->authorize('update', $project);

        if ($thumbnailGeneration->is_selected) {
            return back()->with('error', 'Cannot delete selected thumbnail.');
        }

        if ($thumbnailGeneration->image_path) {
            \Illuminate\Support\Facades\Storage::disk($thumbnailGeneration->image_disk ?? 'public')->delete($thumbnailGeneration->image_path);
        }

        $thumbnailGeneration->delete();

        return back()->with('success', 'Thumbnail deleted successfully.');
    }
}
