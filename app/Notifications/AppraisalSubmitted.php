<?php

namespace App\Notifications;

use App\Models\Appraisal;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AppraisalSubmitted extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public Appraisal $appraisal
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
            ->subject('Performance Appraisal Submitted')
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('Your performance appraisal has been submitted by your reviewer.')
            ->line('**Type:** ' . $this->appraisal->type_label)
            ->line('**Review Period:** ' . $this->appraisal->review_period_start . ' to ' . $this->appraisal->review_period_end)
            ->line('Please review the appraisal and acknowledge it.')
            ->action('View Appraisal', route('appraisals.show', $this->appraisal))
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
            'type' => 'appraisal_submitted',
            'title' => 'Appraisal Submitted',
            'message' => 'Your ' . $this->appraisal->type_label . ' has been submitted',
            'icon' => 'document',
            'color' => 'blue',
            'url' => route('appraisals.show', $this->appraisal),
            'appraisal_id' => $this->appraisal->id,
        ];
    }
}
