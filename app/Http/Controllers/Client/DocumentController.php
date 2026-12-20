<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function index()
    {
        $documents = auth()->user()->documents()->with('project')->latest()->paginate(15);
        $projects  = auth()->user()->projects()->pluck('title', 'id');
        return view('client.documents.index', compact('documents', 'projects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'file'       => 'required|file|max:10240|mimes:pdf,doc,docx,png,jpg,jpeg,zip',
            'project_id' => 'nullable|exists:projects,id',
        ]);

        $file = $request->file('file');
        $path = $file->store('documents/' . auth()->id(), 'local');

        Document::create([
            'user_id'    => auth()->id(),
            'project_id' => $request->project_id,
            'name'       => $file->getClientOriginalName(),
            'file_path'  => $path,
            'file_type'  => $file->getClientOriginalExtension(),
            'file_size'  => $file->getSize(),
        ]);

        return back()->with('success', 'Document uploaded successfully.');
    }

    public function download(Document $document)
    {
        abort_unless($document->user_id === auth()->id(), 403);
        return $document->storageDisk()->download($document->file_path, $document->name);
    }

    public function destroy(Document $document)
    {
        abort_unless($document->user_id === auth()->id(), 403);
        $document->storageDisk()->delete($document->file_path);
        $document->delete();
        return back()->with('success', 'Document deleted.');
    }
}
