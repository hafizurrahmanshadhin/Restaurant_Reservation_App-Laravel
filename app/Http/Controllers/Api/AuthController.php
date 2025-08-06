<?php

namespace App\Http\Controllers\Api;

use App\Helper\Helper;
use App\Http\Controllers\Controller;
use App\Models\FirebaseUserAuthToken;
use App\Models\ResetPassword;
use App\Models\User;
use App\Models\UserAdditionalInformation;
use App\Models\UserOtpVerification;
use Exception;
use Firebase\JWT\JWT;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Kreait\Firebase\Auth;
use Kreait\Firebase\Contract\Database;
use Kreait\Firebase\Database\Query\Sorter\OrderByKey;
use Kreait\Laravel\Firebase\Facades\Firebase;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{

    protected $auth;
    public function __construct(Database $database)
    {
        $this->database = $database;
        $this->auth = Firebase::auth();
    }

    /**
     * Register a new user and send OTP for verification.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function register(Request $request)
    {
        // Data validation
        $validator = Validator::make($request->all(), [
            "first_name" => $request->role == 'user' ? 'required|string' : 'nullable|string',
            "sure_name" => $request->role == 'user' ? 'required|string' : 'nullable|string',
            "gender" => $request->role == 'user' ? 'required|string|in:male,female,other' : 'nullable|string',
            "email" => "required|email|unique:users,email",
            "password" => "required|string",
            'role' => 'required|string|in:owner,user,admin',
            "name_of_business" => $request->role == 'owner' ? 'required|string' : 'nullable|string',
        ]);

        // If validation fails, return the validation errors
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors(),
                'code' => '422',
            ], 422);
        }

        try {
            // Start a database transaction
            DB::beginTransaction();

            // If the user role is not 'admin', insert additional information
            if ($request->input('role') !== 'admin') {
                // check the email already exists in database
                if (User::where('email', $request->email)->exists()) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Email Already Exists!',
                        'code' => '422',
                    ], 422);
                } else {

                    $userData = [
                        'first_name' => $request->input('first_name'),
                        'sure_name' => $request->input('sure_name'),
                        'gender' => $request->input('gender'),
                        'email' => $request->input('email'),
                        'password' => $request->input('password'),
                        'phone_number' => $request->input('phone_number'),
                        'role' => $request->input('role'),
                        'status' => $request->input('role') == 'owner' ? "0" : "1",
                    ];

                    $firebaseUser = $this->firebaseUserRegistration($userData);

                    if ($firebaseUser['status']) {
                        // Create the user
                        $user = User::create($userData);

                        // Create additional user information
                        UserAdditionalInformation::create([
                            'user_id' => $user->id,
                            'name_of_business' => $request->input('name_of_business'),
                        ]);
                    } else {
                        return response()->json([
                            'status' => false,
                            'message' => $firebaseUser['message'],
                            'code' => 403,
                        ], 403);
                    }
                }

            }
            // Create additional user information
            DB::commit();

            // Send OTP
            $otpSent = $this->sendOTP($user);

            // If OTP sent successfully, return success response
            if ($otpSent) {
                return response()->json([
                    'status' => true,
                    'message' => 'User registered successfully',
                    'code' => '200',
                ], 200);
            } else {
                // If OTP sending failed, return failure response
                return response()->json([
                    'status' => false,
                    'message' => 'Failed to send OTP',
                    'code' => '403',
                ], 403);
            }
        } catch (Exception $e) {
            // Rollback the database transaction in case of an exception
            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'code' => '500',
            ], 500);
        }
    }

    public function login(Request $request)
    {
        // Data validation
        $validator = Validator::make($request->all(), [
            "email" => "required|email",
            "password" => "required|string",
        ]);

        // If validation fails, return the validation errors
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors(),
                'code' => '403',
            ], 403);
        }
        $user = User::where('email', $request->email)->first();

        if ($user && $user->suspend_status === 'suspended') {
            return [
                'status' => false,
                'message' => 'Your account is suspended.',
                'code' => '403',
            ];
        }

        // JWTAuth
        $token = JWTAuth::attempt([
            "email" => $request->input('email'),
            "password" => $request->input('password'),
        ], ['exp' => Carbon::now()->addMonth(1)->timestamp]);
        // $firebaseAuth = $this->firebaseUserlogin($request->input('email'), $request->input('password'));

        if ($token) {
            // Get the authenticated user
            $authenticatedUser = JWTAuth::user();

            // Check if the user role is 'owner' and status is not '1'
            if ($authenticatedUser->role === 'owner' && $authenticatedUser->status !== '1') {
                return response()->json([
                    'status' => false,
                    'message' => 'Your account is not active.',
                    'code' => '403',
                ], 403);
            }

            // Return success response with token
            return response()->json([
                'status' => true,
                'message' => 'User logged in successfully.',
                'token' => $token,
                'role' => $authenticatedUser->role,
                'code' => '200',
            ], 200);
        } else {
            // Return failure response if OTP verification fails
            return response()->json([
                'status' => false,
                'message' => 'incorrect credentials, please try again.',
                'code' => '403',
            ], 403);
        }
    }

    /**
     * Verify the user's account using OTP and log them in if successful.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function accountVerify(Request $request)
    {
        // data validation
        $rules = ([
            "email" => "required|email",
            "otp" => "required|integer",
        ]);

        // Validate the request data
        $validator = Validator::make($request->all(), $rules);

        // If validation fails, return the validation errors
        if ($validator->fails()) {
            return response()->json(
                [
                    'status' => false,
                    'message' => $validator->errors(),
                    'code' => '422',
                ],
                422
            );
        }

        // Find the user by email
        $user = User::where('email', $request->input('email'))->first();
        if (!$user) {
            return response()->json(
                [
                    'status' => false,
                    'message' => "Invalid Email Address",
                    'code' => '404',
                ],
                404
            );
        }

        // Get User OTP data created within the last hour
        $userOTP = UserOtpVerification::where('user_id', $user->id)
            ->where('created_at', '>=', Carbon::now()->subHour()) // Filter records created within the last hour
            ->first();

        // If OTP exists and matches the input OT
        if ($userOTP && $userOTP->otp == $request->input('otp')) {
            // Generate JWT token for the user
            $token = JWTAuth::fromUser($user);

            //Deleted that OTP recorde from store
            $userOTP->delete();

            // Return success response with token
            return response()->json([
                'status' => true,
                'message' => 'OTP verification successful. User logged in.',
                'token' => $token,
                'code' => '200',
            ], 200);
        } else {
            // Return failure response if OTP verification fails
            return response()->json([
                'status' => false,
                'message' => 'OTP verification failed.',
                'code' => '403',
            ], 403);
        }
    }

    public function resendOTP(Request $request)
    {
        // data validation
        $rules = ([
            "email" => "required|email",
        ]);

        // Validate the request data
        $validator = Validator::make($request->all(), $rules);

        // If validation fails, return the validation errors
        if ($validator->fails()) {
            return response()->json(
                [
                    'status' => false,
                    'message' => $validator->errors(),
                    'code' => '422',
                ],
                422
            );
        }

        $user = User::where('email', $request->input('email'))->first();
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found',
                'code' => '404',
            ], 404);
        }
        // Send OTP
        $otpSent = $this->sendOTP($user);

        // If OTP sent successfully, return success response
        if ($otpSent) {
            return response()->json([
                'status' => true,
                'message' => 'OTP sent successfully',
                'code' => '200',
            ], 200);
        } else {
            // If OTP sending failed, return failure response
            return response()->json([
                'status' => false,
                'message' => 'Failed to send OTP',
                'code' => '403',
            ], 403);
        }
    }

    /**
     * Generate OTP, store it in the database, and send it to the user via email.
     *
     * @param  \App\Models\User  $user
     * @return bool  Indicates if OTP sending was successful
     */
    public function sendOTP($user)
    {
        // Generate OTP
        $otp = rand(1000, 9999);

        // Create or update user OTP verification record
        $userOTP = UserOtpVerification::updateOrCreate(
            ['user_id' => $user->id],
            ['otp' => $otp]
        );

        // If user OTP record created or updated successfully
        if ($userOTP) {
            // Send OTP via email
            $email = $user->email;
            $messageData = [
                'first_name' => $user->first_name,
                'otp' => $otp,
            ];

            try {
                // Send email with OTP
                Mail::send('email.otpTemplete', $messageData, function ($message) use ($email) {
                    $message->to($email)->subject('OTP Verification');
                });

                // Return true if email sent successfully
                return true;
            } catch (Exception $e) {
                // Return false if there is an exception while sending email
                return false;
            }
        }
        // Return false if OTP record creation or update failed
        return false;
    }

    public function forgotPassword(Request $request)
    {
        // Data validation
        $validator = Validator::make($request->all(), [
            "email" => "required|email|exists:users,email",
        ]);

        // If validation fails, return the validation errors
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors(),
                'code' => '403',
            ], 403);
        }

        $user = User::where('email', $request->input('email'))->first();

        if ($user) {
            $otpSent = $this->sendOTP($user);

            if ($otpSent) {
                return response()->json([
                    'status' => true,
                    'message' => 'OTP sent successfully',
                    'code' => '200',
                ], 200);
            } else {
                return response()->json([
                    'status' => false,
                    'message' => 'Failed to send OTP',
                    'code' => '403',
                ], 200);
            }
        }
    }

    /**
     * Reset a user's password.
     *
     * This method is used to reset a user's password based on a reset link sent to their email.
     * It validates the request data, checks the validity of the reset link, updates the user's password,
     * generates a JWT token for the user, and updates the user's password in Firebase Authentication.
     * Finally, it returns a JSON response indicating the status of the password reset operation.
     *
     * @param \Illuminate\Http\Request $request The HTTP request containing email, unique_string, and password.
     * @return \Illuminate\Http\JsonResponse A JSON response indicating the result of the password reset operation.
     */
    public function resetPassword(Request $request)
    {
        try {
            // Data validation
            $validator = Validator::make($request->all(), [
                "email" => "required|email|exists:users,email",
                "otp" => "required|numeric",
                "password" => "required|string",
                "password_confirmed" => "required|string|same:password",
            ]);

            // If validation fails, return the validation errors
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors(),
                    'code' => 403,
                ], 403);
            }

            // Find user
            $user = User::where('email', $request->input('email'))->first();
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'User not found',
                    'code' => 403,
                ], 200);
            }

            // Find a record within the last hour for the user
            $userOtp = UserOtpVerification::where('user_id', $user->id)
                ->where('otp', $request->input('otp'))
                ->where('created_at', '>=', Carbon::now()->subHour())
                ->first();

            // Check if password reset record exists
            if (!$userOtp) {
                return response()->json([
                    'status' => false,
                    'message' => 'Invalid or expired reset link.',
                    'code' => 403,
                ], 403);
            }
            // $userOtp->delete();

            // Update user password
            $user->password = $request->input('password');
            $user->save();

            // Generate JWT token for the user
            $token = JWTAuth::fromUser($user);


            // Return success response with token
            return response()->json([
                'status' => true,
                'message' => 'Password reset successfully.',
                'token' => $token,
                'code' => 200,
            ], 200);


        } catch (Exception $e) {
            // Handle other errors
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'code' => 500,
            ], 500);
        }
    }

    public function logoutUser(Request $request)
    {
        try {
            // Invalidate the token
            auth()->logout();

            // Optionally, you can also blacklist the token
            // JWTAuth::parseToken()->invalidate(true);

            // Revoke a user's token from firebase
            // $this->auth->revokeRefreshTokens($request->input('uid'));

            FirebaseUserAuthToken::where('uid', $request->input('uid'))->delete();

            return response()->json([
                'status' => true,
                'message' => 'User logout successfully.',
                'code' => '200',
            ], 200);

        } catch (Exception $e) {
            // Handle other errors
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'code' => '500',
            ], 500);
        }
    }

    // To generate refresh token value
    public function refreshToken()
    {

        $newToken = auth()->refresh();

        return response()->json([
            "status" => true,
            "message" => "New access token",
            "token" => $newToken,
            'code' => '200',
        ], 200);
    }

    /**
     * Authenticate a user using Firebase Authentication and store their token in the database.
     *
     * @param string $email The user's email address.
     * @param string $pass The user's password.
     * @return array An array containing the status, message, token, and UID.
     */
    public function firebaseUserlogin($email, $pass)
    {

        // Check the suspend_status of the user in the database


        try {
            // Authenticate the user
            $authResult = $this->auth->signInWithEmailAndPassword($email, $pass);

            // User authentication successful
            $userIdToken = $authResult->idToken();

            // Retrieve the currently signup user
            $signedInUser = $this->auth->getUser($authResult->data()['localId']);

            // Get the user's UID
            $uid = $signedInUser->uid;

            FirebaseUserAuthToken::updateOrCreate(
                [
                    'uid' => $uid,
                    'email' => $email,
                ],
                [
                    'firebase_token' => $userIdToken,
                ]
            );

            return [
                'status' => true,
                'message' => 'User login successfully',
                'token' => $userIdToken,
                'UID' => $uid,
            ];
        } catch (\Kreait\Firebase\Exception\Auth\AuthError $e) {
            // Handle authentication error
            return [
                'status' => false,
                'message' => $e->getMessage(),
            ];
        } catch (\Exception $e) {
            // Handle other errors
            return [
                'status' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Register a user using Firebase Authentication and store their data in the Realtime Database.
     *
     * @param array $data The user data containing 'email' and 'password'.
     * @return array An array containing the success status, message, and optional token.
     */

    public function firebaseUserRegistration($data)
    {
        try {
            // Create the user using Firebase Authentication
            $user = $this->auth->createUserWithEmailAndPassword($data['email'], $data['password']);

            // Push user data to the Realtime Database
            $database = $this->database->getReference('users')->push($data);

            // Authenticate the user
            $authResult = $this->auth->signInWithEmailAndPassword($data['email'], $data['password']);

            // User authentication successful
            $userIdToken = $authResult->idToken();

            // Retrieve the currently signed-in user
            $signedInUser = $this->auth->getUser($authResult->data()['localId']);

            // Get the user's UID
            $uid = $signedInUser->uid;

            FirebaseUserAuthToken::updateOrCreate(
                [
                    'uid' => $uid,
                    'email' => $data['email'],
                ],
                [
                    'firebase_token' => $userIdToken,
                ]
            );

            return [
                'status' => true,
                'message' => 'User created and authenticated successfully',
                'token' => $userIdToken,
                'UID' => $uid,
            ];
        } catch (\Kreait\Firebase\Exception\Auth\EmailExists $e) {
            // Handle email already exists error
            return [
                'status' => false,
                'message' => 'Email already exists',
            ];
        } catch (\Kreait\Firebase\Exception\Auth\AuthError $e) {
            // Handle authentication error
            return [
                'status' => false,
                'message' => $e->getMessage(),
            ];
        } catch (\Exception $e) {
            // Handle other errors
            return [
                'status' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Update User
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateUser(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "first_name" => $request->role == 'user' ? 'required|string' : 'nullable|string',
            "sure_name" => $request->role == 'user' ? 'required|string' : 'nullable|string',
            "gender" => $request->role == 'user' ? 'required|string|in:male,female,other' : 'nullable|string',
            "email" => "required|email",
            'role' => 'nullable|string|in:owner,user,admin',
            "name_of_business" => $request->role == 'owner' ? 'required|string' : 'nullable|string',
            'phone_number' => 'nullable|string',
            'city' => 'nullable|string',
            'profession' => 'nullable|string',
            'age' => 'nullable|numeric',
            'province_id' => 'nullable|numeric|exists:provinces,id',
            'instagram_profile_name' => 'nullable|url',
            'instagram_followers' => 'nullable|numeric',
            'tiktok_profile_name' => 'nullable|url',
            'tiktok_followers' => 'nullable|numeric',
            'youtube_channel_name' => 'nullable|url',
            'youtube_subscribers' => 'nullable|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:1024',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors(),
                'code' => "403",
            ], 403);
        }

        $user = User::where('id', auth()->id())->with('UserDetail')->first();
        $url = null;
        $rand = Str::random(10);
        if ($request->hasFile('image')) {
            $url = Helper::fileUpload($request->file('image'), 'users', $user->id . "-" . $rand);
        }
        $user->update([
            'first_name' => $request->first_name,
            'sure_name' => $request->sure_name,
            'gender' => $request->gender,
            'phone_number' => $request->phone_number,
            'city' => $request->city,
            'profession' => $request->profession,
            'age' => $request->age,
            'image' => $url,
            'province_id' => $request->province_id,
        ]);

        $user->UserDetail()->update([
            'name_of_business' => $request->name_of_business,
            'instagram_profile_name' => $request->instagram_profile_name,
            'instagram_followers' => $request->instagram_followers,
            'tiktok_profile_name' => $request->tiktok_profile_name,
            'tiktok_followers' => $request->tiktok_followers,
            'youtube_channel_name' => $request->youtube_channel_name,
            'youtube_subscribers' => $request->youtube_subscribers,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'User Updated Successfull',
            'code' => "200",
            'data' => $user,
        ], 200);
    }

    /**
     * Get User Details
     * @return \Illuminate\Http\JsonResponse
     */
    public function user_data()
    {
        if (auth()->check()) {
            $user = User::where('id', auth()->id())->with('UserDetail')->first();
            return response()->json([
                'status' => true,
                'message' => 'User Data Get Successfull',
                'code' => "200",
                'data' => $user,
            ], 200);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'User not found',
                'code' => "404",
                'data' => [],
            ], 404);
        }
    }

    public function user_singledata(Request $request)
    {
        $user = User::where('id', $request->input('user_id'))->with('UserDetail')->first();

        if ($user) {
            return response()->json([
                'status' => true,
                'message' => 'User Data Get Successful',
                'code' => "200",
                'data' => $user,
            ], 200);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'User not found',
                'code' => "404",
                'data' => [],
            ], 404);
        }
    }

    /**
     * User Password Change
     * @param Request $request
     * @returns \http\Client\Response
     */
    public function updatePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'password' => 'required|min:8',
            'password_confirmed' => 'required|min:8|same:password',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors(),
                'code' => "403",
            ], 403);
        }

        $user = User::where('id', auth()->id())->first();
        $user->update([
            'password' => Hash::make($request->password),
        ]);
        return response()->json([
            'status' => true,
            'message' => 'Password Updated Successfull',
            'code' => "200",
        ], 200);
    }

    /**
     * Get User Information
     * @perams $id
     * @returns \Illuminate\Http\JsonResponse
     */
    public function userInformation(Request $request)
    {
        $user = [];
        foreach ($request->userIds as $id) {
            $user[] = User::where('id', $id)->with('UserDetail')->first();
        }
        return response()->json([
            'status' => true,
            'message' => 'User Data Get Successfull',
            'code' => "200",
            'data' => $user,
        ], 200);
    }
}
