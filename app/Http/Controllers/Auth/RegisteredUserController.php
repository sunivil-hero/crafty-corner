<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\SellerProfile;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Display the buyer registration view.
     */
    public function createBuyer(): View
    {
        return view('auth.register-buyer');
    }

    /**
     * Display the seller registration view.
     */
    public function createSeller(): View
    {
        return view('auth.register-seller');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'phone_number' => ['required', 'string', 'max:20'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:buyer,seller'],
            'shop_name' => ['required_if:role,seller', 'string', 'max:255'],
            'business_description' => ['required_if:role,seller', 'string'],
        ]);

        $user = User::create([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'phone_number' => $validated['phone_number'], // $FR2: Required
            'password' => Hash::make($validated['password']), // $NFR3: Secure hashing
            'role' => $validated['role'],
            'is_approved' => $validated['role'] === 'buyer' ? 1 : 0, // $FR3: Seller defaults to 0 (false), buyer to 1 (true)
            'status' => 'active',
        ]);

        // Create seller profile if registering as seller
        if ($validated['role'] === 'seller') {
            SellerProfile::create([
                'user_id' => $user->id,
                'shop_name' => $validated['shop_name'],
                'shop_slug' => \Illuminate\Support\Str::slug($validated['shop_name']) . '-' . $user->id,
                'business_description' => $validated['business_description'],
                'approval_status' => 'pending',
                'wallet_balance_tsh' => 0.00,
                'lifetime_sales_tsh' => 0.00,
                'total_products' => 0,
            ]);
        }

        event(new Registered($user));

        Auth::login($user);

        // Redirect based on role and approval status ($FR3)
        if ($user->isSeller() && !$user->isApproved()) {
            return redirect()->route('seller.pending')->with('success', 'Registration successful! Your seller account is pending approval.');
        }

        return $this->redirectToDashboard($user);
    }

    /**
     * Redirect user to appropriate dashboard based on role
     */
    private function redirectToDashboard($user): RedirectResponse
    {
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->isSeller()) {
            return redirect()->route('seller.dashboard');
        } else {
            return redirect()->route('buyer.dashboard');
        }
    }
}
