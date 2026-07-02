<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class SellerController extends Controller
{
    /**
     * Show the seller dashboard.
     */
    public function dashboard(): View
    {
        $user = auth()->user();
        $sellerProfile = $user->sellerProfile;
        
        // Placeholder data for future implementation
        $totalProducts = $user->products()->count();
        $totalOrders = $user->sellerOrders()->count();
        $revenue = $sellerProfile->lifetime_sales_tsh ?? 0;

        return view('seller.dashboard', compact(
            'user', 'sellerProfile', 'totalProducts', 'totalOrders', 'revenue'
        ));
    }

    /**
     * Show seller pending approval page.
     */
    public function pending(): View
    {
        return view('seller.pending');
    }

    /**
     * Show seller profile edit form.
     */
    public function profile(): View
    {
        $user = auth()->user();
        $sellerProfile = $user->sellerProfile;

        return view('seller.profile', compact('user', 'sellerProfile'));
    }

    /**
     * Update seller profile.
     */
    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . auth()->id(),
            'phone_number' => 'required|string|max:20',
            'shop_name' => 'required|string|max:255',
            'business_description' => 'required|string',
            'location' => 'nullable|string|max:255',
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

        // Update shop slug if shop name changed
        $sellerProfile = $user->sellerProfile;
        $shopSlug = $sellerProfile->shop_slug;
        
        if ($sellerProfile->shop_name !== $validated['shop_name']) {
            $shopSlug = \Illuminate\Support\Str::slug($validated['shop_name']) . '-' . $user->id;
        }

        $sellerProfile->update([
            'shop_name' => $validated['shop_name'],
            'shop_slug' => $shopSlug,
            'business_description' => $validated['business_description'],
            'location' => $validated['location'] ?? $sellerProfile->location,
        ]);

        return redirect()->back()->with('success', 'Profile updated successfully!');
    }

    /**
     * Get profile photo URL with fallback
     */
    public function getProfilePhotoUrl()
    {
        $user = auth()->user();
        
        if ($user->profile_photo && \Storage::disk('public')->exists($user->profile_photo)) {
            return asset('storage/' . $user->profile_photo);
        }
        
        // Return default avatar based on user's initials
        $initials = substr($user->first_name, 0, 1) . substr($user->last_name, 0, 1);
        return 'https://ui-avatars.com/api/?name=' . urlencode($initials) . '&background=FF6B35&color=ffffff&size=200';
    }
}
