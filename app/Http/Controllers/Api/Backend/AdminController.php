<?php

namespace App\Http\Controllers\Api\Backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AdminController extends Controller
{
    /**
     * Get the current All Users
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function members(Request $request)
    {
        // Validate the input data
        $validator = Validator::make($request->all(), [
            'gender' => 'nullable|string|in:male,female,other',
            'minfollower' => 'nullable|numeric|min:0',
            'maxfollower' => 'nullable|numeric|gte:minfollower',
            'social' => 'nullable|string',
            'province' => 'nullable|numeric|exists:provinces,id',
        ]);

        // Check if validation fails
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors(),
                'code' => 422,
            ], 422);
        }

        $usersQuery = User::where('role', '!=', 'admin');

        if ($request->has('gender')) {
            $usersQuery->where('gender', $request->gender);
        }
        if ($request->has('province')) {
            $usersQuery->where('province_id', $request->gender);
        }

        if ($request->has('minfollower') && $request->has('maxfollower')) {
            $usersQuery->whereHas('UserDetail', function ($detailQuery) use ($request) {
                $detailQuery->whereBetween('tiktok_followers', [$request->minfollower, $request->maxfollower])
                    ->orWhereBetween('instagram_followers', [$request->minfollower, $request->maxfollower]);
            });
        }

        if ($request->has('social')) {
            $usersQuery->whereHas('UserDetail', function ($detailQuery) use ($request) {
                if ($request->social == 'tiktok') {
                    $detailQuery->where('tiktok_profile_name', '!=', null);
                } elseif ($request->social == 'instagram') {
                    $detailQuery->where('instagram_profile_name', '!=', null);
                } elseif ($request->social == 'youtube') {
                    $detailQuery->where('youtube_channel_name', '!=', null);
                }
            });
        }

        $users = $usersQuery->with('UserDetail')->get();

        if (count($users) == 0) {
            return response()->json([
                "status" => false,
                "data" => [],
                "message" => "No Users Found",
            ]);
        } else {
            return response()->json([
                "status" => true,
                "data" => $users,
                "message" => "All Users",
            ]);
        }

    }

    /**
     * Get Only Owner
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAllOwner()
    {
        $user = User::where('role', 'owner')->get();
        if($user == null) {
            return response()->json([
                "status" => false,
                "data" => [],
                "message" => "No Owner Found",
            ]);
        }
        return response()->json([
            "status" => true,
            "data" => $user,
            "message" => "Owner",
        ]);
    }
    /**
     * Get Only Users
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAllUser()
    {
        $user = User::where('role', 'user')->get();
        if($user == null) {
            return response()->json([
                "status" => false,
                "data" => [],
                "message" => "No User Found",
            ]);
        }
        return response()->json([
            "status" => true,
            "data" => $user,
            "message" => "Users Get Successfull",
        ]);
    }
}
