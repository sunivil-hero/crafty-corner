<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\SellerProfile;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Transaction;
use App\Models\Payment;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    /**
     * Display the admin dashboard with comprehensive analytics metrics
     * Gathers financial data, seller stats, and order analytics
     */
    public function index(): View
    {
        // Total Collected Commissions (FR8, FR29)
        $totalCommissions = Transaction::where('transaction_type', 'commission')
            ->where('status', 'completed')
            ->sum('commission_tsh') ?? 0;

        // Active Escrow Balances Held (FR7, FR10)
        $activeEscrowBalance = Payment::where('escrow_status', 'held')
            ->sum('amount_paid_tsh') ?? 0;

        // Pending Seller Approvals Count (FR3)
        $pendingApprovals = User::where('role', 'seller')
            ->where('is_approved', false)
            ->where('status', 'active')
            ->count();

        // Active Orders Count
        $activeOrders = OrderItem::whereHas('order', function($query) {
                $query->whereIn('order_status', ['processing', 'shipped'])
                      ->orWhere('delivery_status', 'out_for_delivery');
            })
            ->distinct('order_id')
            ->count('order_id');

        // Recent Metrics for Charts
        $recentCommissions = Transaction::where('transaction_type', 'commission')
            ->where('created_at', '>=', now()->subDays(30))
            ->selectRaw('DATE(created_at) as date, SUM(amount_tsh) as daily_commission')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Pending Sellers for Approval (FR3)
        $pendingSellers = User::with('sellerProfile')
            ->where('role', 'seller')
            ->where('is_approved', false)
            ->where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Orders Ready for Escrow Release (FR10, FR30)
        $escrowReleaseOrders = OrderItem::with(['order.buyer', 'product', 'seller', 'order.deliveryAddress'])
            ->whereHas('order', function($query) {
                $query->where('delivery_status', 'delivered');
            })
            ->whereHas('order.payments', function($query) {
                $query->where('escrow_status', 'held');
            })
            ->orderBy('updated_at', 'desc')
            ->limit(15)
            ->get();

        // System Statistics
        $totalUsers = User::count() ?? 0;
        $totalSellers = User::where('role', 'seller')->count() ?? 0;
        $activeSellers = User::where('role', 'seller')->where('is_approved', true)->count() ?? 0;
        $totalOrders = Order::count() ?? 0;
        $totalRevenue = Payment::where('payment_status', 'completed')->sum('amount_paid_tsh') ?? 0;

        // Monthly Growth Statistics
        $currentMonth = now()->startOfMonth();
        $lastMonth = now()->subMonth()->startOfMonth();
        
        $newUsersThisMonth = User::where('created_at', '>=', $currentMonth)->count();
        $newUsersLastMonth = User::where('created_at', '>=', $lastMonth)
            ->where('created_at', '<', $currentMonth)->count();

        $ordersThisMonth = Order::where('created_at', '>=', $currentMonth)->count();
        $ordersLastMonth = Order::where('created_at', '>=', $lastMonth)
            ->where('created_at', '<', $currentMonth)->count();

        return view('admin.dashboard', compact(
            'totalCommissions',
            'activeEscrowBalance',
            'pendingApprovals',
            'activeOrders',
            'recentCommissions',
            'pendingSellers',
            'escrowReleaseOrders',
            'totalUsers',
            'totalSellers',
            'activeSellers',
            'totalOrders',
            'totalRevenue',
            'newUsersThisMonth',
            'newUsersLastMonth',
            'ordersThisMonth',
            'ordersLastMonth'
        ));
    }

    /**
     * Toggle seller approval status (FR3)
     * Setting approval flag instantly unlocks dashboard access
     */
    public function toggleSellerApproval(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'action' => 'required|in:approve,reject,suspend'
        ]);

        $seller = User::where('role', 'seller')->findOrFail($id);
        $action = $request->action;

        DB::transaction(function() use ($seller, $action) {
            switch($action) {
                case 'approve':
                    // FR3: Set is_approved = 1 to unlock dashboard access
                    $seller->update([
                        'is_approved' => true,
                        'status' => 'active'
                    ]);

                    // Update seller profile
                    if ($seller->sellerProfile) {
                        $seller->sellerProfile->update([
                            'approval_status' => 'approved',
                            'approved_at' => now(),
                            'approved_by' => auth()->id()
                        ]);
                    }

                    // FR9: Create approval notification
                    Notification::createSellerApprovalNotification($seller->id);
                    break;

                case 'reject':
                    $seller->update([
                        'is_approved' => false,
                        'status' => 'inactive'
                    ]);

                    if ($seller->sellerProfile) {
                        $seller->sellerProfile->update([
                            'approval_status' => 'rejected',
                            'approved_by' => auth()->id()
                        ]);
                    }
                    break;

                case 'suspend':
                    $seller->update([
                        'is_approved' => false,
                        'status' => 'suspended'
                    ]);

                    if ($seller->sellerProfile) {
                        $seller->sellerProfile->update([
                            'approval_status' => 'suspended',
                            'approved_by' => auth()->id()
                        ]);
                    }
                    break;
            }
        });

        $actionMessages = [
            'approve' => 'Seller approved successfully! They now have full dashboard access.',
            'reject' => 'Seller rejected. Account access has been denied.',
            'suspend' => 'Seller suspended. Account access has been revoked.'
        ];

        return redirect()->back()->with('success', $actionMessages[$action]);
    }

    /**
     * Release seller escrow payment (FR10, FR30)
     * Executes multi-seller release logic with commission deduction
     */
    public function releaseSellerEscrow(Request $request, $orderItemId): RedirectResponse
    {
        $request->validate([
            'confirm_release' => 'required|accepted'
        ]);

        $orderItem = OrderItem::with(['order', 'seller', 'product'])
            ->whereHas('order', function($query) {
                $query->where('delivery_status', 'delivered');
            })
            ->findOrFail($orderItemId);

        // Find the escrow payment
        $escrowPayment = Payment::where('order_id', $orderItem->order_id)
            ->where('seller_id', $orderItem->seller_id)
            ->where('escrow_status', 'held')
            ->first();

        if (!$escrowPayment) {
            return redirect()->back()->with('error', 'No escrow payment found for this order item.');
        }

        DB::transaction(function() use ($orderItem, $escrowPayment) {
            $totalAmount = $orderItem->subtotal_tsh;
            
            // FR8, FR29: Calculate 10% platform commission
            $commissionAmount = $totalAmount * 0.10;
            $sellerAmount = $totalAmount * 0.90;

            // FR11, FR28: Route 90% to seller's wallet balance
            $seller = $orderItem->seller;
            $currentBalance = $seller->sellerProfile->wallet_balance_tsh ?? 0;
            $seller->sellerProfile->update([
                'wallet_balance_tsh' => $currentBalance + $sellerAmount,
                'lifetime_sales_tsh' => ($seller->sellerProfile->lifetime_sales_tsh ?? 0) + $sellerAmount
            ]);

            // Update escrow payment to released
            $escrowPayment->update([
                'escrow_status' => 'released',
                'released_at' => now()
            ]);

            // NFR17, NFR18: Create commission transaction for audit trail
            Transaction::create([
                'payment_id' => $escrowPayment->id,
                'seller_id' => $orderItem->seller_id,
                'buyer_id' => $orderItem->order->buyer_id,
                'amount_tsh' => $commissionAmount,
                'direction' => 'credit',
                'description' => 'Platform commission from order ' . $orderItem->order->order_number,
                'status' => 'completed',
                'transaction_type' => 'commission',
                'transaction_reference' => 'COMM-' . strtoupper(uniqid()),
                'processed_at' => now()
            ]);

            // Shift order status to finalized
            $orderItem->order->update(['order_status' => 'delivered', 'delivery_status' => 'delivered']);

            // Update order status if all items are completed
            $remainingItems = OrderItem::whereHas('order', function($query) {
                $query->where('order_status', '!=', 'delivered')
                      ->orWhere('delivery_status', '!=', 'delivered');
            })
            ->where('order_id', $orderItem->order_id)
            ->count();

            if ($remainingItems === 0) {
                $orderItem->order->update(['order_status' => 'delivered']);
            }
            
            return ['commissionAmount' => $commissionAmount, 'sellerAmount' => $sellerAmount];
        });

        $totalAmount = $orderItem->subtotal_tsh;
        $commissionAmount = $totalAmount * 0.10;
        $sellerAmount = $totalAmount * 0.90;

        return redirect()->back()->with('success', 
            'Escrow released successfully! Commission: ' . number_format($commissionAmount) . ' Tsh collected. ' .
            'Seller payment: ' . number_format($sellerAmount) . ' Tsh transferred.'
        );
    }

    /**
     * Toggle user account status for security (FR17)
     * Complete platform authority to block suspicious accounts
     */
    public function toggleUserStatus(Request $request, $userId): RedirectResponse
    {
        $request->validate([
            'status' => 'required|in:active,suspended,inactive',
            'reason' => 'required_if:status,suspended,inactive|string|max:500'
        ]);

        $user = User::findOrFail($userId);
        $newStatus = $request->status;
        $reason = $request->reason;

        // Prevent self-suspension
        if ($user->id === auth()->id() && in_array($newStatus, ['suspended', 'inactive'])) {
            return redirect()->back()->with('error', 'You cannot suspend or deactivate your own account.');
        }

        DB::transaction(function() use ($user, $newStatus, $reason) {
            $user->update(['status' => $newStatus]);

            // If suspending, also revoke approval for sellers
            if ($newStatus === 'suspended' && $user->isSeller()) {
                $user->update(['is_approved' => false]);
                
                if ($user->sellerProfile) {
                    $user->sellerProfile->update([
                        'approval_status' => 'suspended',
                        'suspension_reason' => $reason,
                        'approved_by' => auth()->id()
                    ]);
                }
            }

            // Log the action for audit trail
            DB::table('admin_activity_logs')->insert([
                'admin_id' => auth()->id(),
                'target_user_id' => $user->id,
                'action' => 'status_change',
                'description' => "Changed user status to {$newStatus}" . ($reason ? ": {$reason}" : ''),
                'created_at' => now(),
                'updated_at' => now()
            ]);
        });

        $statusMessages = [
            'active' => 'User account activated successfully.',
            'suspended' => 'User account suspended for security reasons.',
            'inactive' => 'User account deactivated.'
        ];

        return redirect()->back()->with('success', $statusMessages[$newStatus]);
    }

    /**
     * Download commission report (FR16)
     * Financial summary sheet for platform revenue tracking
     */
    public function downloadCommissionReport(): Response
    {
        $startDate = request('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = request('end_date', now()->format('Y-m-d'));

        $commissions = Transaction::where('transaction_type', 'commission')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->with(['seller', 'payment.order'])
            ->orderBy('created_at', 'desc')
            ->get();

        $totalCommission = $commissions->sum('amount_tsh');
        $totalOrders = $commissions->count();

        // Generate CSV content
        $csvContent = "Commission Report - CraftyCorner\n";
        $csvContent .= "Period: {$startDate} to {$endDate}\n";
        $csvContent .= "Total Commission: " . number_format($totalCommission) . " Tsh\n";
        $csvContent .= "Total Orders: {$totalOrders}\n\n";
        
        $csvContent .= "Date,Order ID,Seller Name,Shop Name,Commission Amount (Tsh),Net Amount (Tsh),Status\n";
        
        foreach ($commissions as $commission) {
            $csvContent .= sprintf(
                "%s,%s,%s,%s,%s,%s,%s\n",
                $commission->created_at->format('Y-m-d H:i:s'),
                $commission->transaction_reference,
                $commission->seller ? $commission->seller->full_name : 'N/A',
                $commission->seller && $commission->seller->sellerProfile ? $commission->seller->sellerProfile->shop_name : 'N/A',
                number_format($commission->amount_tsh, 2),
                number_format($commission->payment->seller_amount_tsh ?? 0, 2),
                ucfirst($commission->status)
            );
        }

        $filename = "commission_report_{$startDate}_to_{$endDate}.csv";

        return response($csvContent, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    /**
     * Get dashboard analytics data for AJAX requests
     */
    public function getAnalytics(Request $request)
    {
        $period = $request->get('period', '30'); // days

        $analytics = [
            'revenue_chart' => Payment::where('payment_status', 'completed')
                ->where('created_at', '>=', now()->subDays($period))
                ->selectRaw('DATE(created_at) as date, SUM(amount_paid_tsh) as revenue')
                ->groupBy('date')
                ->orderBy('date')
                ->pluck('revenue', 'date'),

            'orders_chart' => Order::where('created_at', '>=', now()->subDays($period))
                ->selectRaw('DATE(created_at) as date, COUNT(*) as orders')
                ->groupBy('date')
                ->orderBy('date')
                ->pluck('orders', 'date'),

            'commission_chart' => Transaction::where('transaction_type', 'commission')
                ->where('created_at', '>=', now()->subDays($period))
                ->selectRaw('DATE(created_at) as date, SUM(amount_tsh) as commission')
                ->groupBy('date')
                ->orderBy('date')
                ->pluck('commission', 'date')
        ];

        return response()->json($analytics);
    }

    /**
     * Show admin profile
     */
    public function profile(): View
    {
        $user = auth()->user();
        return view('admin.profile', compact('user'));
    }

    /**
     * Update admin profile
     */
    public function updateProfile(Request $request): RedirectResponse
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