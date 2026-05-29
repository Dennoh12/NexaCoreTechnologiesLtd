<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Project;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = auth()->user()->projects()
            ->with(['milestones'])
            ->latest()
            ->paginate(10);

        return view('client.projects.index', compact('projects'));
    }

    public function show(Project $project)
    {
        abort_unless($project->client_id === auth()->id(), 403);

        $project->load(['milestones', 'activities.creator', 'documents', 'invoices']);

        return view('client.projects.show', compact('project'));
    }
}
