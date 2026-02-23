<?php

namespace App\Notifications;

use App\Models\Goal;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class GoalDueSoon extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public Goal $goal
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
        $daysUntilDue = now()->diffInDays($this->goal->due_date, false);
        
        return (new MailMessage)
            ->subject('Goal Due Soon: ' . $this->goal->goal_name)
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('This is a reminder that your goal is due soon.')
            ->line('**Goal:** ' . $this->goal->goal_name)
            ->line('**Due Date:** ' . $this->goal->due_date->format('M d, Y'))
            ->line('**Days Remaining:** ' . $daysUntilDue)
            ->action('View Goal', route('goals.show', $this->goal))
            ->line('Make sure to update the status or complete your goal on time!')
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
            'type' => 'goal_due_soon',
            'title' => 'Goal Due Soon',
            'message' => $this->goal->goal_name . ' is due on ' . $this->goal->due_date->format('M d, Y'),
            'icon' => 'clock',
            'color' => 'yellow',
            'url' => route('goals.show', $this->goal),
            'goal_id' => $this->goal->id,
        ];
    }
}
