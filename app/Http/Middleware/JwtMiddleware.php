<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Facades\JWTAuth;

class JwtMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            $user = JWTAuth::parseToken()->authenticate();

            if (!$user) {
                return $this->respondWithError('User not found', 401);
            }
        } catch (TokenExpiredException $e) {
            return $this->respondWithError('Token has expired', 401);
        } catch (JWTException $e) {
            return $this->respondWithError('Token is invalid', 401);
        } catch (\Exception $e) {
            return $this->respondWithError('Authorization token was not provided', 401);
        }

        return $next($request);
    }

    /**
     * Return error response
     */
    private function respondWithError($message, $statusCode = 400)
    {
        return response()->json([
            'status' => false,
            'data' => [],
            'message' => $message,
        ], $statusCode);
    }
}
