<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Stock;
use App\Models\Warehouse;
use App\Models\InventoryItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;

class StockTransferTest extends TestCase
{
    use RefreshDatabase;
    
    protected $user;
    protected $warehouse1;
    protected $warehouse2;
    protected $item;
    
    protected function setUp(): void
    {
        parent::setUp();
        
        $this->user = User::factory()->create();
        $this->warehouse1 = Warehouse::factory()->create();
        $this->warehouse2 = Warehouse::factory()->create();
        $this->item = InventoryItem::factory()->create();
    }
    
    #[Test]
    public function authenticated_user_can_transfer_stock_successfully()
    {
        // Create initial stock
        Stock::create([
            'warehouse_id' => $this->warehouse1->id,
            'inventory_item_id' => $this->item->id,
            'quantity' => 50
        ]);
        
        Stock::create([
            'warehouse_id' => $this->warehouse2->id,
            'inventory_item_id' => $this->item->id,
            'quantity' => 10
        ]);
        
        $response = $this->actingAs($this->user)
                        ->postJson('/api/stock-transfers', [
                            'from_warehouse_id' => $this->warehouse1->id,
                            'to_warehouse_id' => $this->warehouse2->id,
                            'inventory_item_id' => $this->item->id,
                            'quantity' => 20
                        ]);
        
        $response->assertStatus(201)
                 ->assertJson(['success' => true]);
        
        $this->assertDatabaseHas('stocks', [
            'warehouse_id' => $this->warehouse1->id,
            'inventory_item_id' => $this->item->id,
            'quantity' => 30
        ]);
    }
    
    #[Test]
    public function cannot_transfer_more_than_available_stock()
    {
        Stock::create([
            'warehouse_id' => $this->warehouse1->id,
            'inventory_item_id' => $this->item->id,
            'quantity' => 5
        ]);
        
        $response = $this->actingAs($this->user)
                        ->postJson('/api/stock-transfers', [
                            'from_warehouse_id' => $this->warehouse1->id,
                            'to_warehouse_id' => $this->warehouse2->id,
                            'inventory_item_id' => $this->item->id,
                            'quantity' => 10
                        ]);
        
        $response->assertStatus(400)
                 ->assertJson(['message' => 'Insufficient stock in source warehouse']);
    }
    
    #[Test]
    public function transfer_requires_authentication()
    {
        $response = $this->postJson('/api/stock-transfers', [
            'from_warehouse_id' => 1,
            'to_warehouse_id' => 2,
            'inventory_item_id' => 1,
            'quantity' => 5
        ]);
        
        $response->assertStatus(401);
    }
    
    #[Test]
    public function transfer_validation_fails_with_invalid_warehouse_ids()
    {
        $response = $this->actingAs($this->user)
                        ->postJson('/api/stock-transfers', [
                            'from_warehouse_id' => 99999,
                            'to_warehouse_id' => 88888,
                            'inventory_item_id' => $this->item->id,
                            'quantity' => 5
                        ]);
        
        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['from_warehouse_id', 'to_warehouse_id']);
    }
    
    #[Test]
    public function transfer_validation_fails_with_same_warehouses()
    {
        $response = $this->actingAs($this->user)
                        ->postJson('/api/stock-transfers', [
                            'from_warehouse_id' => $this->warehouse1->id,
                            'to_warehouse_id' => $this->warehouse1->id,
                            'inventory_item_id' => $this->item->id,
                            'quantity' => 5
                        ]);
        
        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['to_warehouse_id']);
    }
    
    #[Test]
    public function transfer_validation_fails_with_invalid_quantity()
    {
        $response = $this->actingAs($this->user)
                        ->postJson('/api/stock-transfers', [
                            'from_warehouse_id' => $this->warehouse1->id,
                            'to_warehouse_id' => $this->warehouse2->id,
                            'inventory_item_id' => $this->item->id,
                            'quantity' => 0
                        ]);
        
        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['quantity']);
    }
    
    #[Test]
    public function transfer_fails_when_source_warehouse_does_not_have_item()
    {
        $response = $this->actingAs($this->user)
                        ->postJson('/api/stock-transfers', [
                            'from_warehouse_id' => $this->warehouse1->id,
                            'to_warehouse_id' => $this->warehouse2->id,
                            'inventory_item_id' => $this->item->id,
                            'quantity' => 5
                        ]);
        
        $response->assertStatus(404)
                 ->assertJson(['message' => 'Source warehouse does not have this item in stock']);
    }
    
    #[Test]
    public function transfer_creates_destination_stock_if_not_exists()
    {
        Stock::create([
            'warehouse_id' => $this->warehouse1->id,
            'inventory_item_id' => $this->item->id,
            'quantity' => 50
        ]);
        
        $response = $this->actingAs($this->user)
                        ->postJson('/api/stock-transfers', [
                            'from_warehouse_id' => $this->warehouse1->id,
                            'to_warehouse_id' => $this->warehouse2->id,
                            'inventory_item_id' => $this->item->id,
                            'quantity' => 20
                        ]);
        
        $response->assertStatus(201);
        
        $this->assertDatabaseHas('stocks', [
            'warehouse_id' => $this->warehouse2->id,
            'inventory_item_id' => $this->item->id,
            'quantity' => 20
        ]);
    }
}