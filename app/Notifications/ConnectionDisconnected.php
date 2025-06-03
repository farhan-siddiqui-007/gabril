<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ConnectionDisconnected extends Notification
{
    use Queueable;

    private $user;
    private $userToBeNotified;
    public function __construct($user, $userToBeNotified)
    {
        $this->user = $user;
        $this->userToBeNotified = $userToBeNotified;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'type' => 'connection_disconnected',
            'message' => "{$this->user->name}  has been disconnected with you.",
            'disconnected_by' => $this->user->id,
        ];
    }

    public function toArray($notifiable)
    {
        return [
            'type' => 'connection_disconnected',
            'message' => "{$this->user->name}  has been disconnected with you.",
            'disconnected_by' => $this->user->id,
        ];
    }
}
