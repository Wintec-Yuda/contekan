<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class LeaveRequestController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $leaveRequests = LeaveRequest::with('user')
            ->when($user->role !== 'admin', fn ($query) => $query->where('user_id', $user->id))
            ->latest('id')
            ->paginate(10);

        return view('leave-requests.index', ['leaveRequests' => $leaveRequests]);
    }

    public function show(LeaveRequest $leaveRequest)
    {
        Gate::authorize('view', $leaveRequest);

        return view('leave-requests.show', ['leaveRequest' => $leaveRequest]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'reason' => ['required', 'string', 'max:255'],
        ]);

        $request->user()->leaveRequests()->create($data);

        return redirect()->route('leave-requests.index')->with('success', 'Pengajuan dikirim.');
    }

    public function destroy(LeaveRequest $leaveRequest)
    {
        Gate::authorize('delete', $leaveRequest);

        $leaveRequest->delete();

        return redirect()->route('leave-requests.index')->with('success', 'Pengajuan dibatalkan.');
    }
}
