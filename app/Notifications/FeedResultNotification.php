<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\FeedLog;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\DatabaseMessage;

class FeedResultNotification extends Notification
{
    use Queueable;

    protected $log;

    public function __construct(FeedLog $log)
    {
        $this->log = $log;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        $status = $this->log->status;
        $deviceName = $this->log->device->name ?? 'device';
        return (new MailMessage)
            ->subject("Feed {$status} — {$deviceName}")
            ->line("Pemberian pakan pada perangkat: {$deviceName}")
            ->line("Mode: {$this->log->mode}, Jumlah: {$this->log->amount}")
            ->line("Status: {$status}")
            ->line("Waktu: {$this->log->ran_at}?")
            ->line('Terima kasih.');
    }

    public function toDatabase($notifiable)
    {
        return [
            'feed_log_id' => $this->log->id,
            'device_id' => $this->log->device_id,
            'amount' => $this->log->amount,
            'mode' => $this->log->mode,
            'status' => $this->log->status,
            'message' => $this->log->response,
            'ran_at' => $this->log->ran_at,
        ];
    }
}