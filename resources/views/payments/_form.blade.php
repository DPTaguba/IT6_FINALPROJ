<form action="{{ $action }}" method="POST" class="form-grid">
    @csrf
    @isset($method)
        @method($method)
    @endisset

    <div class="grid gap-5 md:grid-cols-2">
        <div>
            <label class="form-label" for="job_order_id">Job Order</label>
            <select class="form-select" id="job_order_id" name="job_order_id" required>
                <option value="">Select job order</option>
                @foreach ($jobOrders as $jobOrder)
                    <option value="{{ $jobOrder->id }}" @selected(old('job_order_id', $payment->job_order_id ?? '') == $jobOrder->id)>
                        {{ $jobOrder->reference_number ?? ('JO #' . $jobOrder->id) }} • {{ $jobOrder->customer->name }} • {{ $jobOrder->vehicle->license_plate }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label" for="payment_date">Payment Date</label>
            <input class="form-input" type="date" id="payment_date" name="payment_date" value="{{ old('payment_date', isset($payment) && $payment->payment_date ? $payment->payment_date->format('Y-m-d') : now()->format('Y-m-d')) }}" required>
        </div>
        <div>
            <label class="form-label" for="amount">Amount</label>
            <input class="form-input" type="number" step="0.01" min="0" id="amount" name="amount" value="{{ old('amount', $payment->amount ?? '') }}" required>
        </div>
        <div>
            <label class="form-label" for="payment_method">Payment Method</label>
            <input class="form-input" type="text" id="payment_method" name="payment_method" value="{{ old('payment_method', $payment->payment_method ?? '') }}" placeholder="Cash, Card, Bank Transfer" required>
        </div>
    </div>

    <div>
        <label class="form-label" for="notes">Notes</label>
        <textarea class="form-textarea" id="notes" name="notes" rows="4">{{ old('notes', $payment->notes ?? '') }}</textarea>
    </div>

    <div class="form-actions">
        <a href="{{ route('payments.index') }}" class="btn-secondary">Cancel</a>
        <button type="submit" class="btn-primary">{{ $button }}</button>
    </div>
</form>
