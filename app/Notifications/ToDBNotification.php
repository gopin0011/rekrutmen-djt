<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class ToDBNotification
{
    public function send($notifiable, Notification $notification)
    {
        $data = $notification->toDatabase($notifiable);

        // set custom message in another variable and unset it from default array.
        // $msg = $data['message_text'];
        // unset($data['message_text']);

        // lets create a DB row now with our custom field message text
        // $user = \Auth::user() ?? ;
        return $notifiable->routeNotificationFor('database')->create([
            'id' => $notification->id,
            'identifier' => $data['identifier'], 
            'identifier_type' => $data['identifier_type'],
            'notifiable_type'=> 'App\Models\User',
            // 'notifiable_type'=> get_class(\Auth::user()),
            'type' => get_class($notification),
            'data' => $data,
            'read_at' => null,
        ]);
    }
}