<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\User;

class AuthController extends Controller
{
    private function withCors($response)
    {
        $response->headers->set('Access-Control-Allow-Origin', '*');
        $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, PUT, PATCH, DELETE, OPTIONS');
        $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Authorization');
        return $response;
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return $this->withCors(response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422));
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $token = $user->generateApiToken();

        return $this->withCors(response()->json([
            'user' => $user,
            'token' => $token,
            'message' => 'User registered successfully'
        ], 201));
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->withCors(response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422));
        }

        if (!Auth::attempt($request->only('email', 'password'))) {
            return $this->withCors(response()->json([
                'message' => 'Invalid credentials'
            ], 401));
        }

        $user = User::where('email', $request->email)->firstOrFail();
        $token = $user->generateApiToken();

        return $this->withCors(response()->json([
            'user' => $user,
            'token' => $token,
            'message' => 'Login successful'
        ]));
    }

    public function logout(Request $request)
    {
        $user = $request->user;
        if ($user) {
            $user->api_token = null;
            $user->save();
        }

        return $this->withCors(response()->json([
            'message' => 'Logged out successfully'
        ]));
    }

    public function user(Request $request)
    {
        return $this->withCors(response()->json($request->user));
    }
}
