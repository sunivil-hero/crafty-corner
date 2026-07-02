<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();

        // Login & Redirection Matrix ($FR3) - Exact SRS Logic
        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'));
        } elseif ($user->isSeller() && $user->isApproved()) {
            return redirect()->intended(route('seller.dashboard'));
        } elseif ($user->isSeller() && !$user->isApproved()) {
            return redirect()->route('seller.pending')->with('info', 'Your seller account is pending approval.');
        } else { // Buyer
            return redirect()->intended('/'); // Redirect to homepage per SRS
        }
    }

    /**
     * Get the post-authentication redirect path.
     */
    private function redirectPath($user): string
    {
        if ($user->isAdmin()) {
            return route('admin.dashboard');
        } elseif ($user->isSeller()) {
            return route('seller.dashboard');
        } else {
            return route('buyer.dashboard');
        }
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
