<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    protected $fillable = ['warehouse_id', 'inventory_item_id', 'quantity'];
    
    protected $casts = [
        'quantity' => 'integer'
    ];
    
    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }
    
    public function inventoryItem()
    {
        return $this->belongsTo(InventoryItem::class);
    }
    
    public function isLowStock()
    {
        return $this->quantity <= $this->inventoryItem->low_stock_threshold;
    }
}