@extends('layouts.app')

@section('title', 'Inventory Details')

@section('content')
<div class="surface-card space-y-6">
    <div class="section-heading">
        <div>
            <p class="eyebrow">Inventory profile</p>
            <h2>{{ $inventory->part_name }}</h2>
        </div>
        <a href="{{ route('inventory.edit', $inventory) }}" class="btn-secondary">Edit</a>
    </div>

    <dl class="detail-list">
        <div><dt>Quantity</dt><dd>{{ $inventory->quantity }}</dd></div>
        <div><dt>Unit Price</dt><dd>PHP {{ number_format($inventory->unit_price, 2) }}</dd></div>
        <div><dt>Notes</dt><dd>{{ $inventory->notes ?: 'No notes available.' }}</dd></div>
    </dl>
</div>
@endsection
