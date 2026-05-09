@extends('layouts.app')

@section('title', 'Add Inventory Item')

@section('content')
<div class="surface-card space-y-6">
    <div class="section-heading">
        <div>
            <p class="eyebrow">Parts intake</p>
            <h2>Log a new inventory record.</h2>
        </div>
    </div>

    @include('inventory._form', [
        'action' => route('inventory.store'),
        'button' => 'Save Inventory Item',
    ])
</div>
@endsection
