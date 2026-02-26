<?php

namespace App\Http\Controllers\API;

use App\Models\Warehouse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache; 

class WarehouseController extends Controller
{
    public function inventory(Request $request, $id)
    {
        $warehouse = Warehouse::findOrFail($id);
        
        // Create a unique cache key based on request parameters
        $page = $request->get('page', 1);
        $perPage = $request->get('per_page', 15);
        $itemName = $request->get('item_name', '');
        
        $cacheKey = 'warehouse_' . $id . '_inventory_page_' . $page . '_per_' . $perPage . '_filter_' . md5($itemName);
        
        $inventory = Cache::remember($cacheKey, 300, function () use ($warehouse, $request, $perPage) {
            $query = $warehouse->stocks()->with('inventoryItem');
            
            // Filter by item name
            if ($request->has('item_name') && !empty($request->item_name)) {
                $query->whereHas('inventoryItem', function ($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->item_name . '%');
                });
            }
            
            return $query->paginate($perPage);
        });
        
        return response()->json([
            'success' => true,
            'data' => $inventory
        ]);
    }
}