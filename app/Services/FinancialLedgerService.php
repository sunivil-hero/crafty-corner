<?php

namespace App\Services;

use App\Models\EscrowLedger;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Log;

class FinancialLedgerService
{
    /**
     * Platform commission rate (10% as per $FR11, $FR29)
     */
    const COMMISSION_RATE = 0.10;

    /**
     * Execute automated commission split and create escrow ledger entry
     * 
     * @param OrderItem $orderItem
     * @return EscrowLedger
     */
    public function processCommissionSplit(OrderItem $orderItem): EscrowLedger
    {
        // Calculate the 10% split math ($FR11, $FR29)
        $itemTotal = $orderItem->subtotal_tsh;
        $commission = $this->calculateCommission($itemTotal);
        $vendorAmount = $this->calculateVendorAmount($itemTotal, $commission);

        // Create escrow ledger entry
        $escrowEntry = EscrowLedger::create([
            'order_item_id' => $orderItem->id,
            'seller_id' => $orderItem->seller_id,
            'total_amount_tsh' => $itemTotal,
            'commission_held_tsh' => $commission,
            'vendor_amount_held_tsh' => $vendorAmount,
            'status' => EscrowLedger::STATUS_HELD // Funds locked ($FR7)
        ]);

        // Log the financial transaction for audit trail
        Log::info('Commission split processed', [
            'order_item_id' => $orderItem->id,
            'seller_id' => $orderItem->seller_id,
            'total_amount' => $itemTotal,
            'commission' => $commission,
            'vendor_amount' => $vendorAmount,
            'escrow_ledger_id' => $escrowEntry->id
        ]);

        return $escrowEntry;
    }

    /**
     * Calculate platform commission (10%)
     * 
     * @param float $itemTotal
     * @return float
     */
    public function calculateCommission(float $itemTotal): float
    {
        return round($itemTotal * self::COMMISSION_RATE, 2);
    }

    /**
     * Calculate vendor payout amount (90%)
     * 
     * @param float $itemTotal
     * @param float $commission
     * @return float
     */
    public function calculateVendorAmount(float $itemTotal, float $commission): float
    {
        return round($itemTotal - $commission, 2);
    }

    /**
     * Get seller's pending balance from held escrow ($NFR8)
     * 
     * @param int $sellerId
     * @return array
     */
    public function getSellerEscrowBalance(int $sellerId): array
    {
        $heldEscrow = EscrowLedger::forSeller($sellerId)->held()->get();
        
        $totalHeld = $heldEscrow->sum('vendor_amount_held_tsh');
        $totalCommission = $heldEscrow->sum('commission_held_tsh');
        $totalAmount = $heldEscrow->sum('total_amount_tsh');
        $itemCount = $heldEscrow->count();

        return [
            'pending_balance_tsh' => $totalHeld,
            'pending_balance_formatted' => number_format($totalHeld, 0) . ' Tsh', // $NFR8 formatting
            'commission_held_tsh' => $totalCommission,
            'commission_held_formatted' => number_format($totalCommission, 0) . ' Tsh',
            'total_sales_tsh' => $totalAmount,
            'total_sales_formatted' => number_format($totalAmount, 0) . ' Tsh',
            'pending_items_count' => $itemCount,
            'escrow_entries' => $heldEscrow
        ];
    }

    /**
     * Get seller's released balance from escrow
     * 
     * @param int $sellerId
     * @return array
     */
    public function getSellerReleasedBalance(int $sellerId): array
    {
        $releasedEscrow = EscrowLedger::forSeller($sellerId)->released()->get();
        
        $totalReleased = $releasedEscrow->sum('vendor_amount_held_tsh');
        $totalCommission = $releasedEscrow->sum('commission_held_tsh');
        $itemCount = $releasedEscrow->count();

        return [
            'released_balance_tsh' => $totalReleased,
            'released_balance_formatted' => number_format($totalReleased, 0) . ' Tsh',
            'commission_paid_tsh' => $totalCommission,
            'commission_paid_formatted' => number_format($totalCommission, 0) . ' Tsh',
            'completed_items_count' => $itemCount,
            'escrow_entries' => $releasedEscrow
        ];
    }

    /**
     * Get comprehensive seller financial summary
     * 
     * @param int $sellerId
     * @return array
     */
    public function getSellerFinancialSummary(int $sellerId): array
    {
        $heldBalance = $this->getSellerEscrowBalance($sellerId);
        $releasedBalance = $this->getSellerReleasedBalance($sellerId);

        return [
            'held' => $heldBalance,
            'released' => $releasedBalance,
            'total_earnings_tsh' => $heldBalance['pending_balance_tsh'] + $releasedBalance['released_balance_tsh'],
            'total_earnings_formatted' => number_format(
                $heldBalance['pending_balance_tsh'] + $releasedBalance['released_balance_tsh'], 
                0
            ) . ' Tsh',
            'total_commission_tsh' => $heldBalance['commission_held_tsh'] + $releasedBalance['commission_paid_tsh'],
            'total_commission_formatted' => number_format(
                $heldBalance['commission_held_tsh'] + $releasedBalance['commission_paid_tsh'], 
                0
            ) . ' Tsh'
        ];
    }

    /**
     * Release escrow funds for delivered items
     * 
     * @param int $orderItemId
     * @param string|null $notes
     * @return bool
     */
    public function releaseEscrowFunds(int $orderItemId, string $notes = null): bool
    {
        $escrowEntry = EscrowLedger::where('order_item_id', $orderItemId)
            ->where('status', EscrowLedger::STATUS_HELD)
            ->first();

        if (!$escrowEntry) {
            Log::warning('Escrow entry not found for release', ['order_item_id' => $orderItemId]);
            return false;
        }

        $escrowEntry->release($notes);

        Log::info('Escrow funds released', [
            'order_item_id' => $orderItemId,
            'seller_id' => $escrowEntry->seller_id,
            'vendor_amount' => $escrowEntry->vendor_amount_held_tsh,
            'escrow_ledger_id' => $escrowEntry->id
        ]);

        return true;
    }

    /**
     * Process bulk escrow release for multiple items
     * 
     * @param array $orderItemIds
     * @param string|null $notes
     * @return array
     */
    public function bulkReleaseEscrowFunds(array $orderItemIds, string $notes = null): array
    {
        $results = ['success' => [], 'failed' => []];

        foreach ($orderItemIds as $orderItemId) {
            if ($this->releaseEscrowFunds($orderItemId, $notes)) {
                $results['success'][] = $orderItemId;
            } else {
                $results['failed'][] = $orderItemId;
            }
        }

        return $results;
    }

    /**
     * Process order payment completion - move escrow from pending to confirmed
     * 
     * @param \App\Models\Payment $payment
     * @return void
     */
    public function processOrderPaymentCompletion(\App\Models\Payment $payment): void
    {
        // Get all escrow entries for this order's items
        $orderItems = $payment->order->orderItems;
        
        foreach ($orderItems as $orderItem) {
            $escrowEntry = EscrowLedger::where('order_item_id', $orderItem->id)
                ->where('status', EscrowLedger::STATUS_HELD)
                ->first();
                
            if ($escrowEntry) {
                // Update escrow status to reflect payment confirmation
                // Funds remain in escrow until delivery confirmation
                Log::info('Payment confirmed for escrow entry', [
                    'payment_id' => $payment->id,
                    'order_item_id' => $orderItem->id,
                    'escrow_ledger_id' => $escrowEntry->id,
                    'amount' => $escrowEntry->vendor_amount_held_tsh
                ]);
            }
        }
    }
}