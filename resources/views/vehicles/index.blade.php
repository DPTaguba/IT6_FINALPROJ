@extends('layouts.app')

@section('title', 'Vehicles')

@section('content')
<div class="space-y-6">
    <div class="section-heading">
        <div>
            <p class="eyebrow">Vehicle registry</p>
            <h2>Keep every customer unit tied to the right owner.</h2>
        </div>
        <a href="{{ route('vehicles.create') }}" class="btn-primary">Add Vehicle</a>
    </div>

    <div class="surface-card">
        <div class="table-shell">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Plate</th>
                        <th>Vehicle</th>
                        <th>Owner</th>
                        <th>Color</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vehicles as $vehicle)
                        <tr>
                            <td><strong>{{ $vehicle->license_plate }}</strong></td>
                            <td>{{ $vehicle->year }} {{ $vehicle->make }} {{ $vehicle->model }}</td>
                            <td>{{ $vehicle->customer->name }}</td>
                            <td>{{ $vehicle->color ?: 'N/A' }}</td>
                            <td class="table-actions">
                                <a href="{{ route('vehicles.show', $vehicle) }}">View</a>
                                <a href="{{ route('vehicles.edit', $vehicle) }}">Edit</a>
                                <form action="{{ route('vehicles.destroy', $vehicle) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Delete this vehicle?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="empty-cell">No vehicles found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $vehicles->links() }}</div>
    </div>
</div>
@endsection
