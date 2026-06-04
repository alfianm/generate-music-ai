<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Services\Quality\QualityCheckService;
use Illuminate\Http\Request;

class QualityCheckController extends Controller
{
    public function store(Request $request, Project $project, QualityCheckService $service)
    {
        $this->authorize('update', $project);

        $checklist = $request->input('checklist', []);

        // Convert checkbox values to boolean
        $checklistBool = [];
        $checklistItems = [
            'listened_track',
            'not_famous_song',
            'no_artist_reference',
            'no_vocal_clone',
            'no_copyrighted_thumbnail',
            'no_misleading_metadata',
            'understood_review_needed',
        ];

        foreach ($checklistItems as $item) {
            $checklistBool[$item] = isset($checklist[$item]) && $checklist[$item] == '1';
        }

        $qualityCheck = $service->run($project, $checklistBool);

        if ($qualityCheck->passed) {
            return back()->with('success', 'Quality gate passed! You can now export your project.');
        }

        return back()->with('warning', 'Quality gate not passed yet. Please review the warnings and complete the checklist.');
    }
}
