<?php

namespace App\Notifications;

use App\Models\Comment;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CommentRepliedNotification extends Notification
{
    use Queueable;

    public $replier, $comment;

    public function __construct(User $replier, Comment $comment)
    {
        $this->replier = $replier;
        $this->comment = $comment;
    }

     public function via($notifiable)
    {
        return ['database'];
    }

     public function toDatabase($notifiable)
    {
        return [
            'type' => 'comment_replied',
            'message' => "{$this->replier->name} replied to your comment.",
            'comment_id' => $this->comment->id,
            'post_id' => $this->comment->post_id,
        ];
    }

    public function toArray($notifiable)
    {
        return [
            'type' => 'comment_replied',
            'message' => "{$this->replier->name} replied to your comment.",
            'comment_id' => $this->comment->id,
            'post_id' => $this->comment->post_id,
        ];
    }
}
