<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NotificatioController extends Controller
{
    public function getNotifications(Request $request)
    {
        $user = auth()->user();
        $role = $user->role;

        // if ($role == 'admin') {
        //     $notifications = DB::table('notifications')->get();
        //     dd($notifications);

        // } elseif ($role == 'owner') {
        //     $notifications = DB::table('notifications')
        //         ->Where('notifiable_id', $user->id)
        //         ->get();

        // } else {
        //     $notifications = DB::table('notifications')
        //         ->where('notifiable_id', $user->id)
        //         ->get();
        // }
        // if($role=='admin') {
        //     $notifications = $user->notifications()->orderBy('created_at', 'desc')->get();
        // }

        return view('Backend.partials.topbar',compact('notifications'));

        // return response()->json([
        //     'status' => true,
        //     'message' => $role == 'owner' ? 'Owner notifications fetched' :
        //                 ($role == 'user'  ? 'User notifications fetched'  : 'Admin notifications fetched'),
        //     'data' => $notifications,
        //     'code' => 200,
        // ], 200);

    }
}

