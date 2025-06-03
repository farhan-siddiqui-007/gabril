<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ConnectionRequestAccepted extends Notification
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
            'type' => 'connection_request_accepted',
            'message' => "{$this->receiver->name}  has accepted your connection request.",
            'receiver_id' => $this->receiver->id,
        ];
    }

    public function toArray($notifiable)
    {
        return [
            'type' => 'connection_request_accepted',
            'message' => "{$this->receiver->name}  has accepted your connection request.",
            'receiver_id' => $this->receiver->id,
        ];
    }
}
