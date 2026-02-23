<?php

namespace App\Notifications;

use App\Models\Payroll;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PayrollGenerated extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public Payroll $payroll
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
            ->subject('Payslip Available - ' . \Carbon\Carbon::create()->month($this->payroll->month)->format('F Y'))
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('Your payslip for ' . \Carbon\Carbon::create()->month($this->payroll->month)->format('F Y') . ' is now available.')
            ->line('Pay Period: ' . $this->payroll->pay_period_start->format('M d') . ' - ' . $this->payroll->pay_period_end->format('M d, Y'))
            ->line('Net Pay: $' . number_format($this->payroll->net_pay, 2))
            ->line('Pay Date: ' . $this->payroll->pay_date->format('M d, Y'))
            ->action('View Payslip', route('payroll.my-payslips'))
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
            'type' => 'payroll_generated',
            'title' => 'Payslip Available',
            'message' => 'Your payslip for ' . \Carbon\Carbon::create()->month($this->payroll->month)->format('F Y') . ' is ready',
            'icon' => 'money',
            'color' => 'green',
            'url' => route('payroll.my-payslips'),
            'payroll_id' => $this->payroll->id,
        ];
    }
}
