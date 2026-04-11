<x-app-layout>
    @section('title', $supplier->name)

    <div class="space-y-6">
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-sm" style="color:var(--clr-muted)">
            <a href="{{ route('suppliers.index') }}" class="hover:underline">Suppliers</a>
            <span>/</span>
            <span style="color:var(--clr-charcoal)">{{ $supplier->name }}</span>
        </nav>

        <!-- Supplier header card -->
        <div class="bg-white rounded-xl border p-6" style="border-color:var(--clr-border)">
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-3 mb-1">
                        <h1 class="text-xl font-semibold" style="color:var(--clr-charcoal)">{{ $supplier->name }}</h1>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                            {{ $supplier->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                            <span class="w-1.5 h-1.5 rounded-full mr-1.5 {{ $supplier->status === 'active' ? 'bg-green-500' : 'bg-gray-400' }}"></span>
                            {{ ucfirst($supplier->status) }} Partner
                        </span>
                    </div>
                    <p class="text-xs mono" style="color:var(--clr-muted)">ID: SUP-{{ str_pad($supplier->id, 4, '0', STR_PAD_LEFT) }}</p>
                </div>
                <button onclick="openEditSupplierDetail()"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border text-sm font-medium hover:bg-gray-50 transition flex-shrink-0"
                        style="border-color:var(--clr-border);color:var(--clr-charcoal)">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Edit Supplier
                </button>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-5 pt-5 border-t" style="border-color:var(--clr-border)">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide mb-1" style="color:var(--clr-muted)">Primary Contact</p>
                    <p class="text-sm" style="color:var(--clr-charcoal)">
                        @if($supplier->contact_email)
                            <a href="mailto:{{ $supplier->contact_email }}" class="hover:underline" style="color:var(--clr-forest)">{{ $supplier->contact_email }}</a>
                        @else <span style="color:var(--clr-muted)">—</span> @endif
                    </p>
                </div>
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide mb-1" style="color:var(--clr-muted)">Location</p>
                    <p class="text-sm" style="color:var(--clr-charcoal)">{{ $supplier->location ?: '—' }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide mb-1" style="color:var(--clr-muted)">Material Certifications</p>
                    <p class="text-sm" style="color:var(--clr-charcoal)">{{ $supplier->material_certifications ?: '—' }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide mb-1" style="color:var(--clr-muted)">Last Audit Date</p>
                    <p class="text-sm" style="color:var(--clr-charcoal)">{{ $supplier->last_audit_date?->format('M d, Y') ?: '—' }}</p>
                </div>
            </div>
        </div>

        <!-- Associated Layups -->
        <div class="bg-white rounded-xl border overflow-hidden" style="border-color:var(--clr-border)">
            <div class="px-5 py-4 border-b flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3" style="border-color:var(--clr-border)">
                <h2 class="font-semibold text-base" style="color:var(--clr-charcoal)">Associated Layups</h2>
                <div class="flex items-center gap-2">
                    <button onclick="document.getElementById('modal-import').classList.remove('hidden')"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border text-xs font-medium hover:bg-gray-50 transition"
                            style="border-color:var(--clr-border);color:var(--clr-charcoal)">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                        Import
                    </button>
                    <a href="{{ route('suppliers.export', $supplier) }}"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border text-xs font-medium hover:bg-gray-50 transition"
                       style="border-color:var(--clr-border);color:var(--clr-charcoal)">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        Export
                    </a>
                    <button onclick="document.getElementById('modal-add-layup').classList.remove('hidden')"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium text-white"
                            style="background:var(--clr-forest)">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Add Layup
                    </button>
                </div>
            </div>

            <table class="w-full text-sm">
                <thead>
                    <tr style="background:var(--clr-sand);border-bottom:1px solid var(--clr-border)">
                        <th class="text-left px-5 py-3 font-medium text-xs uppercase tracking-wide" style="color:var(--clr-muted)">Layup ID</th>
                        <th class="text-left px-5 py-3 font-medium text-xs uppercase tracking-wide" style="color:var(--clr-muted)">Name</th>
                        <th class="text-left px-5 py-3 font-medium text-xs uppercase tracking-wide hidden sm:table-cell" style="color:var(--clr-muted)">Thickness</th>
                        <th class="text-left px-5 py-3 font-medium text-xs uppercase tracking-wide hidden md:table-cell" style="color:var(--clr-muted)">Ply Count</th>
                        <th class="text-left px-5 py-3 font-medium text-xs uppercase tracking-wide hidden lg:table-cell" style="color:var(--clr-muted)">Species/Grade</th>
                        <th class="text-left px-5 py-3 font-medium text-xs uppercase tracking-wide hidden lg:table-cell" style="color:var(--clr-muted)">Revision</th>
                        <th class="text-left px-5 py-3 font-medium text-xs uppercase tracking-wide hidden md:table-cell" style="color:var(--clr-muted)">Status</th>
                        <th class="text-right px-5 py-3 font-medium text-xs uppercase tracking-wide" style="color:var(--clr-muted)">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y" style="divide-color:var(--clr-border)">
                    @forelse($supplier->layups as $layup)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-5 py-3.5 mono text-xs" style="color:var(--clr-muted)">L-{{ str_pad($layup->id, 3, '0', STR_PAD_LEFT) }}</td>
                        <td class="px-5 py-3.5">
                            <a href="{{ route('suppliers.layups.show', [$supplier, $layup]) }}"
                               class="font-medium hover:underline" style="color:var(--clr-charcoal)">{{ $layup->name }}</a>
                        </td>
                        <td class="px-5 py-3.5 hidden sm:table-cell text-sm" style="color:var(--clr-charcoal)">
                            {{ $layup->thickness ? $layup->thickness . 'mm' : '—' }}
                        </td>
                        <td class="px-5 py-3.5 hidden md:table-cell">
                            <span class="inline-flex items-center justify-center w-7 h-7 rounded-full text-xs font-semibold"
                                  style="background:var(--clr-forest-pale);color:var(--clr-forest-dark)">
                                {{ $layup->ply_count }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 hidden lg:table-cell text-sm" style="color:var(--clr-charcoal)">{{ $layup->species_grade ?: '—' }}</td>
                        <td class="px-5 py-3.5 hidden lg:table-cell text-xs mono" style="color:var(--clr-muted)">{{ $layup->revision ?: '—' }}</td>
                        <td class="px-5 py-3.5 hidden md:table-cell">
                            @php
                                $statusStyles = [
                                    'active' => 'bg-green-100 text-green-700',
                                    'draft' => 'bg-yellow-100 text-yellow-700',
                                    'archived' => 'bg-gray-100 text-gray-500',
                                ];
                            @endphp
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $statusStyles[$layup->status] ?? 'bg-gray-100 text-gray-600' }}">
                                {{ ucfirst($layup->status) }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('suppliers.layups.show', [$supplier, $layup]) }}"
                                   class="px-3 py-1.5 rounded-lg text-xs font-medium border hover:bg-gray-50 transition"
                                   style="border-color:var(--clr-border);color:var(--clr-charcoal)">View</a>
                                <form method="POST" action="{{ route('suppliers.layups.destroy', [$supplier, $layup]) }}"
                                      onsubmit="return confirm('Delete {{ addslashes($layup->name) }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-medium border border-red-200 text-red-600 hover:bg-red-50 transition">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-5 py-12 text-center" style="color:var(--clr-muted)">
                            <p class="text-sm">No layups yet. Add the first one.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Layup Modal -->
    <div id="modal-add-layup" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" style="background:rgba(0,0,0,0.5)">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg">
            <div class="px-6 py-4 border-b flex items-center justify-between" style="border-color:var(--clr-border)">
                <h2 class="font-semibold text-base" style="color:var(--clr-charcoal)">Add Layup</h2>
                <button onclick="document.getElementById('modal-add-layup').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form method="POST" action="{{ route('suppliers.layups.store', $supplier) }}" class="px-6 py-4 space-y-4">
                @csrf
                @include('layups._form')
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 py-2 rounded-lg text-sm font-medium text-white" style="background:var(--clr-forest)">Create Layup</button>
                    <button type="button" onclick="document.getElementById('modal-add-layup').classList.add('hidden')"
                            class="flex-1 py-2 rounded-lg text-sm font-medium border" style="border-color:var(--clr-border)">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Supplier Modal -->
    <div id="modal-edit-supplier-detail" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" style="background:rgba(0,0,0,0.5)">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg">
            <div class="px-6 py-4 border-b flex items-center justify-between" style="border-color:var(--clr-border)">
                <h2 class="font-semibold text-base" style="color:var(--clr-charcoal)">Edit Supplier</h2>
                <button onclick="document.getElementById('modal-edit-supplier-detail').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form method="POST" action="{{ route('suppliers.update', $supplier) }}" class="px-6 py-4 space-y-4">
                @csrf @method('PUT')
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-medium mb-1" style="color:var(--clr-charcoal)">Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" value="{{ $supplier->name }}"
                               class="w-full px-3 py-2 rounded-lg border text-sm focus:outline-none focus:ring-2 focus:ring-green-300"
                               style="border-color:var(--clr-border)" required>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium mb-1" style="color:var(--clr-charcoal)">Contact Email</label>
                            <input type="email" name="contact_email" value="{{ $supplier->contact_email }}"
                                   class="w-full px-3 py-2 rounded-lg border text-sm focus:outline-none focus:ring-2 focus:ring-green-300"
                                   style="border-color:var(--clr-border)">
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1" style="color:var(--clr-charcoal)">Location</label>
                            <input type="text" name="location" value="{{ $supplier->location }}"
                                   class="w-full px-3 py-2 rounded-lg border text-sm focus:outline-none focus:ring-2 focus:ring-green-300"
                                   style="border-color:var(--clr-border)">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1" style="color:var(--clr-charcoal)">Material Certifications</label>
                        <input type="text" name="material_certifications" value="{{ $supplier->material_certifications }}"
                               class="w-full px-3 py-2 rounded-lg border text-sm focus:outline-none focus:ring-2 focus:ring-green-300"
                               style="border-color:var(--clr-border)">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium mb-1" style="color:var(--clr-charcoal)">Last Audit Date</label>
                            <input type="date" name="last_audit_date" value="{{ $supplier->last_audit_date?->format('Y-m-d') }}"
                                   class="w-full px-3 py-2 rounded-lg border text-sm focus:outline-none"
                                   style="border-color:var(--clr-border)">
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1" style="color:var(--clr-charcoal)">Status</label>
                            <select name="status" class="w-full px-3 py-2 rounded-lg border text-sm focus:outline-none" style="border-color:var(--clr-border)">
                                <option value="active" {{ $supplier->status === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ $supplier->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 py-2 rounded-lg text-sm font-medium text-white" style="background:var(--clr-forest)">Save Changes</button>
                    <button type="button" onclick="document.getElementById('modal-edit-supplier-detail').classList.add('hidden')"
                            class="flex-1 py-2 rounded-lg text-sm font-medium border" style="border-color:var(--clr-border)">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Import Modal -->
    @include('suppliers._import_modal')

    @push('scripts')
    <script>
    function openEditSupplierDetail() {
        document.getElementById('modal-edit-supplier-detail').classList.remove('hidden');
    }
    </script>
    @include('suppliers._import_script')
    @endpush
</x-app-layout>
