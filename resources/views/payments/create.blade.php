@extends('layouts.app')

@section('title', 'Record Payment')

@section('content')
<div class="surface-card space-y-6">
    <div class="section-heading">
        <div>
            <p class="eyebrow">Payment intake</p>
            <h2>Record a completed billing transaction.</h2>
        </div>
    </div>

    @include('payments._form', [
        'action' => route('payments.store'),
        'button' => 'Save Payment',
    ])
</div>
@endsection
