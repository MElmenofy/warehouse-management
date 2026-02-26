<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\InventoryItemController;
use App\Http\Controllers\API\WarehouseController;
use App\Http\Controllers\API\StockTransferController;

// Protected routes (require authentication)
Route::middleware('auth:sanctum')->group(function () {
    // Inventory Items
    Route::get('/inventory', [InventoryItemController::class, 'index']);
    Route::get('/inventory/{id}', [InventoryItemController::class, 'show']);
    
    // Stock Transfers
    Route::post('/stock-transfers', [StockTransferController::class, 'store']);
    
    // Warehouse specific
    Route::get('/warehouses/{id}/inventory', [WarehouseController::class, 'inventory']);
});