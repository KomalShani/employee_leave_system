@extends('layouts.app')

@section('content')
    <h3>Leave Module</h3>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Employee</th>
                <th>Dates</th>
                <th>Reason</th>
                <th>Status</th>
                <th width="200">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($leaves as $leave)
            <tr>
                <td>{{ $leave->employee->name }}</td>
                <td>{{ $leave->from_date }} → {{ $leave->to_date }}</td>
                <td>{{ $leave->reason }}</td>
                <td>
                    <span class="badge bg-{{ 
                        $leave->status == 'approved' ? 'success' : 
                        ($leave->status == 'rejected' ? 'danger' : 'warning') 
                    }}">
                        {{ ucfirst($leave->status) }}
                    </span>
                </td>
                <td>
                    <a href="{{ url('admin/leaves/'.$leave->id.'/approved') }}" class="btn btn-success btn-sm">Approve</a>
                    <a href="{{ url('admin/leaves/'.$leave->id.'/rejected') }}" class="btn btn-danger btn-sm">Reject</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection
