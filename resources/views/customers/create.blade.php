@extends('layouts.app')

@section('title', 'Add Customer')

@section('content')
<div class="surface-card space-y-6">
    <div class="section-heading">
        <div>
            <p class="eyebrow">Customer intake</p>
            <h2>Create a customer profile for shop records.</h2>
        </div>
    </div>

    @include('customers._form', [
        'action' => route('customers.store'),
        'button' => 'Save Customer',
    ])
</div>
@endsection
