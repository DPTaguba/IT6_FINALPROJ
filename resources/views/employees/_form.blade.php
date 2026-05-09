<form action="{{ $action }}" method="POST" class="form-grid">
    @csrf
    @isset($method)
        @method($method)
    @endisset

    <div class="grid gap-5 md:grid-cols-2">
        <div>
            <label class="form-label" for="first_name">First Name</label>
            <input class="form-input" type="text" id="first_name" name="first_name" value="{{ old('first_name', $employee->first_name ?? '') }}" required>
        </div>
        <div>
            <label class="form-label" for="last_name">Last Name</label>
            <input class="form-input" type="text" id="last_name" name="last_name" value="{{ old('last_name', $employee->last_name ?? '') }}" required>
        </div>
        <div>
            <label class="form-label" for="position">Position</label>
            <input class="form-input" type="text" id="position" name="position" value="{{ old('position', $employee->position ?? '') }}" required>
        </div>
        <div>
            <label class="form-label" for="contact_number">Contact Number</label>
            <input class="form-input" type="text" id="contact_number" name="contact_number" value="{{ old('contact_number', $employee->contact_number ?? '') }}">
        </div>
        <div>
            <label class="form-label" for="specialty">Specialty</label>
            <input class="form-input" type="text" id="specialty" name="specialty" value="{{ old('specialty', $employee->specialty ?? '') }}">
        </div>
        <div>
            <label class="form-label" for="shift">Shift</label>
            <input class="form-input" type="text" id="shift" name="shift" value="{{ old('shift', $employee->shift ?? '') }}">
        </div>
        <div>
            <label class="form-label" for="rate_per_hour">Rate Per Hour</label>
            <input class="form-input" type="number" step="0.01" min="0" id="rate_per_hour" name="rate_per_hour" value="{{ old('rate_per_hour', $employee->rate_per_hour ?? '') }}">
        </div>
        <div>
            <label class="form-label" for="salary">Salary</label>
            <input class="form-input" type="number" step="0.01" min="0" id="salary" name="salary" value="{{ old('salary', $employee->salary ?? '') }}">
        </div>
    </div>

    <div class="form-actions">
        <a href="{{ route('employees.index') }}" class="btn-secondary">Cancel</a>
        <button type="submit" class="btn-primary">{{ $button }}</button>
    </div>
</form>
