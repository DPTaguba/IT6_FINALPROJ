@extends('layouts.app')

@section('title', 'Payment Details')

@section('content')
<div class="space-y-6">
    <div class="hero-card">
        <div>
            <p class="eyebrow">Payment record</p>
            <h2 class="hero-card__title">{{ $payment->jobOrder->reference_number ?? ('JO #' . $payment->jobOrder->id) }}</h2>
            <p class="hero-card__text">{{ $payment->jobOrder->customer->name }} • {{ $payment->jobOrder->vehicle->license_plate }}</p>
        </div>
        <div class="hero-card__chips">
            <span class="metric-chip">PHP {{ number_format($payment->amount, 2) }}</span>
            <span class="metric-chip">{{ $payment->payment_method }}</span>
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-[1fr,1.2fr]">
        <div class="surface-card">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Payment details</p>
                    <h3>Billing summary</h3>
                </div>
                <a href="{{ route('payments.edit', $payment) }}" class="btn-secondary">Edit</a>
            </div>
            <dl class="detail-list">
                <div><dt>Payment Date</dt><dd>{{ $payment->payment_date?->format('M d, Y') }}</dd></div>
                <div><dt>Method</dt><dd>{{ $payment->payment_method }}</dd></div>
                <div><dt>Notes</dt><dd>{{ $payment->notes ?: 'No notes available.' }}</dd></div>
            </dl>
        </div>

        <div class="surface-card">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Linked services</p>
                    <h3>Job order items</h3>
                </div>
            </div>
            <div class="table-shell">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Service</th>
                            <th>Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($payment->jobOrder->services as $service)
                            <tr>
                                <td>{{ $service->name }}</td>
                                <td>PHP {{ number_format($service->pivot->price, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="empty-cell">No services linked.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
