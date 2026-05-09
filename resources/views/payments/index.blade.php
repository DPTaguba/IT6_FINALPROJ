@extends('layouts.app')

@section('title', 'Payments')

@section('content')
<div class="space-y-6">
    <div class="section-heading">
        <div>
            <p class="eyebrow">Billing records</p>
            <h2>Track revenue and released job orders.</h2>
        </div>
        <a href="{{ route('payments.create') }}" class="btn-primary">Record Payment</a>
    </div>

    <div class="surface-card">
        <div class="table-shell">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Job Order</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Method</th>
                        <th>Amount</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payments as $payment)
                        <tr>
                            <td>{{ $payment->jobOrder->reference_number ?? ('JO #' . $payment->jobOrder->id) }}</td>
                            <td>{{ $payment->jobOrder->customer->name }}</td>
                            <td>{{ $payment->payment_date?->format('M d, Y') }}</td>
                            <td>{{ $payment->payment_method }}</td>
                            <td>PHP {{ number_format($payment->amount, 2) }}</td>
                            <td class="table-actions">
                                <a href="{{ route('payments.show', $payment) }}">View</a>
                                <a href="{{ route('payments.edit', $payment) }}">Edit</a>
                                <form action="{{ route('payments.destroy', $payment) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Delete this payment?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="empty-cell">No payments recorded.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $payments->links() }}</div>
    </div>
</div>
@endsection
