@csrf

<div class="mb-3">
    <label for="name" class="form-label">Name</label>
    <input type="text" name="name" id="name"
           class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $employee->name ?? '') }}">
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input type="email" name="email" id="email"
           class="form-control @error('email') is-invalid @enderror"
           value="{{ old('email', $employee->email ?? '') }}">
    @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="position" class="form-label">Position</label>
    <input type="text" name="position" id="position"
           class="form-control @error('position') is-invalid @enderror"
           value="{{ old('position', $employee->position ?? '') }}">
    @error('position')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="department" class="form-label">Department</label>
    <input type="text" name="department" id="department"
           class="form-control @error('department') is-invalid @enderror"
           value="{{ old('department', $employee->department ?? '') }}">
    @error('department')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="salary" class="form-label">Salary</label>
    <input type="number" step="0.01" min="0" name="salary" id="salary"
           class="form-control @error('salary') is-invalid @enderror"
           value="{{ old('salary', $employee->salary ?? '') }}">
    @error('salary')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<button type="submit" class="btn btn-primary">Save</button>
<a href="{{ route('employees.index') }}" class="btn btn-secondary">Cancel</a>
