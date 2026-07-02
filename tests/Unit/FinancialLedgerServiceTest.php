<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\FinancialLedgerService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class FinancialLedgerServiceTest extends TestCase
{
    use RefreshDatabase;

    protected $financialService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->financialService = new FinancialLedgerService();
    }

    /** @test */
    public function it_calculates_correct_commission_split()
    {
        // Test with 10,000 Tsh
        $itemTotal = 10000.00;
        $commission = $this->financialService->calculateCommission($itemTotal);
        $vendorAmount = $this->financialService->calculateVendorAmount($itemTotal, $commission);

        $this->assertEquals(1000.00, $commission); // 10% of 10,000
        $this->assertEquals(9000.00, $vendorAmount); // 90% of 10,000
        $this->assertEquals($itemTotal, $commission + $vendorAmount); // Totals should match
    }

    /** @test */
    public function it_handles_fractional_amounts_correctly()
    {
        // Test with 1,337 Tsh (odd amount)
        $itemTotal = 1337.00;
        $commission = $this->financialService->calculateCommission($itemTotal);
        $vendorAmount = $this->financialService->calculateVendorAmount($itemTotal, $commission);

        $this->assertEquals(133.70, $commission); // 10% of 1,337
        $this->assertEquals(1203.30, $vendorAmount); // 90% of 1,337
        $this->assertEquals($itemTotal, $commission + $vendorAmount); // Totals should match
    }

    /** @test */
    public function it_rounds_amounts_to_two_decimal_places()
    {
        // Test with amount that creates rounding scenario
        $itemTotal = 333.33;
        $commission = $this->financialService->calculateCommission($itemTotal);
        $vendorAmount = $this->financialService->calculateVendorAmount($itemTotal, $commission);

        $this->assertEquals(33.33, $commission);
        $this->assertEquals(300.00, $vendorAmount);
        
        // Due to rounding, the sum might be slightly off, but should be within acceptable range
        $this->assertEqualsWithDelta($itemTotal, $commission + $vendorAmount, 0.01);
    }
}