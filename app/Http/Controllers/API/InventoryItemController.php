<?php

namespace App\Http\Controllers\API;

use App\Models\InventoryItem;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;

class InventoryItemController extends Controller
{
    public function index(Request $request)
    {
        $query = InventoryItem::query();
        
        // Search functionality
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('sku', 'like', '%' . $request->search . '%');
        }
        
        // Price range filter
        if ($request->has('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        
        if ($request->has('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }
        
        // Efficient pagination
        $items = $query->paginate($request->get('per_page', 15));
        
        return response()->json([
            'success' => true,
            'data' => $items
        ]);
    }
    
    public function show($id)
    {
        $item = Cache::remember('inventory_item_' . $id, 3600, function () use ($id) {
            return InventoryItem::with('warehouses')->findOrFail($id);
        });
        
        return response()->json([
            'success' => true,
            'data' => $item
        ]);
    }
}