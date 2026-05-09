@extends('layouts.app')

@section('title', 'Customer Details')

@section('content')
<div class="space-y-6">
    <div class="hero-card">
        <div>
            <p class="eyebrow">Customer profile</p>
            <h2 class="hero-card__title">{{ $customer->name }}</h2>
            <p class="hero-card__text">{{ $customer->email }} • {{ $customer->phone }}</p>
        </div>
        <div class="hero-card__chips">
            <span class="metric-chip">{{ $customer->vehicles->count() }} vehicle(s)</span>
            <span class="metric-chip">{{ $customer->jobOrders->count() }} job order(s)</span>
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-[1fr,1.2fr]">
        <div class="surface-card">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Contact details</p>
                    <h3>Profile information</h3>
                </div>
                <a href="{{ route('customers.edit', $customer) }}" class="btn-secondary">Edit</a>
            </div>

            <dl class="detail-list">
                <div><dt>Address</dt><dd>{{ $customer->address ?: 'Not provided' }}</dd></div>
                <div><dt>City</dt><dd>{{ $customer->city ?: 'Not provided' }}</dd></div>
                <div><dt>State</dt><dd>{{ $customer->state ?: 'Not provided' }}</dd></div>
                <div><dt>ZIP Code</dt><dd>{{ $customer->zip_code ?: 'Not provided' }}</dd></div>
                <div><dt>Notes</dt><dd>{{ $customer->notes ?: 'No notes yet.' }}</dd></div>
            </dl>
        </div>

        <div class="surface-card">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Owned vehicles</p>
                    <h3>Registered units</h3>
                </div>
            </div>

            <div class="table-shell">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Plate</th>
                            <th>Vehicle</th>
                            <th>Mileage</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($customer->vehicles as $vehicle)
                            <tr>
                                <td>{{ $vehicle->license_plate }}</td>
                                <td>{{ $vehicle->year }} {{ $vehicle->make }} {{ $vehicle->model }}</td>
                                <td>{{ $vehicle->mileage ? number_format($vehicle->mileage, 0) . ' km' : 'N/A' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="empty-cell">No vehicles registered.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="surface-card">
        <div class="section-heading">
            <div>
                <p class="eyebrow">Service history</p>
                <h3>Related job orders</h3>
            </div>
        </div>
        <div class="table-shell">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Vehicle</th>
                        <th>Assigned</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($customer->jobOrders as $jobOrder)
                        <tr>
                            <td><a href="{{ route('job-orders.show', $jobOrder) }}">{{ $jobOrder->reference_number ?? 'Pending number' }}</a></td>
                            <td>{{ $jobOrder->vehicle->year }} {{ $jobOrder->vehicle->make }} {{ $jobOrder->vehicle->model }}</td>
                            <td>{{ $jobOrder->employee?->full_name ?? 'Unassigned' }}</td>
                            <td><span class="status-pill status-pill--{{ str_replace('_', '-', $jobOrder->status) }}">{{ str($jobOrder->status)->replace('_', ' ')->title() }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="empty-cell">No job orders recorded.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
