@extends('layouts.app')

@section('title', 'Customers')

@section('content')
<div class="space-y-6">
    <div class="section-heading">
        <div>
            <p class="eyebrow">Customer profiles</p>
            <h2>Track vehicle owners and service history.</h2>
        </div>
        <a href="{{ route('customers.create') }}" class="btn-primary">Add Customer</a>
    </div>

    <div class="surface-card">
        <div class="table-shell">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Vehicles</th>
                        <th>Job Orders</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                        <tr>
                            <td>
                                <strong>{{ $customer->name }}</strong>
                                <div class="cell-subtext">{{ $customer->city ?: 'No city provided' }}</div>
                            </td>
                            <td>{{ $customer->email }}</td>
                            <td>{{ $customer->phone }}</td>
                            <td>{{ $customer->vehicles_count }}</td>
                            <td>{{ $customer->job_orders_count }}</td>
                            <td class="table-actions">
                                <a href="{{ route('customers.show', $customer) }}">View</a>
                                <a href="{{ route('customers.edit', $customer) }}">Edit</a>
                                <form action="{{ route('customers.destroy', $customer) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Delete this customer?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-cell">No customers found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap">{{ $customers->links() }}</div>
    </div>
</div>
@endsection
