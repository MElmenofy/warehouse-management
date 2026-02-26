<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InventoryItem extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'sku', 'description', 'price', 'low_stock_threshold'];
    
    protected $casts = [
        'price' => 'decimal:2',
        'low_stock_threshold' => 'integer'
    ];
    
    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }
    
    public function warehouses()
    {
        return $this->belongsToMany(Warehouse::class, 'stocks')
                    ->withPivot('quantity')
                    ->withTimestamps();
    }
}