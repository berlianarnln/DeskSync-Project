<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Traits\ApiResponse;

/**
 * Class RoleMiddleware
 * Restricts route access strictly based on the user's assigned role.
 */
class RoleMiddleware
{
    use ApiResponse;

    /**
     * Handle an incoming request by validating the user's role criteria.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $role  The required role role to bypass this security gate (e.g., 'manager', 'member')
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!auth()->check() || auth()->user()->role !== $role) {
            return $this->formatResponse(false, 'Forbidden access', null, 403);
        }

        return $next($request);
    }
}