@extends('layouts.app')

@section('title', 'Employee Details')

@section('content')
<div class="space-y-6">
    <div class="hero-card">
        <div>
            <p class="eyebrow">Employee profile</p>
            <h2 class="hero-card__title">{{ $employee->full_name }}</h2>
            <p class="hero-card__text">{{ $employee->position }} • {{ $employee->contact_number ?: 'No contact number' }}</p>
        </div>
        <div class="hero-card__chips">
            <span class="metric-chip">Assigned orders: {{ $employee->jobOrders->count() }}</span>
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-[1fr,1.2fr]">
        <div class="surface-card">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Work profile</p>
                    <h3>Role details</h3>
                </div>
                <a href="{{ route('employees.edit', $employee) }}" class="btn-secondary">Edit</a>
            </div>
            <dl class="detail-list">
                <div><dt>Specialty</dt><dd>{{ $employee->specialty ?: 'Not provided' }}</dd></div>
                <div><dt>Shift</dt><dd>{{ $employee->shift ?: 'Not provided' }}</dd></div>
                <div><dt>Rate Per Hour</dt><dd>{{ $employee->rate_per_hour ? 'PHP ' . number_format($employee->rate_per_hour, 2) : 'Not set' }}</dd></div>
                <div><dt>Salary</dt><dd>{{ $employee->salary ? 'PHP ' . number_format($employee->salary, 2) : 'Not set' }}</dd></div>
            </dl>
        </div>

        <div class="surface-card">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Assignments</p>
                    <h3>Recent job orders</h3>
                </div>
            </div>
            <div class="table-shell">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Reference</th>
                            <th>Customer</th>
                            <th>Vehicle</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($employee->jobOrders as $jobOrder)
                            <tr>
                                <td><a href="{{ route('job-orders.show', $jobOrder) }}">{{ $jobOrder->reference_number ?? 'Pending number' }}</a></td>
                                <td>{{ $jobOrder->customer->name }}</td>
                                <td>{{ $jobOrder->vehicle->license_plate }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="empty-cell">No job orders assigned yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
