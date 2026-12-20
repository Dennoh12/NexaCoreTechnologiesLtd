@extends('layouts.admin')
@section('title', 'New Invoice')
@section('page-title', 'New Invoice')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.invoices.index') }}" class="text-sm text-muted hover:text-primary flex items-center gap-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to Invoices
    </a>
</div>

<div class="max-w-3xl">
    <div class="card">
        <h3 class="font-semibold text-dark mb-5">Create Invoice</h3>
        <form method="POST" action="{{ route('admin.invoices.store') }}" x-data="invoiceForm()" class="space-y-5">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">Client</label>
                    <select name="client_id" required class="input @error('client_id') border-red-500 @enderror"
                            x-on:change="loadProjects($event.target.value)">
                        <option value="">Select client...</option>
                        @foreach($clients as $client)
                        <option value="{{ $client->id }}" data-projects='@json($client->projects->pluck("title","id"))'>
                            {{ $client->name }}
                        </option>
                        @endforeach
                    </select>
                    @error('client_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label">Project (optional)</label>
                    <select name="project_id" class="input">
                        <option value="">Select project...</option>
                        <template x-for="(title, id) in projects" :key="id">
                            <option :value="id" x-text="title"></option>
                        </template>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">Issue Date</label>
                    <input type="date" name="issue_date" value="{{ old('issue_date', date('Y-m-d')) }}" required class="input">
                </div>
                <div>
                    <label class="label">Due Date</label>
                    <input type="date" name="due_date" value="{{ old('due_date', date('Y-m-d', strtotime('+14 days'))) }}" class="input">
                </div>
            </div>

            {{-- Line Items --}}
            <div>
                <label class="label">Line Items</label>
                <div class="space-y-2 mb-2">
                    <template x-for="(item, index) in items" :key="index">
                        <div class="flex flex-wrap sm:flex-nowrap gap-2 items-center">
                            <input type="text" x-bind:name="`items[${index}][description]`" x-model="item.description" placeholder="Description" class="input w-full sm:w-auto sm:flex-1 min-w-0" required>
                            <input type="number" x-bind:name="`items[${index}][quantity]`" x-model.number="item.quantity" placeholder="Qty" class="input w-20 shrink-0" min="1" required x-on:input="calcTotal()">
                            <input type="number" x-bind:name="`items[${index}][unit_price]`" x-model.number="item.unit_price" placeholder="Unit Price" class="input flex-1 sm:flex-none sm:w-36 min-w-0" step="0.01" required x-on:input="calcTotal()">
                            <span class="text-sm font-medium text-dark shrink-0 sm:w-28 text-right" x-text="'KES ' + (item.quantity * item.unit_price).toLocaleString()"></span>
                            <button type="button" x-on:click="removeItem(index)" class="text-muted hover:text-red-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </template>
                </div>
                <button type="button" x-on:click="addItem()" class="btn-secondary btn-sm">+ Add Line Item</button>
            </div>

            {{-- Totals --}}
            <div class="bg-slate-50 rounded-lg p-4 space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-muted">Subtotal</span>
                    <span class="font-medium text-dark" x-text="'KES ' + subtotal.toLocaleString()"></span>
                </div>
                <div class="flex justify-between text-sm items-center">
                    <span class="text-muted">Tax (%)</span>
                    <input type="number" name="tax_rate" x-model.number="taxRate" placeholder="0" class="input w-20 text-right text-sm py-1" min="0" max="100" x-on:input="calcTotal()">
                </div>
                <div class="flex justify-between font-semibold text-dark border-t border-slate-200 pt-2">
                    <span>Total</span>
                    <span x-text="'KES ' + total.toLocaleString()"></span>
                </div>
                <input type="hidden" name="subtotal" x-bind:value="subtotal">
                <input type="hidden" name="total" x-bind:value="total">
            </div>

            <div>
                <label class="label">Notes (optional)</label>
                <textarea name="notes" rows="3" class="input resize-none" placeholder="Payment terms, bank details, etc.">{{ old('notes') }}</textarea>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="btn-primary">Create Invoice</button>
                <a href="{{ route('admin.invoices.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function invoiceForm() {
    return {
        items: [{ description: '', quantity: 1, unit_price: 0 }],
        taxRate: 0,
        subtotal: 0,
        total: 0,
        projects: {},
        addItem() { this.items.push({ description: '', quantity: 1, unit_price: 0 }); },
        removeItem(i) { if (this.items.length > 1) this.items.splice(i, 1); this.calcTotal(); },
        calcTotal() {
            this.subtotal = this.items.reduce((s, i) => s + (i.quantity * i.unit_price), 0);
            this.total = this.subtotal + (this.subtotal * this.taxRate / 100);
        },
        loadProjects(clientId) {
            const opt = document.querySelector(`select[name=client_id] option[value="${clientId}"]`);
            this.projects = opt ? JSON.parse(opt.dataset.projects || '{}') : {};
        }
    }
}
</script>
@endpush

@endsection
