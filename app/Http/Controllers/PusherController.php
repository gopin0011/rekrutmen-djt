<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Pusher\Pusher;
use App\Models\User;
use App\Notifications\RealTimeNotification;

class PusherController extends Controller
{
    public function pusherAuth(Request $request)
    {
        $user = auth()->user();
        $socket_id = $request['socket_id'];
        $channel_name =$request['channel_name'];
        $key = getenv('PUSHER_APP_KEY');
        $secret = getenv('PUSHER_APP_SECRET');
        $app_id = getenv('PUSHER_APP_ID');

        if ($user) {
            $pusher = new Pusher($key, $secret, $app_id);
            $auth = $pusher->socket_Auth($channel_name, $socket_id);
            // $auth = [];

            return response($auth, 200);
        } else {
            header('', true, 403);
            echo "Forbidden";
            return;
        }
    }

    public function broadcast()
    {
        // $user = User::find(1);
        // $user->notify(new RealTimeNotification('Hello World! I am a notification 😄'));

        // // $notif = config('notificationmessage.spl.ManajerApproval');
        // // $notif = sprintf($notif, 'SPL1239021031203', '2023-10-19');

        // $notif = "Hallo mba Elsa SPsi, Semangka Yah";

        // $users = User::whereHas('div', function($query) {
        //     $query->where('id', 3);
        // })
        // ->orWhere('id', 1)
        // // ->orWhere('id', $overtime->created_by)
        // ->get();

        // // dd($notif);
        
        // foreach ($users as $user) {
        //     $user->notify(new RealTimeNotification($notif));
        // }

        // dd($user->notifications);
    }
}
