<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PostRepostedNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    protected $reposter;
    protected $originalPost;

    public function __construct($reposter, $originalPost)
    {
        $this->reposter = $reposter;
        $this->originalPost = $originalPost;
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

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toDatabase($notifiable)
    {
        return [
            'type' => 'repost',
            'message' => "{$this->reposter->name} reposted your post",
            'reposter_id' => $this->reposter->id,
            'post_id' => $this->originalPost->id,
        ];
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            'type' => 'repost',
            'message' => "{$this->reposter->name} reposted your post",
            'reposter_id' => $this->reposter->id,
            'reposter_name' => $this->reposter->name,
            'post_id' => $this->originalPost->id,
        ];
    }
}
