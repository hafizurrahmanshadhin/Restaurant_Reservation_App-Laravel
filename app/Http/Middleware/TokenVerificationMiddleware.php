<?php

namespace App\Http\Middleware;

use App\Helper\JWTToken;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TokenVerificationMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Uncomment the following line if you want to simulate the scenario without a token

        // For testing in Postman, set your token value here
        $token = $request->header('Authorization');
        $token = str_replace('Bearer ', '', $token);
        // dd($token);

        $result = JWTToken::VerifyToken($token);

        if ($result == 'Unauthorized') {
            // Uncomment the following lines if you want to return JSON response
            return response()->json([
                'status' => 'failed',
                'message' => 'Unauthorized',
            ], 401);

            // For testing in Postman, redirect to login page
            // return redirect('/login');
        } else {
            // Set headers as if the token was successfully verified
            /* $request->headers->set('email', $result->userEmail);
            $request->headers->set('id', $result->user); */
            // return response()->json([
            //     'status' => true,
            //     'message' => 'Authorized',
            //     'token' => $token,

            //     /* 'user_id'   => $result->user,
            //     'user_email'   => $result->userEmail, */

            // ], 401);


            return $next($request);
        }




    }
}
