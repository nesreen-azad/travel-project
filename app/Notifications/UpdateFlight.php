<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class UpdateFlight extends Notification
{
    use Queueable;

    private $flight;

    private $content;

    /**
     * Create a new notification instance.
     */
    public function __construct($flight, $content)
    {
        $this->flight = $flight;
        $this->content = $content;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'flight' => $this->flight,
            'content' => $this->content,
        ];
    }
}
