<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\User;
use App\Models\Post;

class PostCommentedNotification extends Notification
{
    use Queueable;

    public $commenter, $post;

    public function __construct(User $commenter, Post $post)
    {
        $this->commenter = $commenter;
        $this->post = $post;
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
            'type' => 'post_commented',
            'message' => "{$this->commenter->name} commented on your post.",
            'post_id' => $this->post->id,
        ];
    }

    public function toArray($notifiable)
    {
        return [
            'type' => 'post_commented',
            'message' => "{$this->commenter->name} commented on your post.",
            'post_id' => $this->post->id,
        ];
    }
}
