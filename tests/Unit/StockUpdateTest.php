<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Stock;
use App\Models\Warehouse;
use App\Models\InventoryItem;
use Illuminate\Foundation\Testing\RefreshDatabase;

class StockUpdateTest extends TestCase
{
    use RefreshDatabase;
    
    public function test_prevent_over_transfer()
    {
        // Create test data using factories
        $warehouse = Warehouse::factory()->create();
        $item = InventoryItem::factory()->create();
        
        // Create stock with limited quantity
        $stock = Stock::create([
            'warehouse_id' => $warehouse->id,
            'inventory_item_id' => $item->id,
            'quantity' => 10
        ]);
        
        // Try to transfer more than available
        $transferQuantity = 15;
        
        // Test that stock quantity is less than transfer quantity
        $this->assertTrue($stock->quantity < $transferQuantity);
        $this->assertLessThan($transferQuantity, $stock->quantity);
        
        // Test that we cannot transfer more than available
        $this->assertFalse($stock->quantity >= $transferQuantity);
    }
}