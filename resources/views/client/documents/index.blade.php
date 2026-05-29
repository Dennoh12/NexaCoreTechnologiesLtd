@extends('layouts.client')
@section('title', 'Documents')
@section('page-title', 'Documents')

@section('content')

{{-- Upload --}}
<div class="card mb-6" x-data="{ uploading: false }">
    <h3 class="font-semibold text-dark mb-4">Upload Document</h3>
    <form method="POST" action="{{ route('client.documents.store') }}" enctype="multipart/form-data"
          class="flex flex-col sm:flex-row gap-3 items-end">
        @csrf
        <div class="flex-1">
            <label class="label">File <span class="text-muted text-xs">(PDF, DOC, DOCX, PNG, JPG, ZIP — Max 10MB)</span></label>
            <input type="file" name="file" required accept=".pdf,.doc,.docx,.png,.jpg,.jpeg,.zip"
                   class="block w-full text-sm text-nexatext border border-slate-300 rounded-lg px-3 py-2 cursor-pointer file:mr-3 file:py-1 file:px-3 file:rounded file:border-0 file:text-sm file:font-medium file:bg-primary file:text-white hover:file:bg-accent">
            @error('file') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        @if($projects->count() > 0)
        <div>
            <label class="label">Link to Project <span class="text-muted text-xs">(Optional)</span></label>
            <select name="project_id" class="input w-full sm:w-48">
                <option value="">No project</option>
                @foreach($projects as $id => $title)
                <option value="{{ $id }}">{{ $title }}</option>
                @endforeach
            </select>
        </div>
        @endif
        <button type="submit" class="btn-primary btn-sm whitespace-nowrap">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
            Upload
        </button>
    </form>
</div>

{{-- Documents List --}}
<div class="card">
    <h3 class="font-semibold text-dark mb-4">Your Documents ({{ $documents->total() }})</h3>

    @if($documents->count() > 0)
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-slate-100">
                    <th class="table-th">File Name</th>
                    <th class="table-th hidden sm:table-cell">Type</th>
                    <th class="table-th hidden md:table-cell">Size</th>
                    <th class="table-th hidden md:table-cell">Project</th>
                    <th class="table-th hidden sm:table-cell">Uploaded</th>
                    <th class="table-th text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @foreach($documents as $doc)
                <tr class="hover:bg-slate-50/50">
                    <td class="table-td">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 bg-slate-100 rounded flex items-center justify-center text-xs font-bold text-muted uppercase">{{ $doc->file_type }}</div>
                            <span class="font-medium text-nexatext truncate max-w-[150px]">{{ $doc->name }}</span>
                        </div>
                    </td>
                    <td class="table-td hidden sm:table-cell uppercase text-xs">{{ $doc->file_type }}</td>
                    <td class="table-td hidden md:table-cell">{{ $doc->file_size_formatted }}</td>
                    <td class="table-td hidden md:table-cell text-xs">{{ $doc->project?->title ?? '—' }}</td>
                    <td class="table-td hidden sm:table-cell text-xs">{{ $doc->created_at->format('d/m/Y') }}</td>
                    <td class="table-td text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('client.documents.download', $doc) }}" class="p-1.5 text-primary hover:bg-primary/10 rounded transition-colors" title="Download">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            </a>
                            <form method="POST" action="{{ route('client.documents.destroy', $doc) }}" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-1.5 text-red-500 hover:bg-red-50 rounded transition-colors"
                                        data-confirm="Delete '{{ $doc->name }}'? This action cannot be undone.">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $documents->links() }}</div>
    @else
    <div class="text-center py-12">
        <svg class="w-14 h-14 text-muted/30 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
        <p class="text-muted text-sm">No documents uploaded yet.</p>
    </div>
    @endif
</div>

@endsection
