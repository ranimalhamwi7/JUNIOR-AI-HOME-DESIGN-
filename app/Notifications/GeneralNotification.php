<?php

namespace App\Notifications;



use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class GeneralNotification extends Notification
{
    use Queueable;

    protected $title;
    protected $message;
    protected $notificationType;
    protected $extraData;

    public function __construct($title, $message, $notificationType, $extraData = [])
    {
        $this->title = $title;
        $this->message = $message;
        $this->notificationType = $notificationType;
        $this->extraData = $extraData;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'title' => $this->title,
            'message' => $this->message,
            'type' => $this->notificationType,
            'data' => $this->extraData,
        ];
    }
}