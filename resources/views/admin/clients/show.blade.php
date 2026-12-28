@extends('layouts.admin')
@section('title', $client->name)
@section('page-title', 'Client Details')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.clients.index') }}" class="text-sm text-muted hover:text-primary flex items-center gap-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to Clients
    </a>
</div>

<div class="grid lg:grid-cols-3 gap-6">
    {{-- Profile Card --}}
    <div class="card text-center">
        <img src="{{ $client->profile_photo_url }}" alt="{{ $client->name }}" class="w-20 h-20 rounded-full object-cover mx-auto mb-3">
        <h2 class="font-bold text-dark text-lg">{{ $client->name }}</h2>
        <p class="text-sm text-muted break-all">{{ $client->email }}</p>
        @if($client->company_name)
        <p class="text-sm text-muted mt-1">{{ $client->company_name }}</p>
        @endif
        <div class="mt-3">
            @if($client->is_active)
            <span class="badge-green">Active</span>
            @else
            <span class="badge-red">Inactive</span>
            @endif
        </div>
        <div class="mt-4 flex gap-2 justify-center">
            <a href="{{ route('admin.clients.edit', $client) }}" class="btn-primary btn-sm">Edit Client</a>
            <form method="POST" action="{{ route('admin.clients.toggleActive', $client) }}">
                @csrf @method('PUT')
                <button type="submit" class="btn-secondary btn-sm">
                    {{ $client->is_active ? 'Deactivate' : 'Activate' }}
                </button>
            </form>
        </div>
    </div>

    {{-- Stats & Info --}}
    <div class="lg:col-span-2 space-y-6">
        <div class="grid grid-cols-3 gap-4">
            <div class="stat-card">
                <div><p class="text-2xl font-bold text-dark">{{ $client->projects->count() }}</p><p class="text-xs text-muted">Projects</p></div>
            </div>
            <div class="stat-card">
                <div><p class="text-2xl font-bold text-dark">{{ $client->invoices->count() }}</p><p class="text-xs text-muted">Invoices</p></div>
            </div>
            <div class="stat-card">
                <div><p class="text-2xl font-bold text-dark">KES {{ number_format($client->invoices->where('status','paid')->sum('total'), 0) }}</p><p class="text-xs text-muted">Total Paid</p></div>
            </div>
        </div>

        {{-- Contact Info --}}
        <div class="card">
            <h3 class="font-semibold text-dark mb-4">Contact Information</h3>
            <dl class="space-y-3">
                <div class="flex justify-between text-sm">
                    <dt class="text-muted">Email</dt>
                    <dd class="text-dark font-medium">{{ $client->email }}</dd>
                </div>
                <div class="flex justify-between text-sm">
                    <dt class="text-muted">Phone</dt>
                    <dd class="text-dark font-medium">{{ $client->phone ?? 'N/A' }}</dd>
                </div>
                <div class="flex justify-between text-sm">
                    <dt class="text-muted">Company</dt>
                    <dd class="text-dark font-medium">{{ $client->company_name ?? 'N/A' }}</dd>
                </div>
                <div class="flex justify-between text-sm">
                    <dt class="text-muted">Member Since</dt>
                    <dd class="text-dark font-medium">{{ $client->created_at->format('d M Y') }}</dd>
                </div>
                <div class="flex justify-between text-sm">
                    <dt class="text-muted">Email Verified</dt>
                    <dd class="text-dark font-medium">{{ $client->email_verified_at ? $client->email_verified_at->format('d M Y') : 'Not verified' }}</dd>
                </div>
            </dl>
        </div>
    </div>
</div>

{{-- Projects --}}
<div class="card mt-6">
    <div class="flex items-center justify-between mb-4">
        <h3 class="font-semibold text-dark">Projects</h3>
        <a href="{{ route('admin.projects.create') }}?client={{ $client->id }}" class="btn-primary btn-sm">New Project</a>
    </div>
    @if($client->projects->count() > 0)
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-slate-100">
                    <th class="table-th">Title</th>
                    <th class="table-th">Service</th>
                    <th class="table-th">Status</th>
                    <th class="table-th">Progress</th>
                    <th class="table-th">Created</th>
                    <th class="table-th"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @foreach($client->projects as $project)
                <tr>
                    <td class="table-td font-medium text-dark text-sm">{{ $project->title }}</td>
                    <td class="table-td text-sm text-muted">{{ $project->service_type }}</td>
                    <td class="table-td">{!! $project->status_badge !!}</td>
                    <td class="table-td">
                        <div class="flex items-center gap-2">
                            <div class="progress-bar flex-1"><div class="progress-fill" style="width:{{ $project->progress }}%"></div></div>
                            <span class="text-xs text-muted">{{ $project->progress }}%</span>
                        </div>
                    </td>
                    <td class="table-td text-xs text-muted">{{ $project->created_at->format('d M Y') }}</td>
                    <td class="table-td"><a href="{{ route('admin.projects.show', $project) }}" class="text-primary text-xs font-medium">View</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <p class="text-sm text-muted text-center py-6">No projects yet.</p>
    @endif
</div>

{{-- Invoices --}}
<div class="card mt-6">
    <div class="flex items-center justify-between mb-4">
        <h3 class="font-semibold text-dark">Invoices</h3>
        <a href="{{ route('admin.invoices.create') }}?client={{ $client->id }}" class="btn-primary btn-sm">New Invoice</a>
    </div>
    @if($client->invoices->count() > 0)
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-slate-100">
                    <th class="table-th">Invoice #</th>
                    <th class="table-th">Amount</th>
                    <th class="table-th">Status</th>
                    <th class="table-th">Due Date</th>
                    <th class="table-th"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @foreach($client->invoices as $invoice)
                <tr>
                    <td class="table-td font-medium text-sm">{{ $invoice->invoice_number }}</td>
                    <td class="table-td text-sm">KES {{ number_format($invoice->total, 0) }}</td>
                    <td class="table-td">{!! $invoice->status_badge !!}</td>
                    <td class="table-td text-xs text-muted">{{ $invoice->due_date ? $invoice->due_date->format('d M Y') : 'N/A' }}</td>
                    <td class="table-td"><a href="{{ route('admin.invoices.show', $invoice) }}" class="text-primary text-xs font-medium">View</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <p class="text-sm text-muted text-center py-6">No invoices yet.</p>
    @endif
</div>

@endsection
