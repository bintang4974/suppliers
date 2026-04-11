@push('scripts')
<script>
const SUPPLIER_ID = {{ $supplier->id }};
const DETECT_CONFLICTS_URL = "{{ route('suppliers.detect-conflicts', $supplier) }}";
const IMPORT_URL = "{{ route('suppliers.import', $supplier) }}";
const CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

let importFileData = null;
let parsedImportData = null;
let conflictData = [];
let currentConflictIndex = 0;
let resolutions = {};

function closeImportModal() {
    document.getElementById('modal-import').classList.add('hidden');
    importFileData = null;
    parsedImportData = null;
    document.getElementById('drop-zone').style.borderColor = '#D1D5DB';
    document.getElementById('file-selected').classList.add('hidden');
    document.getElementById('conflict-alert').classList.add('hidden');
    document.getElementById('import-file-input').value = '';
}

function cancelImport() {
    document.getElementById('modal-conflict-resolution').classList.add('hidden');
    document.getElementById('modal-import').classList.remove('hidden');
}

function handleDrop(e) {
    e.preventDefault();
    const file = e.dataTransfer.files[0];
    if (file) processFile(file);
}

function handleFileSelect(input) {
    if (input.files[0]) processFile(input.files[0]);
}

function processFile(file) {
    document.getElementById('file-name').textContent = file.name;
    document.getElementById('file-selected').classList.remove('hidden');
    document.getElementById('file-selected').style.display = 'flex';
    const reader = new FileReader();
    reader.onload = (e) => {
        try {
            parsedImportData = JSON.parse(e.target.result);
            checkConflicts();
        } catch {
            alert('Invalid JSON file. Please check the file format.');
        }
    };
    reader.readAsText(file);
}

async function checkConflicts() {
    if (!parsedImportData) return;
    const file = document.getElementById('import-file-input').files[0];
    if (!file) return;

    const formData = new FormData();
    formData.append('file', file);
    formData.append('_token', CSRF);

    try {
        const res = await fetch(DETECT_CONFLICTS_URL, { method: 'POST', body: formData });
        const data = await res.json();
        if (data.has_conflicts) {
            conflictData = data.conflicts;
            const totalConflicts = conflictData.reduce((sum, c) => sum + c.layer_conflicts.length, 0);
            document.getElementById('conflict-description').textContent =
                `${conflictData.length} layup(s) have ${totalConflicts} layer conflict(s).`;
            document.getElementById('conflict-alert').classList.remove('hidden');
            document.getElementById('conflict-alert').style.display = 'flex';
        }
    } catch(e) {
        console.error('Conflict detection error:', e);
    }
}

async function confirmImport() {
    if (!parsedImportData) { alert('Please select a file first.'); return; }

    const strategy = document.getElementById('import-strategy').value;
    const dryRun = document.getElementById('import-dry-run').checked;

    if (strategy === 'manual' && conflictData.length > 0) {
        openConflictResolution();
        return;
    }

    const btn = document.getElementById('btn-confirm-import');
    btn.disabled = true;
    btn.textContent = 'Importing...';

    try {
        const res = await fetch(IMPORT_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify({ import_data: parsedImportData, strategy, dry_run: dryRun }),
        });
        const data = await res.json();

        if (data.success) {
            closeImportModal();
            showImportResult(data.result, dryRun);
            if (!dryRun && data.redirect) setTimeout(() => location.reload(), 1500);
        } else {
            alert('Import failed: ' + (data.message || 'Unknown error'));
        }
    } catch(e) {
        alert('Import error: ' + e.message);
    } finally {
        btn.disabled = false;
        btn.textContent = 'Confirm Import';
    }
}

function showImportResult(result, isDryRun) {
    const msg = isDryRun
        ? `Dry run complete:\n• ${result.created_layups} layup(s) would be created\n• ${result.updated_layups} layup(s) would be updated\n• ${result.created_layers} layer(s) would be created\n• ${result.updated_layers} layer(s) would be updated\n• ${result.skipped_layers} layer(s) would be skipped`
        : `Import successful!\n• ${result.created_layups} layup(s) created\n• ${result.updated_layups} layup(s) updated\n• ${result.created_layers} layer(s) created\n• ${result.updated_layers} layer(s) updated`;
    alert(msg);
}

