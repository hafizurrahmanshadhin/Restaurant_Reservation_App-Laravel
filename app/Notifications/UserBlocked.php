<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UserBlocked extends Notification
{
    use Queueable;

    protected $owner;

    public function __construct($owner)
    {
        $this->owner = $owner;
    }

    public function via($notifiable)
    {
        return ['database'];
    }



    public function toArray($notifiable)
    {
        return [
            'block_message' => 'You have been blocked by ' . $this->owner->first_name,
            'owner_id' => $this->owner->id,
        ];
    }
}
