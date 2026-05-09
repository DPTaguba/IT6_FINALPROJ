<x-app-layout>
    <div class="space-y-8">
        <section class="hero-card">
            <div>
                <p class="eyebrow">Shop overview</p>
                <h2 class="hero-card__title">Keep customer records, repair progress, and payments synchronized.</h2>
                <p class="hero-card__text">
                    This dashboard follows the Auto Works repair shop reference by focusing on internal job orders, assigned staff, parts, and payment tracking.
                </p>
            </div>
            <div class="hero-card__chips">
                <span class="metric-chip">Revenue: PHP {{ number_format($stats['revenue'], 2) }}</span>
                <span class="metric-chip">Active records: {{ $stats['customers'] + $stats['vehicles'] + $stats['jobOrders'] }}</span>
            </div>
        </section>

        <section class="stats-grid">
            <article class="stat-card"><span>Customers</span><strong>{{ $stats['customers'] }}</strong></article>
            <article class="stat-card"><span>Vehicles</span><strong>{{ $stats['vehicles'] }}</strong></article>
            <article class="stat-card"><span>Employees</span><strong>{{ $stats['employees'] }}</strong></article>
            <article class="stat-card"><span>Services</span><strong>{{ $stats['services'] }}</strong></article>
            <article class="stat-card"><span>Inventory Items</span><strong>{{ $stats['inventoryItems'] }}</strong></article>
            <article class="stat-card"><span>Job Orders</span><strong>{{ $stats['jobOrders'] }}</strong></article>
            <article class="stat-card"><span>Payments</span><strong>{{ $stats['payments'] }}</strong></article>
            <article class="stat-card"><span>Total Revenue</span><strong>PHP {{ number_format($stats['revenue'], 2) }}</strong></article>
        </section>

        <section class="grid gap-6 xl:grid-cols-[1.5fr,1fr]">
            <div class="surface-card">
                <div class="section-heading">
                    <div>
                        <p class="eyebrow">Latest activity</p>
                        <h3>Recent job orders</h3>
                    </div>
                    <a href="{{ route('job-orders.index') }}" class="btn-secondary">Open all job orders</a>
                </div>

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
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentJobOrders as $jobOrder)
                                <tr>
                                    <td><a href="{{ route('job-orders.show', $jobOrder) }}">{{ $jobOrder->reference_number ?? 'Pending number' }}</a></td>
                                    <td>{{ $jobOrder->customer->name }}</td>
                                    <td>{{ $jobOrder->vehicle->year }} {{ $jobOrder->vehicle->make }} {{ $jobOrder->vehicle->model }}</td>
                                    <td>{{ $jobOrder->employee?->full_name ?? 'Unassigned' }}</td>
                                    <td><span class="status-pill status-pill--{{ str_replace('_', '-', $jobOrder->status) }}">{{ str($jobOrder->status)->replace('_', ' ')->title() }}</span></td>
                                    <td>PHP {{ number_format($jobOrder->total_cost ?? 0, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="empty-cell">No job orders yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="surface-card">
                <div class="section-heading">
                    <div>
                        <p class="eyebrow">Quick actions</p>
                        <h3>Start daily operations</h3>
                    </div>
                </div>

                <div class="action-grid">
                    <a href="{{ route('customers.create') }}" class="action-tile">Register Customer</a>
                    <a href="{{ route('vehicles.create') }}" class="action-tile">Add Vehicle</a>
                    <a href="{{ route('job-orders.create') }}" class="action-tile">Create Job Order</a>
                    <a href="{{ route('payments.create') }}" class="action-tile">Record Payment</a>
                    <a href="{{ route('employees.create') }}" class="action-tile">Add Employee</a>
                    <a href="{{ route('inventory.create') }}" class="action-tile">Log Inventory Item</a>
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
