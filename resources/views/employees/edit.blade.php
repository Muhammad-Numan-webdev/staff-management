@extends('layouts.app')

@section('title', 'Edit Employee')

@section('content')
    <h1 class="h3 mb-4">Edit Employee: {{ $employee->name }}</h1>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('employees.update', $employee) }}" method="POST">
                @method('PUT')
                @include('employees._form')
            </form>
        </div>
    </div>
@endsection
