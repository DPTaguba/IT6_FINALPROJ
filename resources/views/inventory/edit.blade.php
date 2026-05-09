@extends('layouts.app')

@section('title', 'Edit Inventory Item')

@section('content')
<div class="surface-card space-y-6">
    <div class="section-heading">
        <div>
            <p class="eyebrow">Inventory maintenance</p>
            <h2>Update {{ $inventory->part_name }}.</h2>
        </div>
    </div>

    @include('inventory._form', [
        'action' => route('inventory.update', $inventory),
        'method' => 'PUT',
        'button' => 'Update Inventory Item',
    ])
</div>
@endsection
