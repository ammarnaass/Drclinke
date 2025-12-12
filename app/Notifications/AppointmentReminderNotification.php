<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AppointmentReminderNotification extends Notification
{
    use Queueable;

    public function __construct(public Appointment $appointment)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $appointment = $this->appointment;

        return (new MailMessage)
            ->subject(__('Appointment Reminder'))
            ->line(__('Reminder: you have an upcoming appointment.'))
            ->line(__('Patient: :name', ['name' => $appointment->patient->full_name]))
            ->line(__('Doctor: :name', ['name' => $appointment->doctor->name]))
            ->line(__('Date: :date', ['date' => $appointment->scheduled_start->format('Y-m-d H:i')]))
            ->action(__('View Appointments'), route('appointments.index'));
    }

    public function toArray(object $notifiable): array
    {
        $appointment = $this->appointment;

        return [
            'appointment_id' => $appointment->id,
            'scheduled_start' => $appointment->scheduled_start?->toIso8601String(),
        ];
    }
}
