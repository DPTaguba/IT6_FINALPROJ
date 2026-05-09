@extends('layouts.app')

@section('title', 'Edit Job Order')

@section('content')
<div class="surface-card space-y-6">
    <div class="section-heading">
        <div>
            <p class="eyebrow">Workflow maintenance</p>
            <h2>Update {{ $jobOrder->reference_number ?? 'job order' }}.</h2>
        </div>
    </div>

    @include('job-orders._form', [
        'action' => route('job-orders.update', $jobOrder),
        'method' => 'PUT',
        'button' => 'Update Job Order',
    ])
</div>
@endsection
