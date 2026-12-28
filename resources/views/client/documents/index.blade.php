@extends('layouts.client')
@section('title', 'Documents')
@section('page-title', 'Documents')

@section('content')

<div class="page-header">
    <div>
        <h2>Documents</h2>
        <p>Share briefs, assets and contracts securely with the NexaCore team.</p>
    </div>
</div>

{{-- Upload --}}
<form method="POST" action="{{ route('client.documents.store') }}" enctype="multipart/form-data"
      class="card mb-6" x-data="{ fileName: '', drag: false }">
    @csrf
    <div class="grid lg:grid-cols-[1fr_auto] gap-4 lg:items-end">
        <div class="grid sm:grid-cols-[1fr_14rem] gap-4 min-w-0">
            <label class="relative flex items-center gap-4 rounded-xl border-2 border-dashed px-4 py-4 cursor-pointer transition-colors min-w-0"
                   :class="drag ? 'border-primary bg-primary/5' : 'border-slate-200 hover:border-primary/50 hover:bg-slate-50'"
                   @dragover.prevent="drag = true" @dragleave="drag = false" @drop="drag = false">
                <input type="file" name="file" required accept=".pdf,.doc,.docx,.png,.jpg,.jpeg,.zip"
                       class="absolute inset-0 opacity-0 cursor-pointer" @change="fileName = $event.target.files[0]?.name || ''">
                <span class="w-11 h-11 rounded-xl bg-primary/10 text-primary flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5V9.75m0 0l3 3m-3-3l-3 3M6.75 19.5a4.5 4.5 0 01-1.41-8.775 5.25 5.25 0 0110.233-2.33 3 3 0 013.758 3.848A3.752 3.752 0 0118 19.5H6.75z"/></svg>
                </span>
                <span class="min-w-0">
                    <span class="block text-sm font-medium text-dark truncate" x-text="fileName || 'Choose a file or drag it here'">Choose a file or drag it here</span>
                    <span class="block text-xs text-muted">PDF, DOC, DOCX, PNG, JPG or ZIP · max 10 MB</span>
                </span>
            </label>
            @if($projects->count() > 0)
            <div>
                <label for="project_id" class="label">Project <span class="text-muted font-normal">(optional)</span></label>
                <select id="project_id" name="project_id" class="input">
                    <option value="">No project</option>
                    @foreach($projects as $id => $title)
                    <option value="{{ $id }}" @selected(old('project_id') == $id)>{{ $title }}</option>
                    @endforeach
                </select>
            </div>
            @endif
        </div>
        <button type="submit" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
            Upload
        </button>
    </div>
    @error('file') <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
</form>

{{-- List --}}
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Your documents <span class="ml-1 text-muted font-normal">{{ $documents->total() }}</span></h3>
    </div>

    @if($documents->count() > 0)
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th class="table-th">Name</th>
                    <th class="table-th hidden md:table-cell">Project</th>
                    <th class="table-th hidden sm:table-cell">Size</th>
                    <th class="table-th hidden lg:table-cell">Uploaded</th>
                    <th class="table-th text-right"><span class="sr-only">Actions</span></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($documents as $doc)
                <tr class="table-row">
                    <td class="table-td max-w-0 w-full">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="w-10 h-10 rounded-lg bg-slate-100 flex items-center justify-center flex-shrink-0 text-[10px] font-bold text-slate-500 uppercase">{{ \Illuminate\Support\Str::limit($doc->file_type, 4, '') }}</span>
                            <div class="min-w-0">
                                <p class="font-medium text-dark truncate">{{ $doc->name }}</p>
                                <p class="text-xs text-muted truncate sm:hidden">{{ $doc->file_size_formatted }} · {{ $doc->created_at->format('M j, Y') }}</p>
                                <p class="text-xs text-muted truncate hidden sm:block lg:hidden">{{ $doc->created_at->format('M j, Y') }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="table-td hidden md:table-cell whitespace-nowrap text-muted">{{ \Illuminate\Support\Str::limit($doc->project?->title ?? 'N/A', 28) }}</td>
                    <td class="table-td hidden sm:table-cell whitespace-nowrap text-muted">{{ $doc->file_size_formatted }}</td>
                    <td class="table-td hidden lg:table-cell whitespace-nowrap text-muted">{{ $doc->created_at->format('M j, Y') }}</td>
                    <td class="table-td text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-1">
                            <a href="{{ route('client.documents.download', $doc) }}" class="btn-icon hover:text-primary" title="Download">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                            </a>
                            <form method="POST" action="{{ route('client.documents.destroy', $doc) }}">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-icon hover:text-red-600 hover:bg-red-50" title="Delete"
                                        data-confirm="Delete '{{ $doc->name }}'? This action cannot be undone.">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-5">{{ $documents->links() }}</div>
    @else
    <div class="empty-state">
        <div class="empty-state-icon">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
        </div>
        <p class="font-medium text-dark">No documents yet</p>
        <p class="mt-1 text-sm text-muted">Files you upload or that we share with you will appear here.</p>
    </div>
    @endif
</div>

@endsection
