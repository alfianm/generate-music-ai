<?php

namespace App\Http\Controllers;

use App\Models\MusicGeneration;
use App\Models\Project;
use App\Services\AI\Text\TextProviderInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MusicGenerationController extends Controller
{
    /**
     * Generate a high-quality music prompt based on the creative brief
     */
    public function generatePrompt(Request $request, Project $project, TextProviderInterface $textProvider)
    {
        $this->authorize('update', $project);

        if (!$project->creative_brief) {
            return back()->with('error', 'Please generate the creative brief first.');
        }

        $result = $textProvider->generate([
            'type' => 'music_prompt',
            'brief' => $project->creative_brief,
            'genre' => $project->genre,
            'mood' => $project->mood,
            'user_instruction' => $request->instruction,
        ]);

        if ($result->success) {
            $generation = MusicGeneration::create([
                'project_id' => $project->id,
                'prompt' => $result->text,
                'status' => 'prompt_ready',
                'duration_seconds' => $project->duration_seconds,
                'bpm' => $project->bpm,
                'musical_key' => $project->musical_key,
            ]);

            return back()->with('success', 'Music prompt generated! You can copy it and use it in your favorite Music AI.');
        }

        return back()->with('error', 'Failed to generate music prompt: ' . $result->errorMessage);
    }

    /**
     * Generate actual audio using the AI Music Provider
     */
    public function generateAudio(Project $project, \App\Services\AI\Music\MusicProviderInterface $musicProvider)
    {
        $this->authorize('update', $project);

        if (!$project->creative_brief) {
            return back()->with('error', 'Please generate the creative brief first.');
        }

        $result = $musicProvider->generate([
            'prompt' => $project->creative_brief,
            'genre' => $project->genre,
            'mood' => $project->mood,
            'bpm' => $project->bpm,
            'musical_key' => $project->musical_key,
            'instrumental' => true,
        ]);

        if ($result->success) {
            $generation = MusicGeneration::create([
                'project_id' => $project->id,
                'prompt' => $project->creative_brief,
                'status' => 'ready',
                'audio_path' => $result->audioPath,
                'audio_disk' => 'local',
                'audio_mime' => $result->mimeType,
                'audio_size' => $result->size,
                'is_selected' => true,
            ]);

            // Deselect others
            $project->musicGenerations()->where('id', '!=', $generation->id)->update(['is_selected' => false]);
            $project->update(['status' => Project::STATUS_MUSIC_READY]);

            return back()->with('success', 'Music generated successfully by AI!');
        }

        return back()->with('error', 'Music generation failed: ' . $result->errorMessage);
    }

    /**
     * Upload a manually generated music file
     */
    public function upload(Request $request, Project $project)
    {
        $this->authorize('update', $project);

        $request->validate([
            'audio_file' => ['required', 'file', 'mimes:mp3,wav,m4a', 'max:20480'], // 20MB max
            'music_generation_id' => ['nullable', 'exists:music_generations,id'],
        ]);

        $file = $request->file('audio_file');
        $fileName = 'music-uploads/' . uniqid() . '.' . $file->getClientOriginalExtension();
        
        Storage::disk('public')->put($fileName, file_get_contents($file));

        if ($request->music_generation_id) {
            $generation = MusicGeneration::find($request->music_generation_id);
            $generation->update([
                'audio_path' => $fileName,
                'audio_disk' => 'public',
                'audio_mime' => $file->getMimeType(),
                'audio_size' => $file->getSize(),
                'status' => 'ready',
                'is_selected' => true,
            ]);
        } else {
            $generation = MusicGeneration::create([
                'project_id' => $project->id,
                'prompt' => 'Manual upload',
                'audio_path' => $fileName,
                'audio_disk' => 'public',
                'audio_mime' => $file->getMimeType(),
                'audio_size' => $file->getSize(),
                'status' => 'ready',
                'is_selected' => true,
            ]);
        }

        // Select this one and deselect others
        $project->musicGenerations()->where('id', '!=', $generation->id)->update(['is_selected' => false]);
        
        $project->update(['status' => Project::STATUS_MUSIC_READY]);

        return back()->with('success', 'Music file uploaded successfully!');
    }

    public function select(Project $project, MusicGeneration $musicGeneration)
    {
        $this->authorize('update', $project);

        $project->musicGenerations()->update(['is_selected' => false]);
        $musicGeneration->update(['is_selected' => true, 'status' => 'selected']);
        $project->update(['status' => Project::STATUS_MUSIC_READY]);

        return back()->with('success', 'Music track selected!');
    }
}