function openConflictResolution() {
    if (conflictData.length === 0) return;
    document.getElementById('modal-import').classList.add('hidden');
    document.getElementById('conflict-count-badge').textContent = conflictData.length;

    // Build sidebar list
    const list = document.getElementById('conflict-layup-list');
    list.innerHTML = '';
    conflictData.forEach((c, i) => {
        const el = document.createElement('button');
        el.id = `conflict-item-${i}`;
        el.className = 'w-full text-left px-2 py-2 rounded-lg text-xs transition';
        el.onclick = () => showConflict(i);
        el.innerHTML = `<p class="font-medium truncate" style="color:var(--clr-charcoal)">${c.layup_name}</p>
                        <p style="color:var(--clr-muted)">${c.layer_conflicts.length} conflict(s)</p>`;
        list.appendChild(el);
    });

    currentConflictIndex = 0;
    showConflict(0);
    document.getElementById('modal-conflict-resolution').classList.remove('hidden');
}

function showConflict(index) {
    currentConflictIndex = index;
    const conflict = conflictData[index];

    // Update sidebar active state
    document.querySelectorAll('[id^="conflict-item-"]').forEach((el, i) => {
        el.style.background = i === index ? 'var(--clr-forest-pale)' : '';
        el.style.color = i === index ? 'var(--clr-forest-dark)' : '';
    });

    document.getElementById('conflict-layup-title').textContent = conflict.layup_name;
    document.getElementById('conflict-layer-badge').textContent = `${conflict.layer_conflicts.length} LAYER(S)`;
    document.getElementById('conflict-nav-indicator').textContent =
        `${index + 1} of ${conflictData.length} discrepancies`;

    // Build table rows
    const existingTbody = document.getElementById('conflict-existing-rows');
    const incomingTbody = document.getElementById('conflict-incoming-rows');
    existingTbody.innerHTML = '';
    incomingTbody.innerHTML = '';

    conflict.layer_conflicts.forEach(lc => {
        const diffFields = lc.diff_fields;

        // Existing row
        const eRow = document.createElement('tr');
        eRow.innerHTML = buildLayerRow(lc.existing, diffFields);
        existingTbody.appendChild(eRow);

        // Incoming row
        const iRow = document.createElement('tr');
        iRow.innerHTML = buildLayerRow(lc.incoming, diffFields, true);
        incomingTbody.appendChild(iRow);
    });
}

function buildLayerRow(layer, diffFields, isIncoming = false) {
    const fields = ['layer_order', 'thickness', 'width', 'angle'];
    return fields.map(f => {
        const isDiff = diffFields.includes(f) && f !== 'layer_order';
        const cellStyle = isDiff
            ? (isIncoming ? 'background:#D1FAE5;color:var(--clr-forest-dark);font-weight:600' : 'background:#FEE2E2;color:#B91C1C;font-weight:600')
            : '';
        return `<td class="px-3 py-2" style="${cellStyle}">${layer[f] ?? '—'}${f !== 'layer_order' ? '' : ''}</td>`;
    }).join('');
}

function resolveCurrentLayup(action) {
    const conflict = conflictData[currentConflictIndex];
    conflict.layer_conflicts.forEach(lc => {
        const key = `${conflict.layup_name}_${lc.layer_order}`;
        resolutions[key] = action;
    });

    // Mark as resolved in sidebar
    const item = document.getElementById(`conflict-item-${currentConflictIndex}`);
    if (item) {
        item.innerHTML += `<span class="text-green-600 text-xs">✓ ${action === 'keep' ? 'Keeping' : 'Accepting'}</span>`;
    }

    if (currentConflictIndex < conflictData.length - 1) {
        showConflict(currentConflictIndex + 1);
    }
}

function prevConflict() {
    if (currentConflictIndex > 0) showConflict(currentConflictIndex - 1);
}

function nextConflict() {
    if (currentConflictIndex < conflictData.length - 1) showConflict(currentConflictIndex + 1);
}

async function applyAllResolutions() {
    const btn = document.getElementById('btn-apply-resolutions');
    btn.disabled = true;
    btn.textContent = 'Applying...';

    try {
        const res = await fetch(IMPORT_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify({
                import_data: parsedImportData,
                strategy: 'manual',
                dry_run: false,
                resolutions,
            }),
        });
        const data = await res.json();
        document.getElementById('modal-conflict-resolution').classList.add('hidden');
        showImportResult(data.result, false);
        if (data.redirect) setTimeout(() => location.reload(), 1500);
    } catch(e) {
        alert('Error applying resolutions: ' + e.message);
    } finally {
        btn.disabled = false;
        btn.textContent = 'Apply Resolutions';
    }
}
</script>
@endpush
