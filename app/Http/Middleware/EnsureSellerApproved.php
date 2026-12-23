<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSellerApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $sellerProfile = auth()->user()->sellerProfile;

        if (!$sellerProfile || $sellerProfile->approval_status !== 'approved') {
            return redirect()
                ->route('home')
                ->with('error', 'Your seller account is not approved yet.');
        }

        return $next($request);
    }
}