@extends('layouts.app')

@section('title', 'Edit Payment')

@section('content')
<div class="surface-card space-y-6">
    <div class="section-heading">
        <div>
            <p class="eyebrow">Billing maintenance</p>
            <h2>Update payment record.</h2>
        </div>
    </div>

    @include('payments._form', [
        'action' => route('payments.update', $payment),
        'method' => 'PUT',
        'button' => 'Update Payment',
    ])
</div>
@endsection
