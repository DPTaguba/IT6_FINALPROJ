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
                @foreach ($customers as $customer)
                    <option value="{{ $customer->id }}" @selected(old('customer_id', $jobOrder->customer_id ?? '') == $customer->id)>{{ $customer->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label" for="vehicle_id">Vehicle</label>
            <select class="form-select" id="vehicle_id" name="vehicle_id" required data-selected="{{ old('vehicle_id', $jobOrder->vehicle_id ?? '') }}">
                <option value="">Select vehicle</option>
                @foreach (($vehicles ?? collect()) as $vehicle)
                    <option value="{{ $vehicle->id }}" @selected(old('vehicle_id', $jobOrder->vehicle_id ?? '') == $vehicle->id)>{{ $vehicle->year }} {{ $vehicle->make }} {{ $vehicle->model }} • {{ $vehicle->license_plate }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label" for="employee_id">Assigned Employee</label>
            <select class="form-select" id="employee_id" name="employee_id" required>
                <option value="">Select employee</option>
                @foreach ($employees as $employee)
                    <option value="{{ $employee->id }}" @selected(old('employee_id', $jobOrder->employee_id ?? '') == $employee->id)>{{ $employee->full_name }} • {{ $employee->position }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label" for="job_order_date">Service Date</label>
            <input class="form-input" type="datetime-local" id="job_order_date" name="job_order_date" value="{{ old('job_order_date', isset($jobOrder) && $jobOrder->job_order_date ? $jobOrder->job_order_date->format('Y-m-d\\TH:i') : '') }}" required>
        </div>
        <div>
            <label class="form-label" for="status">Status</label>
            <select class="form-select" id="status" name="status" required>
                @foreach (['received', 'in_progress' => 'In Progress', 'waiting_parts' => 'Waiting Parts', 'completed', 'released'] as $value => $label)
                    @php
                        $optionValue = is_int($value) ? $label : $value;
                        $optionLabel = is_int($value) ? str($label)->replace('_', ' ')->title() : $label;
                    @endphp
                    <option value="{{ $optionValue }}" @selected(old('status', $jobOrder->status ?? 'received') == $optionValue)>{{ $optionLabel }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label" for="labor_total">Labor Total</label>
            <input class="form-input" type="number" step="0.01" min="0" id="labor_total" name="labor_total" value="{{ old('labor_total', $jobOrder->labor_total ?? 0) }}">
        </div>
        <div>
            <label class="form-label" for="parts_total">Parts Total</label>
            <input class="form-input" type="number" step="0.01" min="0" id="parts_total" name="parts_total" value="{{ old('parts_total', $jobOrder->parts_total ?? 0) }}">
        </div>
    </div>

    <div>
        <label class="form-label" for="problem_description">Problem Description</label>
        <textarea class="form-textarea" id="problem_description" name="problem_description" rows="4" required>{{ old('problem_description', $jobOrder->problem_description ?? '') }}</textarea>
    </div>

    <div>
        <label class="form-label">Services Included</label>
        <div class="checkbox-grid">
            @foreach ($services as $service)
                <label class="checkbox-tile">
                    <input type="checkbox" name="services[]" value="{{ $service->id }}" @checked(in_array($service->id, old('services', isset($jobOrder) ? $jobOrder->services->pluck('id')->all() : [])))>
                    <span>
                        <strong>{{ $service->name }}</strong>
                        <small>{{ $service->category }} • PHP {{ number_format($service->price, 2) }}</small>
                    </span>
                </label>
            @endforeach
        </div>
    </div>

    <div>
        <label class="form-label" for="notes">Notes</label>
        <textarea class="form-textarea" id="notes" name="notes" rows="4">{{ old('notes', $jobOrder->notes ?? '') }}</textarea>
    </div>

    <div class="form-actions">
        <a href="{{ route('job-orders.index') }}" class="btn-secondary">Cancel</a>
        <button type="submit" class="btn-primary">{{ $button }}</button>
    </div>
</form>

@push('scripts')
<script>
    async function loadCustomerVehicles(customerId, selectedVehicleId = null) {
        const vehicleSelect = document.getElementById('vehicle_id');

        if (!customerId) {
            vehicleSelect.innerHTML = '<option value="">Select vehicle</option>';
            return;
        }

        const response = await fetch(`/customers/${customerId}/vehicles`);
        const vehicles = await response.json();

        vehicleSelect.innerHTML = '<option value="">Select vehicle</option>';

        vehicles.forEach((vehicle) => {
            const option = document.createElement('option');
            option.value = vehicle.id;
            option.textContent = `${vehicle.year} ${vehicle.make} ${vehicle.model} • ${vehicle.license_plate}`;

            if (String(selectedVehicleId) === String(vehicle.id)) {
                option.selected = true;
            }

            vehicleSelect.appendChild(option);
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        const customerSelect = document.getElementById('customer_id');
        const vehicleSelect = document.getElementById('vehicle_id');
        const selectedVehicleId = vehicleSelect.dataset.selected;

        if (customerSelect.value) {
            loadCustomerVehicles(customerSelect.value, selectedVehicleId);
        }

        customerSelect.addEventListener('change', (event) => {
            loadCustomerVehicles(event.target.value);
        });
    });
</script>
@endpush
