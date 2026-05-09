@extends('layouts.app')

@section('title', 'Add Service')

@section('content')
<div class="surface-card space-y-6">
    <div class="section-heading">
        <div>
            <p class="eyebrow">Service setup</p>
            <h2>Add a new repair or maintenance service.</h2>
        </div>
    </div>

    @include('services._form', [
        'action' => route('services.store'),
        'button' => 'Save Service',
    ])
</div>
@endsection
