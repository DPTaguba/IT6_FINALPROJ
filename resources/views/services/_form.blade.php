<form action="{{ $action }}" method="POST" class="form-grid">
    @csrf
    @isset($method)
        @method($method)
    @endisset

    <div class="grid gap-5 md:grid-cols-2">
        <div>
            <label class="form-label" for="name">Service Name</label>
            <input class="form-input" type="text" id="name" name="name" value="{{ old('name', $service->name ?? '') }}" required>
        </div>
        <div>
            <label class="form-label" for="category">Category</label>
            <input class="form-input" type="text" id="category" name="category" value="{{ old('category', $service->category ?? '') }}" required>
        </div>
        <div>
            <label class="form-label" for="price">Price</label>
            <input class="form-input" type="number" step="0.01" min="0" id="price" name="price" value="{{ old('price', $service->price ?? '') }}" required>
        </div>
        <div>
            <label class="form-label" for="duration_minutes">Duration (minutes)</label>
            <input class="form-input" type="number" min="15" id="duration_minutes" name="duration_minutes" value="{{ old('duration_minutes', $service->duration_minutes ?? 60) }}" required>
        </div>
    </div>

    <div>
        <label class="form-label" for="description">Description</label>
        <textarea class="form-textarea" id="description" name="description" rows="4">{{ old('description', $service->description ?? '') }}</textarea>
    </div>

    <div class="form-actions">
        <a href="{{ route('services.index') }}" class="btn-secondary">Cancel</a>
        <button type="submit" class="btn-primary">{{ $button }}</button>
    </div>
</form>
