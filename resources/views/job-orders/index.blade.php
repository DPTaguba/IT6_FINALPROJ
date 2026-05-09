@extends('layouts.app')

@section('title', 'Job Orders')

@section('content')
<div class="space-y-6">
    <div class="section-heading">
        <div>
            <p class="eyebrow">Repair workflow</p>
            <h2>Monitor the full service cycle from intake to release.</h2>
        </div>
        <a href="{{ route('job-orders.create') }}" class="btn-primary">Create Job Order</a>
    </div>

    <div class="surface-card">
        <div class="table-shell">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Customer</th>
                        <th>Vehicle</th>
                        <th>Assigned</th>
                        <th>Status</th>
                        <th>Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($jobOrders as $jobOrder)
                        <tr>
                            <td><strong>{{ $jobOrder->reference_number ?? 'Pending number' }}</strong></td>
                            <td>{{ $jobOrder->customer->name }}</td>
                            <td>{{ $jobOrder->vehicle->license_plate }}</td>
                            <td>{{ $jobOrder->employee?->full_name ?? 'Unassigned' }}</td>
                            <td><span class="status-pill status-pill--{{ str_replace('_', '-', $jobOrder->status) }}">{{ str($jobOrder->status)->replace('_', ' ')->title() }}</span></td>
                            <td>PHP {{ number_format($jobOrder->total_cost ?? 0, 2) }}</td>
                            <td class="table-actions">
                                <a href="{{ route('job-orders.show', $jobOrder) }}">View</a>
                                <a href="{{ route('job-orders.edit', $jobOrder) }}">Edit</a>
                                <form action="{{ route('job-orders.destroy', $jobOrder) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Delete this job order?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="empty-cell">No job orders found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $jobOrders->links() }}</div>
    </div>
</div>
@endsection
