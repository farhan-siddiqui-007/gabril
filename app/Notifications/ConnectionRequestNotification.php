<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ConnectionRequestNotification extends Notification
{
    use Queueable;

    protected $sender;

    public function __construct($sender)
    {
        $this->sender = $sender;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'type' => 'connection_request_sent',
            'message' => "{$this->sender->name} sent you a connection request.",
            'sender_id' => $this->sender->id,
        ];
    }


    public function toArray($notifiable)
    {
        return [
            'type' => 'connection_request_sent',
            'message' => "{$this->sender->name} sent you a connection request.",
            'sender_id' => $this->sender->id,
        ];
    }
}
