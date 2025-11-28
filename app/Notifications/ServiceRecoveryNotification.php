<?php


// app/Notifications/ServiceRecoveryNotification.php
namespace App\Notifications;

use App\Models\Incident;
use App\Models\Service;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ServiceRecoveryNotification extends Notification
{
    use Queueable;

    public function __construct(public Service $service, public Incident $incident) {}

    public function via($notifiable): array { return ['mail']; }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("✅ Service Recovered: {$this->service->name}")
            ->line('The service is back to normal operation.')
            ->line("Incident: #{$this->incident->id}")
            ->line("Resolved: {$this->incident->resolved_at?->format('Y-m-d H:i:s')}")
            ->action('View Status Page', url('/status'));
    }
}
