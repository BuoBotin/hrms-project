<?php

namespace App\Notifications;

use App\Models\Applicant;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ApplicantStatusChanged extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public Applicant $applicant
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
        return (new MailMessage)
            ->subject('Application Status Update - ' . $this->applicant->jobPosting->title)
            ->greeting('Hello ' . $this->applicant->name . ',')
            ->line('Your application status for the position of **' . $this->applicant->jobPosting->title . '** has been updated.')
            ->line('**New Status:** ' . ucfirst($this->applicant->status))
            ->line('We will be in touch with you soon regarding the next steps.')
            ->line('Thank you for your interest in joining our team!')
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
            'type' => 'applicant_status_changed',
            'title' => 'Application Status Updated',
            'message' => 'Your application for ' . $this->applicant->jobPosting->title . ' is now ' . $this->applicant->status,
            'status' => $this->applicant->status,
        ];
    }
}
