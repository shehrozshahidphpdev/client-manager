<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Validator;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Log;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:login user', only: ['superAdminImpersonate']),
            // new Middleware('permission:edit users', only: ['edit']),
            // new Middleware('permission:delete users', only: ['destroy']),
            // new Middleware('permission:create users', only: ['create']),
        ];
    }
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function registerNewUser(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);
            $token = Auth::login($user);
            return response()->json([
                'status' => true,
                'message' => 'User registered successfully',
                'user' => $user,
                'authorization' => [
                    'token' => $token,
                    'type' => 'Bearer',
                ],
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Registration failed',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'email'],
            'password' => ['required', 'min:8']
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $credentials = $request->only('email', 'password');

        try {
            if (!$token = JWTAuth::attempt($credentials)) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Invalid credentials'
                ], 401);
            }

            // Get the authenticated user
            $user = Auth::guard('api')->user();
            // dd($user);

            // Create an HttpOnly cookie with the token
            $cookie = Cookie::make(
                'jwt_token',
                $token,
                config('jwt.ttl'), // Use JWT TTL from config
                null,
                null,
                true, // Secure
                true, // HttpOnly
                false,
                'Strict'
            );
            // Log::info('Jwt Token Get Form The Cookie: ' . )
            Log::info('User logged in successfully: ' . $user->email);

            return response()->json([
                'status'   => true,
                'message'  => 'Login Successful!',
                'user'     => $user,
                'redirect' => route('dashboard')
            ], 200)->withCookie($cookie);
        } catch (\Exception $e) {
            Log::error('Login error: ' . $e->getMessage());
            return response()->json([
                'status' => false,
                'message' => 'Authentication failed',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function superAdminImpersonate($id)
    {

        $superAdmin = auth()->user();
        session(['impersonated_id' => $superAdmin->id]);
        $user = User::findOrFail($id);
        $token = JWTAuth::fromUser($user);
        $cookie = Cookie::make(
            'jwt_token',
            $token,
            config('jwt.ttl'),
            null,
            null,
            true,
            true,
            false,
            'Strict'
        );
        return redirect()->route('dashboard')
            ->with('message', 'You are logged in as ' . $user->name)
            ->withCookie($cookie);
    }

    public function logout(Request $request)
    {
        try {
            $token = $request->cookie('jwt_token');
            if ($token) {
                JWTAuth::setToken($token)->invalidate();
                Log::info('JWT token invalidated');
            }

            if (Session::has('impersonated_id')) {
                $adminId = Session::pull('impersonated_id');
                $admin = User::find($adminId);
                if ($admin) {
                    $newToken = JWTAuth::fromUser($admin);
                    $cookie = Cookie::make(
                        'jwt_token',
                        $newToken,
                        config('jwt.ttl'),
                        null,
                        null,
                        true,
                        true,
                        false,
                        'Strict'
                    );

                    Log::info("Re-logged in as super admin: " . $admin->email);

                    return redirect()
                        ->route('users.index')
                        ->withCookie($cookie)
                        ->with('success', 'Returned to Super Admin account.');
                }
            }

            // Normal logout (non-impersonated)
            return redirect()
                ->route('login')
                ->withCookie(Cookie::forget('jwt_token'))
                ->with('success', 'Logged out successfully');
        } catch (\Exception $e) {
            Log::error('Logout error: ' . $e->getMessage());
            return redirect()
                ->route('login')
                ->with('error', 'Error during logout. Please try again.');
        }
    }

    public function dashboard()
    {
        $user = Auth::guard('api')->user();
        // dd($user);

        if (!$user) {
            Log::info('No authenticated user found for dashboard');
            return redirect()->route('login');
        }
        Log::info('Authenticated user: ' . $user->email);
        return view('home', ['user' => $user]);
    }
}