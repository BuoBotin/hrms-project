<?php

namespace App\Notifications;

use App\Models\Interview;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class InterviewScheduled extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public Interview $interview
    ) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $interview = $this->interview;
        
        return (new MailMessage)
            ->subject('Interview Invitation - ' . $interview->jobPosting->title)
            ->greeting('Hello ' . $this->interview->applicant->name . ',')
            ->line('Great news! We would like to invite you for an interview for the position of **' . $interview->jobPosting->title . '**.')
            ->line('**Interview Details:**')
            ->line('📅 Date: ' . $interview->scheduled_date->format('l, F d, Y'))
            ->line('🕐 Time: ' . $interview->scheduled_date->format('h:i A') . ' (' . $interview->duration_minutes . ' minutes)')
            ->line('📍 Location: ' . ($interview->location ?? 'To be confirmed'))
            ->line('📞 Type: ' . $interview->type_label)
            ->line('Please confirm your availability by replying to this email.')
            ->line('We look forward to speaking with you!')
            ->salutation('Best regards, HR Team');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'interview_scheduled',
            'title' => 'Interview Scheduled',
            'message' => 'Your interview for ' . $this->interview->jobPosting->title . ' is scheduled',
            'interview_id' => $this->interview->id,
        ];
    }
}
