<?php

namespace App\Notifications;

use App\Models\LeaveRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LeaveRequestApproved extends Notification implements ShouldQueue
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
            ->subject('Leave Request Approved')
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('Great news! Your leave request has been approved.')
            ->line('Leave Type: ' . $this->leaveRequest->leaveType->name)
            ->line('Duration: ' . $this->leaveRequest->total_days . ' days')
            ->line('Dates: ' . $this->leaveRequest->start_date->format('M d, Y') . ' - ' . $this->leaveRequest->end_date->format('M d, Y'))
            ->line('Approved by: ' . $this->leaveRequest->approvedBy->name)
            ->line('Enjoy your time off!')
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
            'type' => 'leave_approved',
            'title' => 'Leave Request Approved',
            'message' => 'Your ' . $this->leaveRequest->leaveType->name . ' request has been approved',
            'icon' => 'check',
            'color' => 'green',
            'url' => route('leaves.my-requests'),
            'leave_request_id' => $this->leaveRequest->id,
        ];
    }
}
