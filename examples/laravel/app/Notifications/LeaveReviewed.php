<?php

namespace App\Notifications;

use App\Models\LeaveRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class LeaveReviewed extends Notification
{
    use Queueable;

    public function __construct(public LeaveRequest $leaveRequest) {}

    public function via($notifiable): array
    {
        return ['database']; // tambah 'mail' untuk ikut dikirim lewat email
    }

    public function toArray($notifiable): array
    {
        return [
            'message' => "Cuti kamu {$this->leaveRequest->status->label()}",
            'url' => route('leave-requests.show', $this->leaveRequest),
        ];
    }
}
