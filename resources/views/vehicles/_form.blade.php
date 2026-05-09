<form action="{{ $action }}" method="POST" class="form-grid">
    @csrf
    @isset($method)
        @method($method)
    @endisset

    <div class="grid gap-5 md:grid-cols-2">
        <div>
            <label class="form-label" for="customer_id">Customer</label>
            <select class="form-select" id="customer_id" name="customer_id" required>
                <option value="">Select customer</option>
                @foreach ($customers as $owner)
                    <option value="{{ $owner->id }}" @selected(old('customer_id', $vehicle->customer_id ?? '') == $owner->id)>{{ $owner->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label" for="license_plate">Plate Number</label>
            <input class="form-input" type="text" id="license_plate" name="license_plate" value="{{ old('license_plate', $vehicle->license_plate ?? '') }}" required>
        </div>
        <div>
            <label class="form-label" for="make">Brand / Make</label>
            <input class="form-input" type="text" id="make" name="make" value="{{ old('make', $vehicle->make ?? '') }}" required>
        </div>
        <div>
            <label class="form-label" for="model">Model</label>
            <input class="form-input" type="text" id="model" name="model" value="{{ old('model', $vehicle->model ?? '') }}" required>
        </div>
        <div>
            <label class="form-label" for="year">Year</label>
            <input class="form-input" type="number" id="year" name="year" min="1900" max="{{ date('Y') }}" value="{{ old('year', $vehicle->year ?? '') }}" required>
        </div>
        <div>
            <label class="form-label" for="vin">VIN</label>
            <input class="form-input" type="text" id="vin" name="vin" value="{{ old('vin', $vehicle->vin ?? '') }}">
        </div>
        <div>
            <label class="form-label" for="color">Color</label>
            <input class="form-input" type="text" id="color" name="color" value="{{ old('color', $vehicle->color ?? '') }}">
        </div>
        <div>
            <label class="form-label" for="mileage">Mileage</label>
            <input class="form-input" type="number" step="0.01" id="mileage" name="mileage" value="{{ old('mileage', $vehicle->mileage ?? '') }}">
        </div>
    </div>

    <div>
        <label class="form-label" for="notes">Notes</label>
        <textarea class="form-textarea" id="notes" name="notes" rows="4">{{ old('notes', $vehicle->notes ?? '') }}</textarea>
    </div>

    <div class="form-actions">
        <a href="{{ route('vehicles.index') }}" class="btn-secondary">Cancel</a>
        <button type="submit" class="btn-primary">{{ $button }}</button>
    </div>
</form>
