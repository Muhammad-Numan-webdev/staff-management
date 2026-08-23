@extends('layouts.app')

@section('title', 'Employee Details')

@section('content')
    <h1 class="h3 mb-4">Employee Details</h1>

    <div class="card">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Name</dt>
                <dd class="col-sm-9">{{ $employee->name }}</dd>

                <dt class="col-sm-3">Email</dt>
                <dd class="col-sm-9">{{ $employee->email }}</dd>

                <dt class="col-sm-3">Position</dt>
                <dd class="col-sm-9">{{ $employee->position ?? '—' }}</dd>

                <dt class="col-sm-3">Department</dt>
                <dd class="col-sm-9">{{ $employee->department ?? '—' }}</dd>

                <dt class="col-sm-3">Salary</dt>
                <dd class="col-sm-9">{{ $employee->salary ? number_format($employee->salary, 2) : '—' }}</dd>

                <dt class="col-sm-3">Joined</dt>
                <dd class="col-sm-9">{{ $employee->created_at->format('M d, Y') }}</dd>
            </dl>
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('employees.edit', $employee) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('employees.index') }}" class="btn btn-secondary">Back to List</a>
    </div>
@endsection
