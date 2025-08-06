<?php

namespace App\Http\Controllers\Api\Backend;

use App\Http\Controllers\Controller;
use App\Models\BlockUser;
use App\Models\User;
use App\Notifications\NewNotification;
use App\Notifications\UserBlocked;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class BlockController extends Controller
{
    public function store(Request $request)
    {

        // Validate the input data
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
        ]);

        // Check if validation fails
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors(),
                'code' => 422,
            ], 422);
        }

        $ownerId = Auth::id();

        $blockedUser = BlockUser::where('owner_id', $ownerId)
            ->where('user_id', $request->user_id)
            ->first();
        if ($blockedUser) {
            return response()->json(
                [
                    'message' => 'User already blocked.',
                ],
                200,
            );
        }

        $blockedUser = new BlockUser();
        $blockedUser->owner_id = $ownerId;
        $blockedUser->user_id = $request->user_id;
        $blockedUser->save();

        // Notify the user that they have been blocked
        $user = User::find($request->user_id);
        $owner = Auth::user();
        $userMessage = 'You have been blocked by the owner.';
        $ownerMessage = "You have blocked the user {$user->first_name}.";

        $user->notify(new NewNotification($userMessage, $user, null, $owner));
        $owner->notify(new NewNotification($ownerMessage, $user, null, $owner));

        // Notify the admin with custom messages
        $admin = User::where('role', 'admin')->first();
        if ($admin) {
            $admin->notify(new NewNotification("{$user->first_name} blocked by the owner", $user, null, $owner));
        }

        return response()->json(
            [
                'message' => 'User blocked successfully.',
                'blocked_user' => $blockedUser,
            ],
            201,
        );
    }
}
