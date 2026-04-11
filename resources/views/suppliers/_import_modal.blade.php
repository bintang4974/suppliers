<div id="modal-import" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" style="background:rgba(0,0,0,0.5)">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md">
        <div class="px-6 py-4 border-b flex items-center justify-between" style="border-color:var(--clr-border)">
            <h2 class="font-semibold text-base" style="color:var(--clr-charcoal)">Import Layup Data</h2>
            <button onclick="closeImportModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="px-6 py-5 space-y-4">
            <!-- Upload area -->
            <div id="drop-zone"
                 class="border-2 border-dashed rounded-xl p-8 text-center cursor-pointer transition hover:border-green-400"
                 style="border-color:#D1D5DB"
                 onclick="document.getElementById('import-file-input').click()"
                 ondrop="handleDrop(event)" ondragover="event.preventDefault()" ondragenter="this.style.borderColor='var(--clr-forest)'">
                <svg class="w-8 h-8 mx-auto mb-2" style="color:var(--clr-forest-light)" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                </svg>
                <p class="text-sm" style="color:var(--clr-charcoal)">
                    <span class="font-medium" style="color:var(--clr-forest)">Click to upload</span> or drag and drop
                </p>
                <p class="text-xs mt-1" style="color:var(--clr-muted)">JSON up to 10MB</p>
                <input type="file" id="import-file-input" accept=".json" class="hidden" onchange="handleFileSelect(this)">
            </div>

            <!-- File selected indicator -->
            <div id="file-selected" class="hidden items-center gap-2 px-3 py-2 rounded-lg" style="background:var(--clr-forest-pale)">
                <svg class="w-4 h-4" style="color:var(--clr-forest)" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span id="file-name" class="text-xs font-medium" style="color:var(--clr-forest-dark)"></span>
            </div>

            <!-- Conflict strategy -->
            <div>
                <label class="block text-xs font-medium mb-1" style="color:var(--clr-charcoal)">Conflict Resolution Strategy</label>
                <select id="import-strategy" class="w-full px-3 py-2 rounded-lg border text-sm focus:outline-none" style="border-color:var(--clr-border)">
                    <option value="skip">Skip conflicts (Default)</option>
                    <option value="overwrite">Overwrite existing</option>
                    <option value="duplicate">Duplicate layup</option>
                    <option value="reject">Reject entire import</option>
                    <option value="manual">Manual resolution (UI)</option>
                </select>
            </div>

            <!-- Dry run -->
            <label class="flex items-start gap-3 px-3 py-3 rounded-lg border cursor-pointer hover:bg-gray-50 transition" style="border-color:var(--clr-border)">
                <input type="checkbox" id="import-dry-run" class="mt-0.5 rounded">
                <div>
                    <p class="text-sm font-medium" style="color:var(--clr-charcoal)">Run as Dry Run</p>
                    <p class="text-xs mt-0.5" style="color:var(--clr-muted)">Simulate the import without saving changes to the database.</p>
                </div>
                <svg class="w-4 h-4 ml-auto mt-0.5 flex-shrink-0" style="color:var(--clr-muted)" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </label>

            <!-- Conflict alert -->
            <div id="conflict-alert" class="hidden items-start gap-3 px-4 py-3 rounded-lg border" style="background:#FEF3C7;border-color:#FDE68A">
                <svg class="w-4 h-4 mt-0.5 flex-shrink-0 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <div>
                    <p class="text-sm font-medium text-yellow-800">Potential Conflicts Detected</p>
                    <p id="conflict-description" class="text-xs mt-0.5 text-yellow-700"></p>
                </div>
            </div>
        </div>
        <div class="px-6 pb-5 flex gap-3">
            <button onclick="closeImportModal()" class="flex-1 py-2 rounded-lg border text-sm font-medium" style="border-color:var(--clr-border)">Cancel</button>
            <button id="btn-confirm-import" onclick="confirmImport()"
                    class="flex-1 py-2 rounded-lg text-sm font-medium text-white flex items-center justify-center gap-2" style="background:var(--clr-forest)">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                Confirm Import
            </button>
        </div>
    </div>
</div>

