<?php

namespace App\Http\Controllers;

use App\Enums\LeaveStatus;
use App\Models\LeaveRequest;
use App\Notifications\LeaveReviewed;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class LeaveReviewController extends Controller
{
    public function update(Request $request, LeaveRequest $leaveRequest)
    {
        Gate::authorize('review', $leaveRequest);

        $data = $request->validate([
            'status' => ['required', 'in:approved,rejected'],
            'review_note' => ['nullable', 'required_if:status,rejected', 'string', 'max:255'],
        ]);

        $updated = LeaveRequest::whereKey($leaveRequest->id)
            ->where('status', LeaveStatus::Pending->value) // hanya yang belum diputuskan
            ->update([
                'status' => $data['status'],
                'review_note' => $data['review_note'] ?? null,
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);

        if ($updated === 0) {
            return back()->withErrors(['status' => 'Pengajuan ini sudah diputuskan.']);
        }

        $leaveRequest->user->notify(new LeaveReviewed($leaveRequest->fresh())); // beri tahu pemohonnya

        return back()->with('success', 'Keputusan disimpan.');
    }
}
