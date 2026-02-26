<?php

namespace App\Listeners;

use App\Events\LowStockDetected;
use Illuminate\Support\Facades\Log;

class SendLowStockNotification
{
    public function handle(LowStockDetected $event)
    {
        $stock = $event->stock;
        $item = $stock->inventoryItem;
        $warehouse = $stock->warehouse;
        
        $message = "Low stock detected for item: {$item->name} (SKU: {$item->sku}) in warehouse: {$warehouse->name}. Current quantity: {$stock->quantity}, Threshold: {$item->low_stock_threshold}";
        
        Log::warning($message);
        
        // here mybe send email 
        // Mail::to('admin@example.com')->send(new LowStockMail($stock));
    }
}