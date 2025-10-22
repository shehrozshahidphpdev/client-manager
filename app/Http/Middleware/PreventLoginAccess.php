<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenExpiredException;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenInvalidException;

class PreventLoginAccess
{
    public function handle(Request $request, Closure $next)
    {
        try {
            // Check if the JWT token exists in the cookie
            if ($request->hasCookie('jwt_token')) {
                $token = $request->cookie('jwt_token');
                Log::info('Checking JWT token for login access prevention: ' . $token);

                // Set the token and attempt to authenticate
                $user = JWTAuth::setToken($token)->authenticate();

                if ($user) {
                    Log::info('User is authenticated, redirecting to dashboard: ' . $user->id);
                    return redirect()->route('dashboard')->with('info', 'You are already logged in.');
                }
            }

            // If no valid token or user, allow access to the login page
            Log::info('No valid JWT token or user, allowing access to login page');
            return $next($request);
        } catch (TokenExpiredException $e) {
            Log::warning('JWT Token expired during login access check: ' . $e->getMessage());
            return $next($request); // Allow access to login page if token is expired
        } catch (TokenInvalidException $e) {
            Log::warning('Invalid JWT Token during login access check: ' . $e->getMessage());
            return $next($request); // Allow access to login page if token is invalid
        } catch (\Exception $e) {
            Log::error('Error during login access check: ' . $e->getMessage());
            return $next($request); // Allow access to login page on other errors
        }
    }
}
