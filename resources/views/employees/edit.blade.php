@extends('layouts.app')

@section('title', 'Edit Employee')

@section('content')
<div class="surface-card space-y-6">
    <div class="section-heading">
        <div>
            <p class="eyebrow">Staff maintenance</p>
            <h2>Update {{ $employee->full_name }}.</h2>
        </div>
    </div>

    @include('employees._form', [
        'action' => route('employees.update', $employee),
        'method' => 'PUT',
        'button' => 'Update Employee',
    ])
</div>
@endsection
