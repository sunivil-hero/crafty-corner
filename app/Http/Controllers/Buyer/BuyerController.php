<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class BuyerController extends Controller
{
    /**
     * Show the buyer dashboard.
     */
    public function dashboard(): View
    {
        $user = auth()->user();
        
        // Get user statistics
        $totalOrders = $user->buyerOrders()->count();
        $wishlistItems = $user->wishlistItems()->count();
        $cartItems = 0; // Will be implemented later

        return view('buyer.dashboard', compact(
            'user', 'totalOrders', 'wishlistItems', 'cartItems'
        ));
    }

    /**
     * Show buyer profile edit form.
     */
    public function profile(): View
    {
        $user = auth()->user();

        return view('buyer.profile', compact('user'));
    }

    /**
     * Show buyer orders with delivery confirmation functionality
     */
    public function orders(): View
    {
        $user = auth()->user();
        
        // Get buyer's order items with necessary relationships
        $orderItems = \App\Models\OrderItem::with([
            'order',
            'product',
            'seller.sellerProfile',
            'escrowLedger'
        ])
        ->whereHas('order', function ($query) use ($user) {
            $query->where('buyer_id', $user->id);
        })
        ->orderBy('created_at', 'desc')
        ->paginate(20);

        // Calculate summary statistics
        $totalOrders = $user->buyerOrders()->count();
        $pendingItems = $orderItems->where('tracking_status', 'processing')->count();
        $deliveredItems = $orderItems->where('tracking_status', 'delivered')->count();
        $totalSpent = $orderItems->sum('subtotal_tsh');

        return view('buyer.orders', compact(
            'user', 'orderItems', 'totalOrders', 'pendingItems', 'deliveredItems', 'totalSpent'
        ));
    }

    /**
     * Update buyer profile.
     */
    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . auth()->id(),
            'phone_number' => 'required|string|max:20',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $user = auth()->user();
        
        // Handle profile photo upload
        if ($request->hasFile('profile_photo')) {
            // Delete old profile photo if exists
            if ($user->profile_photo && \Storage::disk('public')->exists($user->profile_photo)) {
                \Storage::disk('public')->delete($user->profile_photo);
            }
            
            // Store new profile photo
            $filename = 'profile_' . $user->id . '_' . time() . '.' . $request->file('profile_photo')->getClientOriginalExtension();
            $path = $request->file('profile_photo')->storeAs('profiles', $filename, 'public');
            $validated['profile_photo'] = $path;
        }

        $user->update([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'phone_number' => $validated['phone_number'],
            'profile_photo' => $validated['profile_photo'] ?? $user->profile_photo,
        ]);

        return redirect()->back()->with('success', 'Profile updated successfully!');
    }
}
