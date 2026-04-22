<?php

namespace App\Broadcasting;

use App\Models\User;
use Illuminate\Notifications\Notification;

class PermChannel
{
    public function send($notifiable, Notification $notification)
    {
        $data = $notification->toDB($notifiable);

        // set custom message in another variable and unset it from default array.
        // $msg = $data['message_text'];
        // unset($data['message_text']);

        // lets create a DB row now with our custom field message text
        
        return $notifiable->routeNotificationFor('database')->create([
            'id' => $notification->id,
            'identifier' => $this->identifier, //<-- comes from toDatabase() Method, this is my customised column
            'notifiable_type'=> get_class(\Auth::user()),
            'type' => get_class($notification),
            'data' => $this->message,
            'read_at' => null,
        ]);
    }
}
