@extends('layouts.app')

@section('content')

<h3>Apply Leave</h3>

<form action="{{ url('leave/store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Employee</label>
        <select name="employee_id" class="form-control">
            <option value="">Select Employee</option>
            @foreach($employees as $emp)
                <option value="{{ $emp->id }}">{{ $emp->name }}</option>
            @endforeach
        </select>
        @error('employee_id')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label>From Date</label>
        <input type="date" name="from_date" class="form-control">
        @error('from_date')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label>To Date</label>
        <input type="date" name="to_date" class="form-control">
        @error('to_date')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label>Reason</label>
        <textarea name="reason" class="form-control"></textarea>
        @error('reason')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <button class="btn btn-primary">Apply</button>
</form>
@endsection
