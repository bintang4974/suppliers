<div class="space-y-4">
    <div>
        <label class="block text-xs font-medium mb-1" style="color:var(--clr-charcoal)">Layup Name <span class="text-red-500">*</span></label>
        <input type="text" name="name" value="{{ old('name', $layup->name ?? '') }}"
               class="w-full px-3 py-2 rounded-lg border text-sm focus:outline-none focus:ring-2 focus:ring-green-300"
               style="border-color:var(--clr-border)" placeholder="e.g. Standard 3-Ply Wall" required>
        @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-medium mb-1" style="color:var(--clr-charcoal)">Species/Grade</label>
            <input type="text" name="species_grade" value="{{ old('species_grade', $layup->species_grade ?? '') }}"
                   class="w-full px-3 py-2 rounded-lg border text-sm focus:outline-none focus:ring-2 focus:ring-green-300"
                   style="border-color:var(--clr-border)" placeholder="e.g. Spruce / No. 2">
        </div>
        <div>
            <label class="block text-xs font-medium mb-1" style="color:var(--clr-charcoal)">Revision</label>
            <input type="text" name="revision" value="{{ old('revision', $layup->revision ?? '') }}"
                   class="w-full px-3 py-2 rounded-lg border text-sm focus:outline-none focus:ring-2 focus:ring-green-300"
                   style="border-color:var(--clr-border)" placeholder="e.g. Rev 2">
        </div>
    </div>
    <div>
        <label class="block text-xs font-medium mb-1" style="color:var(--clr-charcoal)">Status</label>
        <select name="status" class="w-full px-3 py-2 rounded-lg border text-sm focus:outline-none" style="border-color:var(--clr-border)">
            <option value="draft" {{ old('status', $layup->status ?? 'draft') === 'draft' ? 'selected' : '' }}>Draft</option>
            <option value="active" {{ old('status', $layup->status ?? '') === 'active' ? 'selected' : '' }}>Active</option>
            <option value="archived" {{ old('status', $layup->status ?? '') === 'archived' ? 'selected' : '' }}>Archived</option>
        </select>
    </div>
    <div>
        <label class="block text-xs font-medium mb-1" style="color:var(--clr-charcoal)">Description</label>
        <textarea name="description" rows="2"
                  class="w-full px-3 py-2 rounded-lg border text-sm focus:outline-none focus:ring-2 focus:ring-green-300 resize-none"
                  style="border-color:var(--clr-border)" placeholder="Optional description...">{{ old('description', $layup->description ?? '') }}</textarea>
    </div>
</div>
