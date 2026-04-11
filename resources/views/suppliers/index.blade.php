@php use Carbon\Carbon; @endphp
<x-app-layout>
    @section('title', 'Suppliers')

    <div class="space-y-5">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-2xl font-semibold" style="color:var(--clr-charcoal)">Suppliers</h1>
                <p class="text-sm mt-0.5" style="color:var(--clr-muted)">Manage timber suppliers and material sourcing.</p>
            </div>
            <button onclick="document.getElementById('modal-add-supplier').classList.remove('hidden')"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium text-white transition hover:opacity-90"
                    style="background:var(--clr-forest)">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add Supplier
            </button>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-xl border flex flex-col sm:flex-row gap-3 p-4" style="border-color:var(--clr-border)">
            <form method="GET" action="{{ route('suppliers.index') }}" class="flex flex-col sm:flex-row gap-3 flex-1">
                <div class="relative flex-1">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4" style="color:var(--clr-muted)" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/></svg>
                    <input type="text" name="search" value="{{ $filters['search'] ?? '' }}"
                           placeholder="Search suppliers by name..."
                           class="w-full pl-9 pr-4 py-2 rounded-lg border text-sm focus:outline-none focus:ring-2 transition"
                           style="border-color:var(--clr-border);focus:ring-color:var(--clr-forest-light)">
                </div>
                <select name="status" class="px-3 py-2 rounded-lg border text-sm focus:outline-none" style="border-color:var(--clr-border)">
                    <option value="">All statuses</option>
                    <option value="active" {{ ($filters['status'] ?? '') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ ($filters['status'] ?? '') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
                <button type="submit" class="px-4 py-2 rounded-lg text-sm font-medium text-white" style="background:var(--clr-forest)">Filter</button>
                @if(!empty($filters['search']) || !empty($filters['status']))
                    <a href="{{ route('suppliers.index') }}" class="px-4 py-2 rounded-lg text-sm font-medium border text-center" style="border-color:var(--clr-border);color:var(--clr-muted)">Clear</a>
                @endif
            </form>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-xl border overflow-hidden" style="border-color:var(--clr-border)">
            <table class="w-full text-sm">
                <thead>
                    <tr style="background:var(--clr-sand);border-bottom:1px solid var(--clr-border)">
                        <th class="text-left px-5 py-3 font-medium text-xs uppercase tracking-wide" style="color:var(--clr-muted)">
                            <a href="{{ route('suppliers.index', array_merge($filters, ['sort'=>'name','direction'=> ($filters['sort']??'')==='name' && ($filters['direction']??'')!=='desc' ? 'desc' : 'asc'])) }}" class="hover:text-gray-700">Name</a>
                        </th>
                        <th class="text-left px-5 py-3 font-medium text-xs uppercase tracking-wide" style="color:var(--clr-muted)">Total Layups</th>
                        <th class="text-left px-5 py-3 font-medium text-xs uppercase tracking-wide hidden md:table-cell" style="color:var(--clr-muted)">Status</th>
                        <th class="text-left px-5 py-3 font-medium text-xs uppercase tracking-wide hidden lg:table-cell" style="color:var(--clr-muted)">
                            <a href="{{ route('suppliers.index', array_merge($filters, ['sort'=>'created_at','direction'=> ($filters['sort']??'')==='created_at' && ($filters['direction']??'')!=='desc' ? 'desc' : 'asc'])) }}" class="hover:text-gray-700">Created At</a>
                        </th>
                        <th class="text-right px-5 py-3 font-medium text-xs uppercase tracking-wide" style="color:var(--clr-muted)">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y" style="divide-color:var(--clr-border)">
                    @forelse($suppliers as $supplier)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full flex items-center justify-center text-white text-xs font-bold flex-shrink-0"
                                     style="background:var(--clr-forest)">
                                    {{ strtoupper(substr($supplier->name, 0, 2)) }}
                                </div>
                                <div>
                                    <a href="{{ route('suppliers.show', $supplier) }}"
                                       class="font-medium hover:underline" style="color:var(--clr-charcoal)">
                                        {{ $supplier->name }}
                                    </a>
                                    @if($supplier->location)
                                    <p class="text-xs mt-0.5" style="color:var(--clr-muted)">{{ $supplier->location }}</p>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <span class="font-semibold" style="color:var(--clr-charcoal)">{{ $supplier->layups_count }}</span>
                        </td>
                        <td class="px-5 py-4 hidden md:table-cell">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                {{ $supplier->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                <span class="w-1.5 h-1.5 rounded-full mr-1.5 {{ $supplier->status === 'active' ? 'bg-green-500' : 'bg-gray-400' }}"></span>
                                {{ ucfirst($supplier->status) }}
                            </span>
                        </td>
                        <td class="px-5 py-4 hidden lg:table-cell text-sm" style="color:var(--clr-muted)">
                            {{ $supplier->created_at->format('M d, Y') }}
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('suppliers.show', $supplier) }}"
                                   class="px-3 py-1.5 rounded-lg text-xs font-medium border hover:bg-gray-50 transition"
                                   style="border-color:var(--clr-border);color:var(--clr-charcoal)">View</a>
                                <button onclick="openEditSupplier({{ $supplier->id }}, {{ json_encode($supplier->only(['name','contact_email','location','material_certifications','last_audit_date','status'])) }})"
                                        class="px-3 py-1.5 rounded-lg text-xs font-medium border hover:bg-gray-50 transition"
                                        style="border-color:var(--clr-border);color:var(--clr-charcoal)">Edit</button>
                                <form method="POST" action="{{ route('suppliers.destroy', $supplier) }}"
                                      onsubmit="return confirm('Delete {{ addslashes($supplier->name) }}? This cannot be undone.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-medium border border-red-200 text-red-600 hover:bg-red-50 transition">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-5 py-16 text-center" style="color:var(--clr-muted)">
                            <svg class="w-10 h-10 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            <p class="text-sm font-medium">No suppliers found</p>
                            <p class="text-xs mt-1">Add your first supplier to get started.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            @if($suppliers->hasPages())
            <div class="px-5 py-3 border-t flex items-center justify-between" style="border-color:var(--clr-border)">
                <p class="text-xs" style="color:var(--clr-muted)">
                    Showing {{ $suppliers->firstItem() }} to {{ $suppliers->lastItem() }} of {{ $suppliers->total() }} results
                </p>
                {{ $suppliers->links() }}
            </div>
            @else
            <div class="px-5 py-3 border-t" style="border-color:var(--clr-border)">
                <p class="text-xs" style="color:var(--clr-muted)">Showing {{ $suppliers->count() }} result(s)</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Add Supplier Modal -->
    <div id="modal-add-supplier" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" style="background:rgba(0,0,0,0.5)">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg">
            <div class="px-6 py-4 border-b flex items-center justify-between" style="border-color:var(--clr-border)">
                <h2 class="font-semibold text-base" style="color:var(--clr-charcoal)">Add Supplier</h2>
                <button onclick="document.getElementById('modal-add-supplier').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form method="POST" action="{{ route('suppliers.store') }}" class="px-6 py-4 space-y-4">
                @csrf
                @include('suppliers._form')
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 py-2 rounded-lg text-sm font-medium text-white" style="background:var(--clr-forest)">Create Supplier</button>
                    <button type="button" onclick="document.getElementById('modal-add-supplier').classList.add('hidden')"
                            class="flex-1 py-2 rounded-lg text-sm font-medium border" style="border-color:var(--clr-border)">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Supplier Modal -->
    <div id="modal-edit-supplier" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" style="background:rgba(0,0,0,0.5)">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg">
            <div class="px-6 py-4 border-b flex items-center justify-between" style="border-color:var(--clr-border)">
                <h2 class="font-semibold text-base" style="color:var(--clr-charcoal)">Edit Supplier</h2>
                <button onclick="document.getElementById('modal-edit-supplier').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form id="form-edit-supplier" method="POST" action="" class="px-6 py-4 space-y-4">
                @csrf @method('PUT')
                @include('suppliers._form', ['editing' => true])
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 py-2 rounded-lg text-sm font-medium text-white" style="background:var(--clr-forest)">Save Changes</button>
                    <button type="button" onclick="document.getElementById('modal-edit-supplier').classList.add('hidden')"
                            class="flex-1 py-2 rounded-lg text-sm font-medium border" style="border-color:var(--clr-border)">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
    function openEditSupplier(id, data) {
        const form = document.getElementById('form-edit-supplier');
        form.action = `/suppliers/${id}`;
        form.querySelector('[name="name"]').value = data.name || '';
        form.querySelector('[name="contact_email"]').value = data.contact_email || '';
        form.querySelector('[name="location"]').value = data.location || '';
        form.querySelector('[name="material_certifications"]').value = data.material_certifications || '';
        form.querySelector('[name="last_audit_date"]').value = data.last_audit_date || '';
        form.querySelector('[name="status"]').value = data.status || 'active';
        document.getElementById('modal-edit-supplier').classList.remove('hidden');
    }
    </script>
    @endpush
</x-app-layout>
