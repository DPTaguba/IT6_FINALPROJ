@extends('layouts.app')

@section('title', 'Edit Customer')

@section('content')
<div class="surface-card space-y-6">
    <div class="section-heading">
        <div>
            <p class="eyebrow">Customer maintenance</p>
            <h2>Update {{ $customer->name }}'s profile.</h2>
        </div>
    </div>

    @include('customers._form', [
        'action' => route('customers.update', $customer),
        'method' => 'PUT',
        'button' => 'Update Customer',
    ])
</div>
@endsection
