<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\SellerProfile;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AdminController extends Controller
{
    /**
     * Show the admin dashboard.
     */
    public function dashboard(): View
    {
        $totalUsers = User::count();
        $totalSellers = User::where('role', 'seller')->count();
        $pendingSellers = User::where('role', 'seller')->where('is_approved', false)->count(); // $FR3: Use is_approved field
        $totalBuyers = User::where('role', 'buyer')->count();

        return view('admin.dashboard', compact(
            'totalUsers', 'totalSellers', 'pendingSellers', 'totalBuyers'
        ));
    }

    /**
     * Show pending seller approvals.
     */
    public function pendingSellers(): View
    {
        $pendingSellers = User::with('sellerProfile')
            ->where('role', 'seller')
            ->where('is_approved', false) // $FR3: Use is_approved field
            ->latest()
            ->paginate(10);

        return view('admin.pending-sellers', compact('pendingSellers'));
    }

    /**
     * Approve a seller ($FR3).
     */
    public function approveSeller(Request $request, User $user): RedirectResponse
    {
        if (!$user->isSeller()) {
            return redirect()->back()->with('error', 'User is not a seller.');
        }

        // Update user approval status per $FR3
        $user->update(['is_approved' => true]);
        
        // Also update seller profile for compatibility
        if ($user->sellerProfile) {
            $user->sellerProfile->update([
                'approval_status' => 'approved',
                'approved_at' => now(),
                'approved_by' => auth()->id(),
            ]);
        }

        return redirect()->back()->with('success', 'Seller approved successfully!');
    }

    /**
     * Reject a seller ($FR3).
     */
    public function rejectSeller(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        if (!$user->isSeller()) {
            return redirect()->back()->with('error', 'User is not a seller.');
        }

        // Keep user approval as false per $FR3
        $user->update(['is_approved' => false]);
        
        // Update seller profile for compatibility
        if ($user->sellerProfile) {
            $user->sellerProfile->update([
                'approval_status' => 'rejected',
                'rejection_reason' => $request->rejection_reason,
                'approved_by' => auth()->id(),
            ]);
        }

        return redirect()->back()->with('success', 'Seller rejected successfully!');
    }

    /**
     * Suspend a seller ($FR3).
     */
    public function suspendSeller(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'suspension_reason' => 'required|string|max:500',
        ]);

        if (!$user->isSeller()) {
            return redirect()->back()->with('error', 'User is not a seller.');
        }

        // Set approval to false and status to suspended
        $user->update([
            'is_approved' => false,
            'status' => 'suspended'
        ]);
        
        // Update seller profile for compatibility
        if ($user->sellerProfile) {
            $user->sellerProfile->update([
                'approval_status' => 'suspended',
                'suspension_reason' => $request->suspension_reason,
            ]);
        }

        return redirect()->back()->with('success', 'Seller suspended successfully!');
    }

    /**
     * Reactivate a seller ($FR3).
     */
    public function reactivateSeller(User $user): RedirectResponse
    {
        if (!$user->isSeller()) {
            return redirect()->back()->with('error', 'User is not a seller.');
        }

        // Reactivate seller per $FR3
        $user->update([
            'is_approved' => true,
            'status' => 'active'
        ]);
        
        // Update seller profile for compatibility
        if ($user->sellerProfile) {
            $user->sellerProfile->update([
                'approval_status' => 'approved',
                'suspension_reason' => null,
            ]);
        }

        return redirect()->back()->with('success', 'Seller reactivated successfully!');
    }
}
