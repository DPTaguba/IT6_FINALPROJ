@extends('layouts.app')

@section('title', 'Create Job Order')

@section('content')
<div class="surface-card space-y-6">
    <div class="section-heading">
        <div>
            <p class="eyebrow">Service intake</p>
            <h2>Create a new repair job order.</h2>
        </div>
    </div>

    @include('job-orders._form', [
        'action' => route('job-orders.store'),
        'button' => 'Save Job Order',
    ])
</div>
@endsection
