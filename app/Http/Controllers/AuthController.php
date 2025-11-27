<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Login and get API token
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'result' => 'FAILED',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $user = Auth::user();
            $api_token = Str::random(60);
            $user->api_token = hash('sha256', $api_token);
            $user->save();

            return response()->json([
                'result' => 'SUCCESS',
                'message' => 'Login successful',
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                    ],
                    'api_token' => $api_token,
                ]
            ], 200);
        }

        return response()->json([
            'result' => 'FAILED',
            'message' => 'Invalid credentials',
            'data' => null
        ], 401);
    }

    /**
     * Logout and invalidate token
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout(Request $request)
    {
        $user = $request->user();
        if ($user) {
            $user->api_token = null;
            $user->save();
        }

        return response()->json([
            'result' => 'SUCCESS',
            'message' => 'Logged out successfully',
            'data' => null
        ], 200);
    }

    /**
     * Get current authenticated user
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function me(Request $request)
    {
        $user = $request->user();
        
        return response()->json([
            'result' => 'SUCCESS',
            'message' => null,
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'created_at' => $user->created_at,
            ]
        ], 200);
    }

    /**
     * Refresh API token
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function refreshToken(Request $request)
    {
        $user = $request->user();
        $api_token = Str::random(60);
        $user->api_token = hash('sha256', $api_token);
        $user->save();

        return response()->json([
            'result' => 'SUCCESS',
            'message' => 'Token refreshed successfully',
            'data' => [
                'api_token' => $api_token,
            ]
        ], 200);
    }
}

