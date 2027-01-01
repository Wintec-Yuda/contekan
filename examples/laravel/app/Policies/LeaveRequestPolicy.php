<?php

namespace App\Policies;

use App\Enums\LeaveStatus;
use App\Models\LeaveRequest;
use App\Models\User;

class LeaveRequestPolicy
{
    public function view(User $user, LeaveRequest $leaveRequest): bool
    {
        return $user->id === $leaveRequest->user_id || $user->role === 'admin';
    }

    public function delete(User $user, LeaveRequest $leaveRequest): bool
    {
        return $user->id === $leaveRequest->user_id && $leaveRequest->status === LeaveStatus::Pending;
    }

    public function review(User $user, LeaveRequest $leaveRequest): bool
    {
        return $user->role === 'admin' && $user->id !== $leaveRequest->user_id; // tidak boleh menyetujui punya sendiri
    }
}
