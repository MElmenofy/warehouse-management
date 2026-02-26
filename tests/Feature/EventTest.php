<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Stock;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\InventoryItem;
use App\Events\LowStockDetected;
use Illuminate\Support\Facades\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;

class EventTest extends TestCase
{
    use RefreshDatabase;
    
    protected $user;
    protected $warehouse;
    protected $item;
    
    protected function setUp(): void
    {
        parent::setUp();
        
        $this->user = User::factory()->create();
        $this->warehouse = Warehouse::factory()->create();
        $this->item = InventoryItem::factory()->create([
            'low_stock_threshold' => 5
        ]);
    }
    
    /** @test */
    public function low_stock_event_is_fired_when_stock_below_threshold()
    {
        Event::fake();
        
        $stock = Stock::create([
            'warehouse_id' => $this->warehouse->id,
            'inventory_item_id' => $this->item->id,
            'quantity' => 3 // Below threshold
        ]);
        
        // Trigger the event
        if ($stock->isLowStock()) {
            event(new LowStockDetected($stock));
        }
        
        Event::assertDispatched(LowStockDetected::class, function ($event) use ($stock) {
            return $event->stock->id === $stock->id;
        });
    }
    
    /** @test */
    public function low_stock_event_is_not_fired_when_stock_above_threshold()
    {
        Event::fake();
        
        $stock = Stock::create([
            'warehouse_id' => $this->warehouse->id,
            'inventory_item_id' => $this->item->id,
            'quantity' => 10 // Above threshold
        ]);
        
        if ($stock->isLowStock()) {
            event(new LowStockDetected($stock));
        }
        
        Event::assertNotDispatched(LowStockDetected::class);
    }
    
    /** @test */
    public function low_stock_event_is_fired_during_transfer()
    {
        Event::fake();
        
        // Create stock that will become low after transfer
        Stock::create([
            'warehouse_id' => $this->warehouse->id,
            'inventory_item_id' => $this->item->id,
            'quantity' => 8 // Will become 3 after transfer
        ]);
        
        $anotherWarehouse = Warehouse::factory()->create();
        
        $this->actingAs($this->user)
             ->postJson('/api/stock-transfers', [
                 'from_warehouse_id' => $this->warehouse->id,
                 'to_warehouse_id' => $anotherWarehouse->id,
                 'inventory_item_id' => $this->item->id,
                 'quantity' => 5
             ]);
        
        Event::assertDispatched(LowStockDetected::class);
    }
}