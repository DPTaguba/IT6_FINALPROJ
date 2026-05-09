@extends('layouts.app')

@section('title', 'Edit Vehicle')

@section('content')
<div class="surface-card space-y-6">
    <div class="section-heading">
        <div>
            <p class="eyebrow">Vehicle maintenance</p>
            <h2>Update {{ $vehicle->license_plate }} details.</h2>
        </div>
    </div>

    @include('vehicles._form', [
        'action' => route('vehicles.update', $vehicle),
        'method' => 'PUT',
        'button' => 'Update Vehicle',
    ])
</div>
@endsection
