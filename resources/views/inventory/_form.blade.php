<form action="{{ $action }}" method="POST" class="form-grid">
    @csrf
    @isset($method)
        @method($method)
    @endisset

    <div class="grid gap-5 md:grid-cols-2">
        <div>
            <label class="form-label" for="part_name">Part Name</label>
            <input class="form-input" type="text" id="part_name" name="part_name" value="{{ old('part_name', $inventory->part_name ?? '') }}" required>
        </div>
        <div>
            <label class="form-label" for="quantity">Quantity</label>
            <input class="form-input" type="number" min="0" id="quantity" name="quantity" value="{{ old('quantity', $inventory->quantity ?? 0) }}" required>
        </div>
        <div>
            <label class="form-label" for="unit_price">Unit Price</label>
            <input class="form-input" type="number" step="0.01" min="0" id="unit_price" name="unit_price" value="{{ old('unit_price', $inventory->unit_price ?? '') }}" required>
        </div>
    </div>

    <div>
        <label class="form-label" for="notes">Notes</label>
        <textarea class="form-textarea" id="notes" name="notes" rows="4">{{ old('notes', $inventory->notes ?? '') }}</textarea>
    </div>

    <div class="form-actions">
        <a href="{{ route('inventory.index') }}" class="btn-secondary">Cancel</a>
        <button type="submit" class="btn-primary">{{ $button }}</button>
    </div>
</form>
