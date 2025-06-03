<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ConnectionRequestRejected extends Notification
{
    use Queueable;

    protected $receiver;

    public function __construct($receiver)
    {
        $this->receiver = $receiver;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'type' => 'connection_request_declined',
            'message' => "{$this->receiver->name}  has declined your connection request.",
            'receiver_id' => $this->receiver->id,
        ];
    }

    public function toArray($notifiable)
    {
        return [
            'type' => 'connection_request_declined',
            'message' => "{$this->receiver->name}  has declined your connection request.",
            'receiver_id' => $this->receiver->id,
        ];
    }

}
