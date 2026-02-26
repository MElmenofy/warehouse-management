<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Warehouse extends Model
{ 
    use HasFactory;
    protected $fillable = ['name', 'location'];
    
    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }
    
    public function inventoryItems()
    {
        return $this->belongsToMany(InventoryItem::class, 'stocks')
                    ->withPivot('quantity')
                    ->withTimestamps();
    }
}