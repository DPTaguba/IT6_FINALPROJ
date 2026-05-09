<form action="{{ $action }}" method="POST" class="form-grid">
    @csrf
    @isset($method)
        @method($method)
    @endisset

    <div class="grid gap-5 md:grid-cols-2">
        <div>
            <label class="form-label" for="first_name">First Name</label>
            <input class="form-input" type="text" id="first_name" name="first_name" value="{{ old('first_name', $customer->first_name ?? '') }}" required>
        </div>
        <div>
            <label class="form-label" for="last_name">Last Name</label>
            <input class="form-input" type="text" id="last_name" name="last_name" value="{{ old('last_name', $customer->last_name ?? '') }}" required>
        </div>
        <div>
            <label class="form-label" for="email">Email Address</label>
            <input class="form-input" type="email" id="email" name="email" value="{{ old('email', $customer->email ?? '') }}" required>
        </div>
        <div>
            <label class="form-label" for="phone">Contact Number</label>
            <input class="form-input" type="text" id="phone" name="phone" value="{{ old('phone', $customer->phone ?? '') }}" required>
        </div>
        <div>
            <label class="form-label" for="address">Address</label>
            <input class="form-input" type="text" id="address" name="address" value="{{ old('address', $customer->address ?? '') }}">
        </div>
        <div>
            <label class="form-label" for="city">City</label>
            <input class="form-input" type="text" id="city" name="city" value="{{ old('city', $customer->city ?? '') }}">
        </div>
        <div>
            <label class="form-label" for="state">State / Province</label>
            <input class="form-input" type="text" id="state" name="state" value="{{ old('state', $customer->state ?? '') }}">
        </div>
        <div>
            <label class="form-label" for="zip_code">ZIP Code</label>
            <input class="form-input" type="text" id="zip_code" name="zip_code" value="{{ old('zip_code', $customer->zip_code ?? '') }}">
        </div>
    </div>

    <div>
        <label class="form-label" for="notes">Notes</label>
        <textarea class="form-textarea" id="notes" name="notes" rows="4">{{ old('notes', $customer->notes ?? '') }}</textarea>
    </div>

    <div class="form-actions">
        <a href="{{ route('customers.index') }}" class="btn-secondary">Cancel</a>
        <button type="submit" class="btn-primary">{{ $button }}</button>
    </div>
</form>
