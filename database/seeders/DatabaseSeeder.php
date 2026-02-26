<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Warehouse;
use App\Models\InventoryItem;
use App\Models\Stock;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password')
        ]);
        
        // Create warehouses
        $warehouse1 = Warehouse::create([
            'name' => 'Main Warehouse',
            'location' => 'New York'
        ]);
        
        $warehouse2 = Warehouse::create([
            'name' => 'Secondary Warehouse',
            'location' => 'Los Angeles'
        ]);
        
        // Create inventory items
        $item1 = InventoryItem::create([
            'name' => 'Laptop',
            'sku' => 'LAP001',
            'description' => 'High-performance laptop',
            'price' => 999.99,
            'low_stock_threshold' => 5
        ]);
        
        $item2 = InventoryItem::create([
            'name' => 'Mouse',
            'sku' => 'MOU001',
            'description' => 'Wireless mouse',
            'price' => 29.99,
            'low_stock_threshold' => 10
        ]);
        
        // Create stocks
        Stock::create([
            'warehouse_id' => $warehouse1->id,
            'inventory_item_id' => $item1->id,
            'quantity' => 10
        ]);
        
        Stock::create([
            'warehouse_id' => $warehouse1->id,
            'inventory_item_id' => $item2->id,
            'quantity' => 25
        ]);
        
        Stock::create([
            'warehouse_id' => $warehouse2->id,
            'inventory_item_id' => $item1->id,
            'quantity' => 3 // Low stock
        ]);
    }
}