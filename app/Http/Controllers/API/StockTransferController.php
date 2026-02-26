<?php

namespace App\Http\Controllers\API;

use App\Models\Stock;
use App\Models\StockTransfer;
use App\Events\LowStockDetected;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\ValidationException;

class StockTransferController extends Controller
{
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'from_warehouse_id' => 'required|exists:warehouses,id',
                'to_warehouse_id' => 'required|exists:warehouses,id|different:from_warehouse_id',
                'inventory_item_id' => 'required|exists:inventory_items,id',
                'quantity' => 'required|integer|min:1'
            ]);
            
            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }
            
            // Check source stock exists
            $sourceStock = Stock::where([
                'warehouse_id' => $request->from_warehouse_id,
                'inventory_item_id' => $request->inventory_item_id
            ])->first();
            
            if (!$sourceStock) {
                return response()->json([
                    'success' => false,
                    'message' => 'Source warehouse does not have this item in stock'
                ], 404);
            }
            
            if ($sourceStock->quantity < $request->quantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient stock in source warehouse'
                ], 400);
            }
            
            // Use database transaction
            return DB::transaction(function () use ($request, $sourceStock) {
                
                // Create transfer record
                $transfer = StockTransfer::create([
                    'from_warehouse_id' => $request->from_warehouse_id,
                    'to_warehouse_id' => $request->to_warehouse_id,
                    'inventory_item_id' => $request->inventory_item_id,
                    'quantity' => $request->quantity,
                    'status' => 'completed'
                ]);
                
                // Update source stock
                $sourceStock->quantity -= $request->quantity;
                $sourceStock->save();
                
                // Check low stock after update
                if ($sourceStock->isLowStock()) {
                    event(new LowStockDetected($sourceStock));
                }
                
                // Update or create destination stock
                $destinationStock = Stock::firstOrCreate(
                    [
                        'warehouse_id' => $request->to_warehouse_id,
                        'inventory_item_id' => $request->inventory_item_id
                    ],
                    ['quantity' => 0]
                );
                
                $destinationStock->quantity += $request->quantity;
                $destinationStock->save();
                
                // Clear cache
                $this->clearWarehouseCache($request->from_warehouse_id);
                $this->clearWarehouseCache($request->to_warehouse_id);
                
                return response()->json([
                    'success' => true,
                    'data' => $transfer->load(['fromWarehouse', 'toWarehouse', 'inventoryItem']),
                    'message' => 'Stock transferred successfully'
                ], 201);
            });
            
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Transfer failed: ' . $e->getMessage()
            ], 500);
        }
    }
    
    private function clearWarehouseCache($warehouseId)
    {
        Cache::forget('warehouse_' . $warehouseId . '_inventory');
    }
}