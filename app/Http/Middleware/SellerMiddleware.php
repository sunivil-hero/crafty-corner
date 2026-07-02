<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SellerMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (!auth()->user()->isSeller()) {
            abort(403, 'Access denied. Seller privileges required.');
        }

        // Middleware Enforcement ($FR3) - Check user is_approved field
        if (auth()->user()->isSeller() && $request->route()->getName() !== 'seller.pending') {
            if (!auth()->user()->isApproved()) {
                return redirect()->route('seller.pending')->with('warning', 'Your seller account is pending approval. Please wait for admin approval.');
            }
        }

        return $next($request);
    }
}
