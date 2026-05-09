@extends('layouts.app')

@section('title', 'Inventory')

@section('content')
<div class="space-y-6">
    <div class="section-heading">
        <div>
            <p class="eyebrow">Parts inventory</p>
            <h2>Track stock levels and parts pricing.</h2>
        </div>
        <a href="{{ route('inventory.create') }}" class="btn-primary">Add Inventory Item</a>
    </div>

    <div class="surface-card">
        <div class="table-shell">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Part Name</th>
                        <th>Quantity</th>
                        <th>Unit Price</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($inventories as $item)
                        <tr>
                            <td>
                                <strong>{{ $item->part_name }}</strong>
                                <div class="cell-subtext">{{ $item->notes ?: 'No notes provided' }}</div>
                            </td>
                            <td>{{ $item->quantity }}</td>
                            <td>PHP {{ number_format($item->unit_price, 2) }}</td>
                            <td class="table-actions">
                                <a href="{{ route('inventory.show', $item) }}">View</a>
                                <a href="{{ route('inventory.edit', $item) }}">Edit</a>
                                <form action="{{ route('inventory.destroy', $item) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Delete this item?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="empty-cell">No inventory items found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $inventories->links() }}</div>
    </div>
</div>
@endsection
