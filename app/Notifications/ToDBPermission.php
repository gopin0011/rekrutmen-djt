<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class ToDBPermission
{
    // private $message;
    // private $identifier;

    // public function __construct($array)
    // {
    //     $this->message = $array['message'];
    //     $this->identifier = $array['identifier'];
    // }

    public function send($notifiable, Notification $notification)
    {
        $data = $notification->toDatabase($notifiable);

        // set custom message in another variable and unset it from default array.
        // $msg = $data['message_text'];
        // unset($data['message_text']);

        // lets create a DB row now with our custom field message text
        return $notifiable->routeNotificationFor('database')->create([
            'id' => $notification->id,
            'identifier' => $data['identifier'], 
            'identifier_type' => $data['identifier_type'],
            'notifiable_type'=> get_class(\Auth::user()),
            'type' => get_class($notification),
            'data' => $data,
            'read_at' => null,
        ]);
    }
}