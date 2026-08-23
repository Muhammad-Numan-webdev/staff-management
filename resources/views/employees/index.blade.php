@extends('layouts.app')

@section('title', 'All Employees')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Employees</h1>
        <a href="{{ route('employees.create') }}" class="btn btn-primary">+ Add Employee</a>
    </div>

    <form method="GET" action="{{ route('employees.index') }}" class="row g-2 mb-3">
        <div class="col-auto">
            <input type="text" name="search" value="{{ $search }}" class="form-control"
                   placeholder="Search by name or email">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-outline-secondary">Search</button>
        </div>
        @if($search)
            <div class="col-auto">
                <a href="{{ route('employees.index') }}" class="btn btn-outline-danger">Clear</a>
            </div>
        @endif
    </form>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Position</th>
                        <th>Department</th>
                        <th>Salary</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($employees as $employee)
                        <tr>
                            <td>{{ $employee->id }}</td>
                            <td>{{ $employee->name }}</td>
                            <td>{{ $employee->email }}</td>
                            <td>{{ $employee->position ?? '—' }}</td>
                            <td>{{ $employee->department ?? '—' }}</td>
                            <td>{{ $employee->salary ? number_format($employee->salary, 2) : '—' }}</td>
                            <td class="text-end">
                                <a href="{{ route('employees.show', $employee) }}"
                                   class="btn btn-sm btn-info text-white">View</a>
                                <a href="{{ route('employees.edit', $employee) }}"
                                   class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('employees.destroy', $employee) }}" method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Delete this employee?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">No employees found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $employees->links() }}
    </div>
@endsection
