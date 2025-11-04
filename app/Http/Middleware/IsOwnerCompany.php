<?php

namespace App\Http\Middleware;

use App\Helpers\ResponseHelper;
use Closure;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsOwnerCompany
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (
            ! $request->user() ||
            $request->user()->role->name !== "company" &&
            $request->user()->employeeType() !== "administrator"
        ) {
            return ResponseHelper::error(
                [],
                __('auth.not_owner_company'),
                403
            );
        }

        return $next($request);
    }
}
