<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class NotificationController extends Controller
{
    public function diff($diff) 
    {
        $shortDiff = '';
        if ($diff->y > 0) {
            $shortDiff = $diff->y . ' year';
        } elseif ($diff->m > 0) {
            $shortDiff = $diff->m . ' month';
        } elseif ($diff->d > 0) {
            $shortDiff = $diff->d . ' day';
        } elseif ($diff->h > 0) {
            $shortDiff = $diff->h . ' hour';
        } elseif ($diff->i > 0) {
            $shortDiff = $diff->i . ' min';
        } elseif ($diff->s > 0) {
            $shortDiff = $diff->s . ' sec';
        }

        return $shortDiff;
    }

    public function get(Request $request)
    {
        $user = User::find(Auth::user()->id);
 
        $result = [];

        $dropdown = '<a href="#" class="dropdown-item" data-id="%s">
                        %s
                        <span class="float-right text-muted text-sm">%s</span>
                    </a>
                    %s';

        $notifications = $user->unreadNotifications->whereIn('type', ['App\Notifications\RealTimeNotification']);

        $now = Carbon::now();
        foreach ($notifications->take(11) as $notification) {
            $createdAt = $notification->created_at;
            $result[] = sprintf($dropdown, $notification->id, $notification->data["message"], $this->diff($createdAt->diff($now)), "<hr>");
        }

        $count = $notifications->count();

        return response()->json([
            'label' => $count,
            'dropdown' => $result,
        ]);
    }

    public function markAll(Request $request)
    {
        $user = User::find(Auth::user()->id);
        $user->unreadNotifications->whereIn('type', ['App\Notifications\RealTimeNotification'])->markAsRead();

        return response()->json([
            'status' => true,
        ]);
    }

    public function all(Request $request)
    {
        $countRealTimeNotifications = 0;
        $countPermissionNotifications = 0;

        $notifications = Auth::user()->unreadNotifications;
        if($notifications) {
            $notifications->whereIn('type', ['App\Notifications\RealTimeNotification', 'App\Notifications\PermissionNotification']);

            $countRealTimeNotifications = $notifications->where('type', 'App\Notifications\RealTimeNotification')->count();
            $countPermissionNotifications = $notifications->where('type', 'App\Notifications\PermissionNotification')->count();
        }

        return response()->json([
            'status' => true,
            'data' => [
                'spl' => $countRealTimeNotifications,
                'izin' => $countPermissionNotifications,
            ],
        ]);
    }
}
