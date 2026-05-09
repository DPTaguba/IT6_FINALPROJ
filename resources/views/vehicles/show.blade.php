@extends('layouts.app')

@section('title', 'Vehicle Details')

@section('content')
<div class="space-y-6">
    <div class="hero-card">
        <div>
            <p class="eyebrow">Vehicle profile</p>
            <h2 class="hero-card__title">{{ $vehicle->year }} {{ $vehicle->make }} {{ $vehicle->model }}</h2>
            <p class="hero-card__text">Plate {{ $vehicle->license_plate }} • Owned by {{ $vehicle->customer->name }}</p>
        </div>
        <div class="hero-card__chips">
            <span class="metric-chip">Mileage: {{ $vehicle->mileage ? number_format($vehicle->mileage, 0) . ' km' : 'N/A' }}</span>
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-[1fr,1.2fr]">
        <div class="surface-card">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Vehicle details</p>
                    <h3>Registration data</h3>
                </div>
                <a href="{{ route('vehicles.edit', $vehicle) }}" class="btn-secondary">Edit</a>
            </div>
            <dl class="detail-list">
                <div><dt>VIN</dt><dd>{{ $vehicle->vin ?: 'Not provided' }}</dd></div>
                <div><dt>Color</dt><dd>{{ $vehicle->color ?: 'Not provided' }}</dd></div>
                <div><dt>Owner</dt><dd>{{ $vehicle->customer->name }}</dd></div>
                <div><dt>Notes</dt><dd>{{ $vehicle->notes ?: 'No notes yet.' }}</dd></div>
            </dl>
        </div>

        <div class="surface-card">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Repair history</p>
                    <h3>Linked job orders</h3>
                </div>
            </div>
            <div class="table-shell">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Reference</th>
                            <th>Status</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($vehicle->jobOrders as $jobOrder)
                            <tr>
                                <td><a href="{{ route('job-orders.show', $jobOrder) }}">{{ $jobOrder->reference_number ?? 'Pending number' }}</a></td>
                                <td><span class="status-pill status-pill--{{ str_replace('_', '-', $jobOrder->status) }}">{{ str($jobOrder->status)->replace('_', ' ')->title() }}</span></td>
                                <td>PHP {{ number_format($jobOrder->total_cost ?? 0, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="empty-cell">No job orders recorded.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
