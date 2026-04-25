@extends('layouts.app')

@section('content')

@php
    $isEdit = isset($employee);
@endphp
    <h3>{{ $isEdit ? 'Edit Employee' : 'Add Employee' }}</h3>

    <form action="{{ $isEdit ? route('employees.update', $employee->id) : route('employees.store') }}" method="POST">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $employee->name ?? '') }}">
            @error('name')
                <div class="text-danger">{{ $message }}</div> 
            @enderror
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $employee->email ?? '') }}">
            @error('email')
                <div class="text-danger">{{ $message }}</div>   
            @enderror
        </div>
        <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone', $employee->phone ?? '') }}">
            @error('phone')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label>Department</label>
            <select name="department" class="form-control">
                <option value="">Select</option>
                <option value="HR" {{ old('department', $employee->department ?? '') == 'HR' ? 'selected' : '' }}>HR</option>
                <option value="IT" {{ old('department', $employee->department ?? '') == 'IT' ? 'selected' : '' }}>IT</option>
                <option value="Sales" {{ old('department', $employee->department ?? '') == 'Sales' ? 'selected' : '' }}>Sales</option>
            </select>
            @error('department')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <button class="btn btn-success">
            {{ $isEdit ? 'Update' : 'Save' }}
        </button>
    </form>
@endsection
