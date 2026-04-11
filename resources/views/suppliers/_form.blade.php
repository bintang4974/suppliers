<div class="space-y-4">
    <div>
        <label class="block text-xs font-medium mb-1" style="color:var(--clr-charcoal)">Name <span class="text-red-500">*</span></label>
        <input type="text" name="name" value="{{ old('name') }}"
               class="w-full px-3 py-2 rounded-lg border text-sm focus:outline-none focus:ring-2 focus:ring-green-300"
               style="border-color:var(--clr-border)" placeholder="e.g. Nordic Timber Co." required>
        @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-medium mb-1" style="color:var(--clr-charcoal)">Contact Email</label>
            <input type="email" name="contact_email" value="{{ old('contact_email') }}"
                   class="w-full px-3 py-2 rounded-lg border text-sm focus:outline-none focus:ring-2 focus:ring-green-300"
                   style="border-color:var(--clr-border)" placeholder="contact@supplier.com">
        </div>
        <div>
            <label class="block text-xs font-medium mb-1" style="color:var(--clr-charcoal)">Location</label>
            <input type="text" name="location" value="{{ old('location') }}"
                   class="w-full px-3 py-2 rounded-lg border text-sm focus:outline-none focus:ring-2 focus:ring-green-300"
                   style="border-color:var(--clr-border)" placeholder="City, Country">
        </div>
    </div>
    <div>
        <label class="block text-xs font-medium mb-1" style="color:var(--clr-charcoal)">Material Certifications</label>
        <input type="text" name="material_certifications" value="{{ old('material_certifications') }}"
               class="w-full px-3 py-2 rounded-lg border text-sm focus:outline-none focus:ring-2 focus:ring-green-300"
               style="border-color:var(--clr-border)" placeholder="e.g. SPF No. 1/2, D. Fir-L">
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-medium mb-1" style="color:var(--clr-charcoal)">Last Audit Date</label>
            <input type="date" name="last_audit_date" value="{{ old('last_audit_date') }}"
                   class="w-full px-3 py-2 rounded-lg border text-sm focus:outline-none focus:ring-2 focus:ring-green-300"
                   style="border-color:var(--clr-border)">
        </div>
        <div>
            <label class="block text-xs font-medium mb-1" style="color:var(--clr-charcoal)">Status</label>
            <select name="status" class="w-full px-3 py-2 rounded-lg border text-sm focus:outline-none" style="border-color:var(--clr-border)">
                <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
    </div>
</div>
