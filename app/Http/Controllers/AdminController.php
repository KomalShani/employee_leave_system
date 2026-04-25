<?php

namespace App\Http\Controllers;

use App\Models\Leave;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $leaves = Leave::with('employee')->get();
        return view('admin.index', compact('leaves'));
    }

    public function updateStatus($id, $status)
    {
        $leave = Leave::findOrFail($id);
        $leave->status = $status;
        $leave->save();

        return back();
    }
}
