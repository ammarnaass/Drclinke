<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AppointmentScheduledNotification extends Notification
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
            ->subject(__('Appointment Scheduled'))
            ->line(__('An appointment has been scheduled.'))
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
            'patient_id' => $appointment->patient_id,
            'doctor_id' => $appointment->doctor_id,
            'scheduled_start' => $appointment->scheduled_start?->toIso8601String(),
            'scheduled_end' => $appointment->scheduled_end?->toIso8601String(),
        ];
    }
}
