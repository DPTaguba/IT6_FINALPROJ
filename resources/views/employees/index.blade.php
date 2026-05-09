@extends('layouts.app')

@section('title', 'Employees')

@section('content')
<div class="space-y-6">
    <div class="section-heading">
        <div>
            <p class="eyebrow">Staff records</p>
            <h2>Manage mechanics, cashiers, and shop personnel.</h2>
        </div>
        <a href="{{ route('employees.create') }}" class="btn-primary">Add Employee</a>
    </div>

    <div class="surface-card">
        <div class="table-shell">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Position</th>
                        <th>Contact</th>
                        <th>Specialty</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($employees as $employee)
                        <tr>
                            <td><strong>{{ $employee->full_name }}</strong></td>
                            <td>{{ $employee->position }}</td>
                            <td>{{ $employee->contact_number ?: 'N/A' }}</td>
                            <td>{{ $employee->specialty ?: 'N/A' }}</td>
                            <td class="table-actions">
                                <a href="{{ route('employees.show', $employee) }}">View</a>
                                <a href="{{ route('employees.edit', $employee) }}">Edit</a>
                                <form action="{{ route('employees.destroy', $employee) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Delete this employee?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="empty-cell">No employees found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $employees->links() }}</div>
    </div>
</div>
@endsection
