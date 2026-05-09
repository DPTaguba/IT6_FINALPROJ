@extends('layouts.app')

@section('title', 'Add Vehicle')

@section('content')
<div class="surface-card space-y-6">
    <div class="section-heading">
        <div>
            <p class="eyebrow">Vehicle registration</p>
            <h2>Record a customer vehicle for future job orders.</h2>
        </div>
    </div>

    @include('vehicles._form', [
        'action' => route('vehicles.store'),
        'button' => 'Save Vehicle',
    ])
</div>
@endsection
