<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Models\Event;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Notifications\NewNotification;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{
    public function getNotifications(Request $request)
    {
        $user = Auth::user();
        $role = $user->role;

        // Ensure the user has notifications relation properly set up in the User model

        if ($role == 'admin') {
            // Retrieve all notifications for admin
            $notifications = $user->notifications()->get();
        } elseif ($role == 'owner') {
            // Retrieve notifications for owner
            $notifications = $user
                ->notifications()
                ->where('notifiable_id', $user->id)
                ->get();
        } else {
            // For other roles (assuming 'user' role here)
            $notifications = $user
                ->notifications()
                ->where('notifiable_id', $user->id)
                ->get();
        }
        $notificationCount = $notifications->count();
        // Get the count of read notifications
        $readCount = $notifications->where('read_at', '!=', null)->count();

        // Get the count of unread notifications
        $unreadCount = $notifications->where('read_at', '=', null)->count();

        return response()->json(
            [
                'status' => true,
                'message' => $role == 'owner' ? 'Owner notifications fetched' : ($role == 'user' ? 'User notifications fetched' : 'Admin notifications fetched'),
                'data' => $notifications,
                'total_count' => $notificationCount,
                'read_count' => $readCount,
                'unread_count' => $unreadCount,
                'code' => 200,
            ],
            200,
        );
    }

    public function markAsRead(Request $request)
    {
        $user = Auth::user();


        $notificationIds = $request->input('notification_ids');

        if (!$notificationIds || !is_array($notificationIds)) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid input. Please provide an array of notification IDs.',
                'code' => 400,
            ], 400);
        }

        // Ensure all IDs are properly formatted as strings if using UUIDs

        // Convert now() to a datetime string format
        $currentTimestamp = now()->toDateTimeString();
        //return $currentTimestamp;



        // Mark notifications as read
        $affectedRows = $user->notifications()
            ->whereIn('notifiable_id', $notificationIds)
            ->update(['read_at' => $currentTimestamp]);


        // Fetch updated counts
        $notificationCount = $user->notifications()->count();
        $readCount = $user->notifications()->where('read_at', '!=', null)->count();
        $unreadCount = $user->notifications()->where('read_at', '=', null)->count();

        return response()->json([
            'status' => true,
            'message' => 'Notifications marked as read',
            'total_count' => $notificationCount,
            'read_count' => $readCount,
            'unread_count' => $unreadCount,
            'code' => 200,
        ], 200);
    }
}
