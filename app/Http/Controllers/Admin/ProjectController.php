<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Project;
use App\Models\ProjectActivity;
use App\Models\ProjectMilestone;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Project::with('client');

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('client_id')) {
            $query->where('client_id', $request->client_id);
        }

        $projects = $query->latest()->paginate(15);
        $clients  = User::where('role', 'client')->pluck('name', 'id');

        return view('admin.projects.index', compact('projects', 'clients'));
    }

    public function create()
    {
        $clients  = User::where('role', 'client')->get();
        $services = \App\Models\Service::where('is_active', true)->orderBy('order')->get();
        return view('admin.projects.create', compact('clients', 'services'));
    }

    public function store(Request $request, NotificationService $notifications)
    {
        $validated = $request->validate([
            'client_id'    => 'required|exists:users,id',
            'title'        => 'required|string|max:255',
            'service_type' => 'required|string|max:100',
            'description'  => 'nullable|string',
            'status'       => 'required|in:pending,in_progress,review,completed,on_hold,cancelled',
            'progress'     => 'required|integer|min:0|max:100',
            'start_date'   => 'nullable|date',
            'deadline'     => 'nullable|date',
        ]);

        $project = Project::create($validated);

        // Default milestones
        $milestones = ['Requirements', 'Design', 'Development', 'Testing', 'Delivery'];
        foreach ($milestones as $i => $title) {
            $project->milestones()->create(['title' => $title, 'order' => $i + 1]);
        }

        $notifications->notifyProjectCreated($project->client_id, $project->title, $project->id);

        return redirect()->route('admin.projects.show', $project)->with('success', 'Project created successfully.');
    }

    public function show(Project $project)
    {
        $project->load(['client', 'milestones', 'activities.creator', 'documents', 'invoices']);
        return view('admin.projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        $clients  = User::where('role', 'client')->get();
        $services = \App\Models\Service::where('is_active', true)->orderBy('order')->get();
        return view('admin.projects.edit', compact('project', 'clients', 'services'));
    }

    public function update(Request $request, Project $project, NotificationService $notifications)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'service_type' => 'required|string|max:100',
            'description'  => 'nullable|string',
            'status'       => 'required|in:pending,in_progress,review,completed,on_hold,cancelled',
            'progress'     => 'required|integer|min:0|max:100',
            'start_date'   => 'nullable|date',
            'deadline'     => 'nullable|date',
        ]);

        $project->update($validated);
        $notifications->notifyProjectUpdated($project->client_id, $project->title, $project->id);

        return back()->with('success', 'Project updated.');
    }

    public function destroy(Project $project)
    {
        $project->delete();
        return redirect()->route('admin.projects.index')->with('success', 'Project deleted.');
    }

    public function addMilestone(Request $request, Project $project)
    {
        $request->validate([
            'title'    => 'required|string|max:255',
            'due_date' => 'nullable|date',
        ]);
        $order = $project->milestones()->max('order') + 1;
        $project->milestones()->create([
            'title'    => $request->title,
            'due_date' => $request->due_date,
            'order'    => $order,
        ]);
        return back()->with('success', 'Milestone added.');
    }

    public function updateMilestone(Request $request, Project $project, ProjectMilestone $milestone)
    {
        $milestone->update(['is_completed' => !$milestone->is_completed]);
        return back()->with('success', 'Milestone updated.');
    }

    public function deleteMilestone(Project $project, ProjectMilestone $milestone)
    {
        $milestone->delete();
        return back()->with('success', 'Milestone deleted.');
    }

    public function addActivity(Request $request, Project $project)
    {
        $request->validate(['description' => 'required|string|max:500']);
        $project->activities()->create([
            'description' => $request->description,
            'created_by'  => auth()->id(),
        ]);
        return back()->with('success', 'Activity logged.');
    }

    public function uploadFile(Request $request, Project $project)
    {
        $request->validate(['file' => 'required|file|max:10240|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,png,jpg,jpeg,zip']);
        $file = $request->file('file');
        $path = $file->store('projects/' . $project->id, 'local');

        Document::create([
            'user_id'    => $project->client_id,
            'project_id' => $project->id,
            'name'       => $file->getClientOriginalName(),
            'file_path'  => $path,
            'file_type'  => $file->getClientOriginalExtension(),
            'file_size'  => $file->getSize(),
        ]);

        return back()->with('success', 'File attached to project.');
    }

    public function downloadFile(Document $document)
    {
        return $document->storageDisk()->download($document->file_path, $document->name);
    }
}
