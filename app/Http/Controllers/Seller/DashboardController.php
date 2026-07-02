<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Show the seller dashboard with metrics and data.
     * Calculates earnings, escrow balance, orders, and products for authenticated seller only.
     */
    public function index(): View
    {
        $sellerId = auth()->id();
        
        // Calculate Total Earnings (FR11): Sum of completed transactions minus 10% commission  
        $completedTransactions = Transaction::where('seller_id', $sellerId)
            ->where('status', 'completed')
            ->sum('amount_tsh');
        
        $totalEarnings = $completedTransactions * 0.9; // Subtract 10% commission
        
        // Calculate Escrow Balance (FR7): Sum of funds for orders pending admin release through payments
        $escrowBalance = DB::table('payments')
            ->join('orders', 'payments.order_id', '=', 'orders.id')
            ->join('order_items', 'orders.id', '=', 'order_items.order_id')
            ->where('order_items.seller_id', $sellerId)
            ->where('payments.escrow_status', 'held')
            ->sum('payments.seller_amount_tsh');
        
        // Active Orders Count: Count of incomplete orders containing this seller's products
        $activeOrdersCount = OrderItem::where('seller_id', $sellerId)
            ->whereHas('order', function($query) {
                $query->whereIn('order_status', ['processing', 'shipped'])
                      ->orWhere('delivery_status', 'out_for_delivery');
            })
            ->distinct('order_id')
            ->count('order_id');
        
        // Total Products Listed: Total count of items added by this artisan
        $totalProductsListed = Product::where('seller_id', $sellerId)->count();
        
        // Recent Order Items for this seller only (FR31, FR33)
        $recentOrderItems = OrderItem::with(['order.buyer', 'product', 'order.deliveryAddress'])
            ->where('seller_id', $sellerId)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        // Check for new unread orders (FR9)
        $newOrdersCount = OrderItem::where('seller_id', $sellerId)
            ->whereHas('order', function($query) {
                $query->where('order_status', 'processing');
            })
            ->where('created_at', '>=', now()->subHours(24))
            ->count();

        // Get unread notifications (FR9)
        $unreadNotifications = Notification::getUnreadForUser($sellerId);
        
        return view('seller.dashboard', compact(
            'totalEarnings',
            'escrowBalance', 
            'activeOrdersCount',
            'totalProductsListed',
            'recentOrderItems',
            'newOrdersCount',
            'unreadNotifications'
        ));
    }

    /**
     * Fetch incoming order items with strict data isolation (FR31, FR33)
     */
    public function orders(): View
    {
        $sellerId = auth()->id();
        
        // Strict Data Isolation: Only show orders for authenticated seller
        $orderItems = OrderItem::with(['order.buyer', 'product', 'order.deliveryAddress'])
            ->where('seller_id', $sellerId) // FR31, FR33: Strict filtering
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        return view('seller.orders', compact('orderItems'));
    }

    /**
     * Update order item status through shipping workflow (FR22)
     * Processing → On Delivery → Delivered
     */
    public function updateStatus(Request $request, $orderItemId): RedirectResponse
    {
        $sellerId = auth()->id();
        
        $request->validate([
            'status' => 'required|in:processing,shipped,delivered'
        ]);
        
        // Find order item and verify it belongs to authenticated seller (FR31)
        $orderItem = OrderItem::with('order')->where('id', $orderItemId)
            ->where('seller_id', $sellerId)
            ->firstOrFail();
        
        $newStatus = $request->status;
        $currentOrderStatus = $orderItem->order->order_status;
        $currentDeliveryStatus = $orderItem->order->delivery_status;
        
        // Update the order status based on the new status
        DB::transaction(function() use ($orderItem, $newStatus, $sellerId) {
            switch($newStatus) {
                case 'shipped':
                    $orderItem->order->update([
                        'order_status' => 'shipped',
                        'delivery_status' => 'shipped',
                        'shipped_at' => now()
                    ]);
                    break;
                    
                case 'delivered':
                    $orderItem->order->update([
                        'order_status' => 'delivered',
                        'delivery_status' => 'delivered',
                        'delivered_at' => now()
                    ]);
                    
                    // Create escrow payment record for admin release (FR7)
                    \App\Models\Payment::create([
                        'order_id' => $orderItem->order_id,
                        'buyer_id' => $orderItem->order->buyer_id,
                        'seller_id' => $sellerId,
                        'payment_method' => 'escrow',
                        'transaction_reference' => 'ESC-' . strtoupper(uniqid()),
                        'amount_paid_tsh' => $orderItem->subtotal_tsh,
                        'commission_tsh' => $orderItem->subtotal_tsh * 0.10,
                        'seller_amount_tsh' => $orderItem->subtotal_tsh * 0.90,
                        'payment_status' => 'completed',
                        'escrow_status' => 'held',
                        'processed_at' => now()
                    ]);
                    break;
            }
        });
        
        $statusMessages = [
            'shipped' => 'Order marked as shipped. Customer will be notified.',
            'delivered' => 'Order completed! Payment has been processed to escrow awaiting admin release.'
        ];
        
        return redirect()->back()->with('success', $statusMessages[$newStatus] ?? 'Status updated successfully.');
    }

    /**
     * Mark notification as read (FR9)
     */
    public function markNotificationAsRead(Request $request, $notificationId)
    {
        $sellerId = auth()->id();
        
        $notification = Notification::where('id', $notificationId)
            ->where('recipient_id', $sellerId)
            ->firstOrFail();
            
        $notification->markAsRead();
        
        return response()->json(['success' => true]);
    }
}