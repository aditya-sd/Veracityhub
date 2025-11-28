<?php
// app/Notifications/ServiceOutageNotification.php
namespace App\Notifications;

use App\Models\Incident;
use App\Models\Service;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ServiceOutageNotification extends Notification
{
    use Queueable;

    public function __construct(public Service $service, public Incident $incident) {}

    public function via($notifiable): array { return ['mail']; }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("⚠️ Service Outage: {$this->service->name}")
            ->line($this->incident->summary)
            ->line("Severity: {$this->incident->severity}")
            ->line("Opened: {$this->incident->opened_at->format('Y-m-d H:i:s')}")
            ->action('View Status Page', url('/status'))
            ->line('We will notify you when the service has recovered.');
    }
}

