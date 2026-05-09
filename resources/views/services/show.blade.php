@extends('layouts.app')

@section('title', 'Service Details')

@section('content')
<div class="space-y-6">
    <div class="hero-card">
        <div>
            <p class="eyebrow">Service profile</p>
            <h2 class="hero-card__title">{{ $service->name }}</h2>
            <p class="hero-card__text">{{ $service->category }} • {{ $service->duration_minutes }} minutes</p>
        </div>
        <div class="hero-card__chips">
            <span class="metric-chip">PHP {{ number_format($service->price, 2) }}</span>
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-[1fr,1.2fr]">
        <div class="surface-card">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Catalog details</p>
                    <h3>Description</h3>
                </div>
                <a href="{{ route('services.edit', $service) }}" class="btn-secondary">Edit</a>
            </div>
            <p class="text-sm text-slate-600">{{ $service->description ?: 'No description available.' }}</p>
        </div>

        <div class="surface-card">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Usage</p>
                    <h3>Job orders using this service</h3>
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
                        @forelse ($service->jobOrders as $jobOrder)
                            <tr>
                                <td><a href="{{ route('job-orders.show', $jobOrder) }}">{{ $jobOrder->reference_number ?? 'Pending number' }}</a></td>
                                <td>{{ $jobOrder->customer->name }}</td>
                                <td>{{ $jobOrder->vehicle->year }} {{ $jobOrder->vehicle->make }} {{ $jobOrder->vehicle->model }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="empty-cell">This service has not been used yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
