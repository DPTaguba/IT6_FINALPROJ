@extends('layouts.app')

@section('title', 'Edit Service')

@section('content')
<div class="surface-card space-y-6">
    <div class="section-heading">
        <div>
            <p class="eyebrow">Service maintenance</p>
            <h2>Update {{ $service->name }}.</h2>
        </div>
    </div>

    @include('services._form', [
        'action' => route('services.update', $service),
        'method' => 'PUT',
        'button' => 'Update Service',
    ])
</div>
@endsection
