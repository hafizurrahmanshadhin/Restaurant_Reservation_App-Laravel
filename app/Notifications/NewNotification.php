<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewNotification extends Notification
{
    use Queueable;

    protected $message;
    protected $user;
    protected $actionid;
    protected $owner;

    /**
     * Create a new notification instance.
     */
    public function __construct($message, $user = null, $actionid = null,$owner=null)
    {
        $this->message = $message;
        $this->owner=$owner;
        $this->user = $user;
        $this->actionid = $actionid;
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
    public function toArray($notifiable): array
    {
        return [
            'message' => $this->message,
            'user_id' => $this->user->id,
            'action_id' => $this->actionid,
        ];
    }
}
