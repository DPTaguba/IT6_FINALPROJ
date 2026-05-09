@extends('layouts.app')

@section('title', 'Add Employee')

@section('content')
<div class="surface-card space-y-6">
    <div class="section-heading">
        <div>
            <p class="eyebrow">Staff onboarding</p>
            <h2>Add a new employee record.</h2>
        </div>
    </div>

    @include('employees._form', [
        'action' => route('employees.store'),
        'button' => 'Save Employee',
    ])
</div>
@endsection
