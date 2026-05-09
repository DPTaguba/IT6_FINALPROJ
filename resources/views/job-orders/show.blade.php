@extends('layouts.app')

@section('title', 'Job Order Details')

@section('content')
<div class="space-y-6">
    <div class="hero-card">
        <div>
            <p class="eyebrow">Job order</p>
            <h2 class="hero-card__title">{{ $jobOrder->reference_number ?? 'Pending number' }}</h2>
            <p class="hero-card__text">{{ $jobOrder->customer->name }} • {{ $jobOrder->vehicle->year }} {{ $jobOrder->vehicle->make }} {{ $jobOrder->vehicle->model }}</p>
        </div>
        <div class="hero-card__chips">
            <span class="metric-chip">{{ $jobOrder->job_order_date?->format('M d, Y h:i A') }}</span>
            <span class="metric-chip">{{ str($jobOrder->status)->replace('_', ' ')->title() }}</span>
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-[1fr,1.2fr]">
        <div class="surface-card">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Work details</p>
                    <h3>Service summary</h3>
                </div>
                <a href="{{ route('job-orders.edit', $jobOrder) }}" class="btn-secondary">Edit</a>
            </div>
            <dl class="detail-list">
                <div><dt>Assigned Employee</dt><dd>{{ $jobOrder->employee?->full_name ?? 'Unassigned' }}</dd></div>
                <div><dt>Problem Description</dt><dd>{{ $jobOrder->problem_description ?: 'No problem description.' }}</dd></div>
                <div><dt>Notes</dt><dd>{{ $jobOrder->notes ?: 'No notes yet.' }}</dd></div>
                <div><dt>Labor Total</dt><dd>PHP {{ number_format($jobOrder->labor_total ?? 0, 2) }}</dd></div>
                <div><dt>Parts Total</dt><dd>PHP {{ number_format($jobOrder->parts_total ?? 0, 2) }}</dd></div>
                <div><dt>Grand Total</dt><dd>PHP {{ number_format($jobOrder->total_cost ?? 0, 2) }}</dd></div>
            </dl>
        </div>

        <div class="surface-card">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Services applied</p>
                    <h3>Selected service items</h3>
                </div>
            </div>
            <div class="table-shell">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Service</th>
                            <th>Category</th>
                            <th>Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($jobOrder->services as $service)
                            <tr>
                                <td>{{ $service->name }}</td>
                                <td>{{ $service->category }}</td>
                                <td>PHP {{ number_format($service->pivot->price, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="empty-cell">No services attached.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="surface-card">
        <div class="section-heading">
            <div>
                <p class="eyebrow">Payment</p>
                <h3>Billing record</h3>
            </div>
            @if ($jobOrder->payment)
                <a href="{{ route('payments.show', $jobOrder->payment) }}" class="btn-secondary">View Payment</a>
            @else
                <a href="{{ route('payments.create') }}" class="btn-primary">Record Payment</a>
            @endif
        </div>

        @if ($jobOrder->payment)
            <dl class="detail-list">
                <div><dt>Payment Date</dt><dd>{{ $jobOrder->payment->payment_date?->format('M d, Y') }}</dd></div>
                <div><dt>Amount</dt><dd>PHP {{ number_format($jobOrder->payment->amount, 2) }}</dd></div>
                <div><dt>Method</dt><dd>{{ $jobOrder->payment->payment_method }}</dd></div>
                <div><dt>Notes</dt><dd>{{ $jobOrder->payment->notes ?: 'No payment notes.' }}</dd></div>
            </dl>
        @else
            <p class="text-sm text-slate-600">No payment has been recorded for this job order yet.</p>
        @endif
    </div>
</div>
@endsection
