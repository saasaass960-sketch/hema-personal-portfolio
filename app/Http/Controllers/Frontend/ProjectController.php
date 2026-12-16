<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Project;

class ProjectController extends Controller
{
    public function show(Project $project)
    {
        abort_unless($project->is_visible, 404);

        $project->load(['technologies', 'images']);

        return view('frontend.projects.show', compact('project'));
    }
}
