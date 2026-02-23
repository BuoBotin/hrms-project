<?php

namespace App\Notifications;

use App\Models\LeaveRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LeaveRequestSubmitted extends Notification implements ShouldQueue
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
            ->subject('New Leave Request Submitted')
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line($this->leaveRequest->employee->user->name . ' has submitted a new leave request.')
            ->line('Leave Type: ' . $this->leaveRequest->leaveType->name)
            ->line('Duration: ' . $this->leaveRequest->total_days . ' days')
            ->line('Dates: ' . $this->leaveRequest->start_date->format('M d, Y') . ' - ' . $this->leaveRequest->end_date->format('M d, Y'))
            ->action('Review Request', url('/leaves/approval'))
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
            'type' => 'leave_submitted',
            'title' => 'New Leave Request',
            'message' => $this->leaveRequest->employee->user->name . ' submitted a leave request for ' . $this->leaveRequest->total_days . ' days',
            'icon' => 'document',
            'color' => 'yellow',
            'url' => route('leaves.approval'),
            'leave_request_id' => $this->leaveRequest->id,
        ];
    }
}
