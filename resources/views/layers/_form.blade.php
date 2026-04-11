<div class="space-y-4">
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-medium mb-1" style="color:var(--clr-charcoal)">Layer Order</label>
            <input type="number" name="layer_order" value="{{ old('layer_order', $layer->layer_order ?? '') }}" min="1"
                   class="w-full px-3 py-2 rounded-lg border text-sm focus:outline-none focus:ring-2 focus:ring-green-300"
                   style="border-color:var(--clr-border)" placeholder="Auto">
            @error('layer_order')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-xs font-medium mb-1" style="color:var(--clr-charcoal)">Grade</label>
            <input type="text" name="grade" value="{{ old('grade', $layer->grade ?? '') }}"
                   class="w-full px-3 py-2 rounded-lg border text-sm focus:outline-none focus:ring-2 focus:ring-green-300"
                   style="border-color:var(--clr-border)" placeholder="e.g. C24">
        </div>
    </div>
    <div class="grid grid-cols-3 gap-4">
        <div>
            <label class="block text-xs font-medium mb-1" style="color:var(--clr-charcoal)">Thickness (mm) <span class="text-red-500">*</span></label>
            <input type="number" name="thickness" value="{{ old('thickness', $layer->thickness ?? '') }}" step="0.01" min="0.01"
                   class="w-full px-3 py-2 rounded-lg border text-sm focus:outline-none focus:ring-2 focus:ring-green-300"
                   style="border-color:var(--clr-border)" placeholder="e.g. 40" required>
            @error('thickness')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-xs font-medium mb-1" style="color:var(--clr-charcoal)">Width (mm) <span class="text-red-500">*</span></label>
            <input type="number" name="width" value="{{ old('width', $layer->width ?? '') }}" step="0.01" min="0.01"
                   class="w-full px-3 py-2 rounded-lg border text-sm focus:outline-none focus:ring-2 focus:ring-green-300"
                   style="border-color:var(--clr-border)" placeholder="e.g. 1200" required>
            @error('width')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-xs font-medium mb-1" style="color:var(--clr-charcoal)">Angle (°) <span class="text-red-500">*</span></label>
            <input type="number" name="angle" value="{{ old('angle', $layer->angle ?? 0) }}" step="0.01" min="0" max="360"
                   class="w-full px-3 py-2 rounded-lg border text-sm focus:outline-none focus:ring-2 focus:ring-green-300"
                   style="border-color:var(--clr-border)" placeholder="0" required>
            @error('angle')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
    </div>
    <p class="text-xs" style="color:var(--clr-muted)">
        <span class="font-medium">Tip:</span> 0° = Longitudinal (↑), 90° = Transverse (↻)
    </p>
</div>