<!-- Conflict Resolution Modal -->
<div id="modal-conflict-resolution" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4" style="background:rgba(0,0,0,0.6)">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-3xl max-h-[90vh] flex flex-col">
        <!-- Header -->
        <div class="px-6 py-4 border-b flex items-start justify-between flex-shrink-0" style="border-color:var(--clr-border)">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <h2 class="font-semibold text-base" style="color:var(--clr-charcoal)">Conflict Resolution</h2>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700">Needs Review</span>
                </div>
                <p class="text-xs" style="color:var(--clr-muted)">Review discrepancies between incoming data and existing records.</p>
            </div>
            <button onclick="document.getElementById('modal-conflict-resolution').classList.add('hidden')" class="text-gray-400 hover:text-gray-600 ml-4">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <div class="flex flex-1 overflow-hidden">
            <!-- Sidebar: list of conflicting layups -->
            <div class="w-48 border-r flex-shrink-0 overflow-y-auto" style="border-color:var(--clr-border)">
                <div class="p-3">
                    <div class="flex items-center gap-1.5 mb-2">
                        <svg class="w-3.5 h-3.5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        <span class="text-xs font-semibold" style="color:var(--clr-charcoal)">Conflicting Layups</span>
                        <span id="conflict-count-badge" class="ml-auto text-xs font-bold text-white rounded-full w-4 h-4 flex items-center justify-center" style="background:var(--clr-bark)"></span>
                    </div>
                    <div id="conflict-layup-list" class="space-y-1"></div>
                </div>
            </div>

            <!-- Main content: comparison -->
            <div class="flex-1 overflow-y-auto p-5">
                <div class="flex items-center justify-between mb-3">
                    <h3 id="conflict-layup-title" class="font-semibold text-sm" style="color:var(--clr-charcoal)"></h3>
                    <span id="conflict-layer-badge" class="text-xs px-2 py-0.5 rounded-full font-medium" style="background:var(--clr-forest-pale);color:var(--clr-forest-dark)"></span>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <!-- Existing -->
                    <div>
                        <div class="flex items-center gap-2 mb-2">
                            <div class="w-2 h-2 rounded-full bg-gray-400"></div>
                            <p class="text-xs font-semibold uppercase tracking-wide" style="color:var(--clr-muted)">Existing Version</p>
                        </div>
                        <div class="rounded-lg border overflow-hidden" style="border-color:var(--clr-border)">
                            <table class="w-full text-xs">
                                <thead>
                                    <tr style="background:var(--clr-sand)">
                                        <th class="text-left px-3 py-2 font-medium" style="color:var(--clr-muted)">Order</th>
                                        <th class="text-left px-3 py-2 font-medium" style="color:var(--clr-muted)">Thickness</th>
                                        <th class="text-left px-3 py-2 font-medium" style="color:var(--clr-muted)">Width</th>
                                        <th class="text-left px-3 py-2 font-medium" style="color:var(--clr-muted)">Angle</th>
                                    </tr>
                                </thead>
                                <tbody id="conflict-existing-rows" class="divide-y" style="divide-color:var(--clr-border)"></tbody>
                            </table>
                        </div>
                    </div>
                    <!-- Incoming -->
                    <div>
                        <div class="flex items-center gap-2 mb-2">
                            <div class="w-2 h-2 rounded-full" style="background:var(--clr-forest)"></div>
                            <p class="text-xs font-semibold uppercase tracking-wide" style="color:var(--clr-muted)">Importing Version</p>
                        </div>
                        <div class="rounded-lg border overflow-hidden" style="border-color:var(--clr-border)">
                            <table class="w-full text-xs">
                                <thead>
                                    <tr style="background:var(--clr-sand)">
                                        <th class="text-left px-3 py-2 font-medium" style="color:var(--clr-muted)">Order</th>
                                        <th class="text-left px-3 py-2 font-medium" style="color:var(--clr-muted)">Thickness</th>
                                        <th class="text-left px-3 py-2 font-medium" style="color:var(--clr-muted)">Width</th>
                                        <th class="text-left px-3 py-2 font-medium" style="color:var(--clr-muted)">Angle</th>
                                    </tr>
                                </thead>
                                <tbody id="conflict-incoming-rows" class="divide-y" style="divide-color:var(--clr-border)"></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Action buttons for this layup -->
                <div class="grid grid-cols-2 gap-3 mt-4">
                    <button onclick="resolveCurrentLayup('keep')"
                            class="py-2.5 rounded-lg border text-sm font-medium hover:bg-gray-50 transition flex items-center justify-center gap-2"
                            style="border-color:var(--clr-border);color:var(--clr-charcoal)">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Keep Existing
                    </button>
                    <button onclick="resolveCurrentLayup('accept')"
                            class="py-2.5 rounded-lg text-sm font-medium text-white flex items-center justify-center gap-2"
                            style="background:var(--clr-forest)">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Accept New
                    </button>
                </div>
            </div>
        </div>

        <!-- Footer navigation -->
        <div class="px-6 py-4 border-t flex items-center justify-between flex-shrink-0" style="border-color:var(--clr-border)">
            <button onclick="cancelImport()" class="px-4 py-2 rounded-lg border text-sm font-medium" style="border-color:var(--clr-border)">Cancel Import</button>
            <div class="flex items-center gap-4">
                <button onclick="prevConflict()" class="text-sm flex items-center gap-1 hover:underline" style="color:var(--clr-forest)">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    Previous Conflict
                </button>
                <span id="conflict-nav-indicator" class="text-xs font-medium" style="color:var(--clr-muted)"></span>
                <button onclick="nextConflict()" class="text-sm flex items-center gap-1 hover:underline" style="color:var(--clr-forest)">
                    Next Conflict
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>
            <button onclick="applyAllResolutions()" id="btn-apply-resolutions"
                    class="px-4 py-2 rounded-lg text-sm font-medium text-white" style="background:var(--clr-forest)">
                Apply Resolutions
            </button>
        </div>
    </div>
</div>
