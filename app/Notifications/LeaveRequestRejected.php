<?php

namespace App\Notifications;

use App\Models\LeaveRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LeaveRequestRejected extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public LeaveRequest $leaveRequest
    ) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Leave Request Update')
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('Your leave request has been updated.')
            ->line('Leave Type: ' . $this->leaveRequest->leaveType->name)
            ->line('Duration: ' . $this->leaveRequest->total_days . ' days')
            ->line('Status: Rejected')
            ->line('Reason: ' . ($this->leaveRequest->approval_remarks ?? 'No reason provided'))
            ->line('Approved by: ' . $this->leaveRequest->approvedBy->name)
            ->action('View Details', url('/leaves/my-requests'))
            ->line('Thank you for using HRMS!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'leave_rejected',
            'title' => 'Leave Request Rejected',
            'message' => 'Your ' . $this->leaveRequest->leaveType->name . ' request was rejected',
            'icon' => 'x',
            'color' => 'red',
            'url' => route('leaves.my-requests'),
            'leave_request_id' => $this->leaveRequest->id,
        ];
    }
}
