@extends('layouts.app')

@section('title', 'Services')

@section('content')
<div class="space-y-6">
    <div class="section-heading">
        <div>
            <p class="eyebrow">Service catalog</p>
            <h2>Organize billable repair and maintenance work.</h2>
        </div>
        <a href="{{ route('services.create') }}" class="btn-primary">Add Service</a>
    </div>

    <div class="surface-card">
        <div class="table-shell">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Service</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Duration</th>
                        <th>Used In</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($services as $service)
                        <tr>
                            <td>
                                <strong>{{ $service->name }}</strong>
                                <div class="cell-subtext">{{ $service->description ?: 'No description provided' }}</div>
                            </td>
                            <td>{{ $service->category }}</td>
                            <td>PHP {{ number_format($service->price, 2) }}</td>
                            <td>{{ $service->duration_minutes }} min</td>
                            <td>{{ $service->job_orders_count }} job order(s)</td>
                            <td class="table-actions">
                                <a href="{{ route('services.show', $service) }}">View</a>
                                <a href="{{ route('services.edit', $service) }}">Edit</a>
                                <form action="{{ route('services.destroy', $service) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Delete this service?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="empty-cell">No services found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $services->links() }}</div>
    </div>
</div>
@endsection
