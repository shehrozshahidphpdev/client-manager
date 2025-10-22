<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenExpiredException;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenInvalidException;

class HandleJwtQuery
{
    public function handle(Request $request, Closure $next)
    {
        try {
            if (!$request->hasCookie('jwt_token')) {
                Log::info('No JWT token found in cookie');
                return redirect()->route('login');
            }

            $token = $request->cookie('jwt_token');
            Log::info('Jwt Token Get Form The Cookie Is: ' . $token);
            $request->headers->set('Authorization', 'Bearer ' . $token);

            // Verify the token
            JWTAuth::setToken($token)->authenticate();


            Log::info('JWT Token validated successfully for URL: ' . $request->url());
            return $next($request);
        } catch (TokenExpiredException $e) {
            Log::warning('JWT Token expired: ' . $e->getMessage());
            return redirect()->route('login')->with('error', 'Your session has expired. Please login again.');
        } catch (TokenInvalidException $e) {
            Log::warning('Invalid JWT Token: ' . $e->getMessage());
            return redirect()->route('login')->with('error', 'Invalid session. Please login again.');
        } catch (\Exception $e) {
            Log::error('JWT Authentication error: ' . $e->getMessage());
            return redirect()->route('login')->with('error', 'Authentication error. Please login again.');
        }
    }
}