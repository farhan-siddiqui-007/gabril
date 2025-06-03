<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\User;
use App\Models\Post;

class PostLikedNotification extends Notification
{
    use Queueable;

    public $liker, $post;

    public function __construct(User $liker, Post $post)
    {
        $this->liker = $liker;
        $this->post = $post;
    }


    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'type' => 'post_liked',
            'message' => "{$this->liker->name} liked your post.",
            'post_id' => $this->post->id,
        ];
    }

    public function toArray($notifiable)
    {
        return [
            'type' => 'post_liked',
            'message' => "{$this->liker->name} liked your post.",
            'post_id' => $this->post->id,
        ];
    }
}
