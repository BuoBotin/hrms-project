<?php

namespace App\Notifications;

use App\Models\Employee;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewEmployeeJoined extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public Employee $employee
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
            ->subject('New Employee Joined')
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('A new employee has joined the company!')
            ->line('Name: ' . $this->employee->user->name)
            ->line('Position: ' . ($this->employee->position ?? 'N/A'))
            ->line('Department: ' . ($this->employee->department?->name ?? 'N/A'))
            ->line('Join Date: ' . $this->employee->hire_date?->format('M d, Y'))
            ->action('View Profile', route('employees.show', $this->employee))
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
            'type' => 'new_employee',
            'title' => 'New Employee Joined',
            'message' => $this->employee->user->name . ' joined as ' . ($this->employee->position ?? 'Employee'),
            'icon' => 'user',
            'color' => 'blue',
            'url' => route('employees.show', $this->employee),
            'employee_id' => $this->employee->id,
        ];
    }
}
