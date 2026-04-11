<x-app-layout>
    @section('title', $layup->name)

    <div class="space-y-6">
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-sm flex-wrap" style="color:var(--clr-muted)">
            <a href="{{ route('suppliers.index') }}" class="hover:underline">Suppliers</a>
            <span>/</span>
            <a href="{{ route('suppliers.show', $supplier) }}" class="hover:underline">{{ $supplier->name }}</a>
            <span>/</span>
            <span style="color:var(--clr-charcoal)">{{ $layup->name }}</span>
        </nav>

        <!-- Layup Header -->
        <div class="bg-white rounded-xl border p-5" style="border-color:var(--clr-border)">
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 mb-1 flex-wrap">
                        <h1 class="text-xl font-semibold" style="color:var(--clr-charcoal)">Layup Specification: <span class="mono">{{ $layup->name }}</span></h1>
                        @php
                            $statusStyles = ['active'=>'bg-green-100 text-green-700','draft'=>'bg-yellow-100 text-yellow-700','archived'=>'bg-gray-100 text-gray-500'];
                        @endphp
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $statusStyles[$layup->status] ?? 'bg-gray-100' }}">
                            {{ ucfirst($layup->status) }}
                        </span>
                    </div>
                    @if($layup->description)
                    <p class="text-sm" style="color:var(--clr-muted)">{{ $layup->description }}</p>
                    @endif
                </div>
                <div class="flex gap-2 flex-shrink-0">
                    <button onclick="document.getElementById('modal-edit-layup').classList.remove('hidden')"
                            class="px-4 py-2 rounded-lg border text-sm font-medium hover:bg-gray-50 transition"
                            style="border-color:var(--clr-border);color:var(--clr-charcoal)">Edit</button>
                    <form method="POST" action="{{ route('suppliers.layups.destroy', [$supplier, $layup]) }}"
                          onsubmit="return confirm('Delete this layup and all its layers?')">
                        @csrf @method('DELETE')
                        <button class="px-4 py-2 rounded-lg border border-red-200 text-red-600 text-sm font-medium hover:bg-red-50 transition">Delete</button>
                    </form>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-4 pt-4 border-t" style="border-color:var(--clr-border)">
                <div><p class="text-xs uppercase tracking-wide font-medium mb-1" style="color:var(--clr-muted)">Species/Grade</p>
                     <p class="text-sm font-medium" style="color:var(--clr-charcoal)">{{ $layup->species_grade ?: '—' }}</p></div>
                <div><p class="text-xs uppercase tracking-wide font-medium mb-1" style="color:var(--clr-muted)">Revision</p>
                     <p class="text-sm font-medium mono" style="color:var(--clr-charcoal)">{{ $layup->revision ?: '—' }}</p></div>
                <div><p class="text-xs uppercase tracking-wide font-medium mb-1" style="color:var(--clr-muted)">Total Thickness</p>
                     <p class="text-sm font-semibold" style="color:var(--clr-forest)">{{ $layup->thickness ? $layup->thickness . 'mm' : '—' }}</p></div>
                <div><p class="text-xs uppercase tracking-wide font-medium mb-1" style="color:var(--clr-muted)">Total Layers</p>
                     <p class="text-sm font-semibold" style="color:var(--clr-forest)">{{ $layup->ply_count }} Layers</p></div>
            </div>
        </div>

        <!-- Main content: Layers + Visualizer -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Layer Composition -->
            <div class="bg-white rounded-xl border overflow-hidden" style="border-color:var(--clr-border)">
                <div class="px-5 py-4 border-b flex items-center justify-between" style="border-color:var(--clr-border)">
                    <h2 class="font-semibold text-sm" style="color:var(--clr-charcoal)">Layer Composition</h2>
                    <button onclick="document.getElementById('modal-add-layer').classList.remove('hidden')"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium text-white"
                            style="background:var(--clr-forest)">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Add Layer
                    </button>
                </div>

                <table class="w-full text-sm">
                    <thead>
                        <tr style="background:var(--clr-sand)">
                            <th class="text-left px-4 py-2.5 text-xs font-medium uppercase tracking-wide" style="color:var(--clr-muted)">Order</th>
                            <th class="text-left px-4 py-2.5 text-xs font-medium uppercase tracking-wide" style="color:var(--clr-muted)">Thickness</th>
                            <th class="text-left px-4 py-2.5 text-xs font-medium uppercase tracking-wide" style="color:var(--clr-muted)">Width</th>
                            <th class="text-left px-4 py-2.5 text-xs font-medium uppercase tracking-wide" style="color:var(--clr-muted)">Angle</th>
                            <th class="text-left px-4 py-2.5 text-xs font-medium uppercase tracking-wide hidden sm:table-cell" style="color:var(--clr-muted)">Grade</th>
                            <th class="text-right px-4 py-2.5 text-xs font-medium uppercase tracking-wide" style="color:var(--clr-muted)">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y" style="divide-color:var(--clr-border)">
                        @forelse($layup->layers as $layer)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3 font-mono text-xs font-medium" style="color:var(--clr-charcoal)">{{ $layer->layer_order }}</td>
                            <td class="px-4 py-3 text-sm" style="color:var(--clr-charcoal)">{{ $layer->thickness }}mm</td>
                            <td class="px-4 py-3 text-sm" style="color:var(--clr-charcoal)">{{ $layer->width }}mm</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-medium
                                    {{ (float)$layer->angle === 0.0 ? 'bg-blue-50 text-blue-700' : 'bg-orange-50 text-orange-700' }}">
                                    {{ (float)$layer->angle === 0.0 ? '↑' : '↻' }} {{ $layer->angle }}°
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm hidden sm:table-cell" style="color:var(--clr-charcoal)">
                                @if($layer->grade)
                                <span class="inline-flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full" style="background:var(--clr-forest)"></span>
                                    {{ $layer->grade }}
                                </span>
                                @else —
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <button onclick="openEditLayer({{ $layer->id }}, {{ json_encode(['layer_order'=>$layer->layer_order,'thickness'=>$layer->thickness,'width'=>$layer->width,'angle'=>$layer->angle,'grade'=>$layer->grade]) }})"
                                            class="px-2.5 py-1 rounded text-xs border hover:bg-gray-50 transition"
                                            style="border-color:var(--clr-border)">Edit</button>
                                    <form method="POST" action="{{ route('suppliers.layups.layers.destroy', [$supplier, $layup, $layer]) }}"
                                          onsubmit="return confirm('Delete layer {{ $layer->layer_order }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 rounded text-xs border border-red-200 text-red-600 hover:bg-red-50 transition">Del</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-sm" style="color:var(--clr-muted)">No layers yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                @if($layup->layers->count() > 0)
                <div class="px-4 py-2.5 border-t flex items-center justify-between" style="border-color:var(--clr-border)">
                    <p class="text-xs" style="color:var(--clr-muted)">Showing {{ $layup->layers->count() }} layers</p>
                    <p class="text-xs font-medium" style="color:var(--clr-charcoal)">
                        Calculated Sum: <span style="color:var(--clr-forest)">{{ $layup->thickness }}mm</span>
                    </p>
                </div>
                @endif
            </div>

            <!-- Structure Visualizer -->
            <div class="bg-white rounded-xl border overflow-hidden" style="border-color:var(--clr-border)">
                <div class="px-5 py-4 border-b flex items-center justify-between" style="border-color:var(--clr-border)">
                    <h2 class="font-semibold text-sm" style="color:var(--clr-charcoal)">Structure Visualizer</h2>
                    <div class="flex items-center gap-3 text-xs" style="color:var(--clr-muted)">
                        <span class="flex items-center gap-1">
                            <span class="w-3 h-3 rounded-sm inline-block" style="background:#D4A96A"></span> Longitudinal (0°)
                        </span>
                        <span class="flex items-center gap-1">
                            <span class="w-3 h-3 rounded-sm inline-block" style="background:#8B6340"></span> Transverse (90°)
                        </span>
                    </div>
                </div>

                <div class="p-5 flex items-center justify-center min-h-64">
                    @if($layup->layers->count() > 0)
                    @php
                        $totalThickness = (float) $layup->thickness;
                        $maxBarHeight = 280;
                        $layers = $layup->layers;
                    @endphp
                    <div class="w-full max-w-xs">
                        <p class="text-xs text-center mb-2" style="color:var(--clr-muted)">TOP (OUTSIDE)</p>
                        <div class="flex flex-col gap-0.5">
                            @foreach($layers as $i => $layer)
                            @php
                                $pct = $totalThickness > 0 ? ((float)$layer->thickness / $totalThickness) : (1 / $layers->count());
                                $px = max(24, round($pct * $maxBarHeight));
                                $isLong = (float)$layer->angle === 0.0;
                                $bg = $isLong ? '#D4A96A' : '#8B6340';
                                $label = 'L' . $layer->layer_order . ' (' . (int)$layer->thickness . 'mm)';
                                $icon = $isLong ? '↑' : '↻';
                            @endphp
                            <div class="w-full rounded flex items-center justify-between px-3 text-white text-xs font-medium transition hover:opacity-90"
                                 style="background:{{ $bg }};height:{{ $px }}px;min-height:24px"
                                 title="Layer {{ $layer->layer_order }}: {{ $layer->thickness }}mm, {{ $layer->angle }}°">
                                <span>{{ $label }}</span>
                                <span>{{ $icon }}</span>
                            </div>
                            @endforeach
                        </div>
                        <p class="text-xs text-center mt-2" style="color:var(--clr-muted)">BOTTOM (INSIDE)</p>
                        <p class="text-center text-xs mt-3" style="color:var(--clr-muted)">Cross-Laminated Structural Assembly</p>
                    </div>
                    @else
                    <div class="text-center" style="color:var(--clr-muted)">
                        <svg class="w-12 h-12 mx-auto mb-2 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        <p class="text-sm">Add layers to see the cross-section visualization.</p>
                    </div>
                    @endif
                </div>

                @if($layup->layers->count() > 0)
                <div class="px-5 pb-4">
                    <div class="rounded-lg px-4 py-3 text-xs flex gap-2" style="background:var(--clr-forest-pale);color:var(--clr-forest-dark)">
                        <svg class="w-4 h-4 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <div>
                            <strong>Engineering Note</strong>
                            <p class="mt-0.5 opacity-80">Note: 3D orientation is for schematic purposes. All layers bonded with industrial-grade adhesives.</p>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Add Layer Modal -->
    <div id="modal-add-layer" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" style="background:rgba(0,0,0,0.5)">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md">
            <div class="px-6 py-4 border-b flex items-center justify-between" style="border-color:var(--clr-border)">
                <h2 class="font-semibold text-base" style="color:var(--clr-charcoal)">Add Layer</h2>
                <button onclick="document.getElementById('modal-add-layer').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form method="POST" action="{{ route('suppliers.layups.layers.store', [$supplier, $layup]) }}" class="px-6 py-4 space-y-4">
                @csrf
                @include('layers._form')
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 py-2 rounded-lg text-sm font-medium text-white" style="background:var(--clr-forest)">Add Layer</button>
                    <button type="button" onclick="document.getElementById('modal-add-layer').classList.add('hidden')"
                            class="flex-1 py-2 rounded-lg text-sm font-medium border" style="border-color:var(--clr-border)">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Layer Modal -->
    <div id="modal-edit-layer" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" style="background:rgba(0,0,0,0.5)">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md">
            <div class="px-6 py-4 border-b flex items-center justify-between" style="border-color:var(--clr-border)">
                <h2 class="font-semibold text-base" style="color:var(--clr-charcoal)">Edit Layer</h2>
                <button onclick="document.getElementById('modal-edit-layer').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form id="form-edit-layer" method="POST" action="" class="px-6 py-4 space-y-4">
                @csrf @method('PUT')
                @include('layers._form')
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 py-2 rounded-lg text-sm font-medium text-white" style="background:var(--clr-forest)">Save Changes</button>
                    <button type="button" onclick="document.getElementById('modal-edit-layer').classList.add('hidden')"
                            class="flex-1 py-2 rounded-lg text-sm font-medium border" style="border-color:var(--clr-border)">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Layup Modal -->
    <div id="modal-edit-layup" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" style="background:rgba(0,0,0,0.5)">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg">
            <div class="px-6 py-4 border-b flex items-center justify-between" style="border-color:var(--clr-border)">
                <h2 class="font-semibold text-base" style="color:var(--clr-charcoal)">Edit Layup</h2>
                <button onclick="document.getElementById('modal-edit-layup').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form method="POST" action="{{ route('suppliers.layups.update', [$supplier, $layup]) }}" class="px-6 py-4 space-y-4">
                @csrf @method('PUT')
                @include('layups._form', ['layup' => $layup])
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 py-2 rounded-lg text-sm font-medium text-white" style="background:var(--clr-forest)">Save Changes</button>
                    <button type="button" onclick="document.getElementById('modal-edit-layup').classList.add('hidden')"
                            class="flex-1 py-2 rounded-lg text-sm font-medium border" style="border-color:var(--clr-border)">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
    function openEditLayer(id, data) {
        const form = document.getElementById('form-edit-layer');
        form.action = `/suppliers/{{ $supplier->id }}/layups/{{ $layup->id }}/layers/${id}`;
        form.querySelector('[name="layer_order"]').value = data.layer_order || '';
        form.querySelector('[name="thickness"]').value = data.thickness || '';
        form.querySelector('[name="width"]').value = data.width || '';
        form.querySelector('[name="angle"]').value = data.angle || 0;
        form.querySelector('[name="grade"]').value = data.grade || '';
        document.getElementById('modal-edit-layer').classList.remove('hidden');
    }
    </script>
    @endpush
</x-app-layout>
