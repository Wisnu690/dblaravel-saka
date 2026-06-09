<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Item;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::with('category')->get();

        return response()->json([
            'data' => $items
        ]);
    }
    public function store(Request $request)
    {
        $item = Item::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'brand' => $request->brand,
            'barcode' => $request->barcode,
            'sku' => $request->sku,
            'stock' => $request->stock,
        ]);

        return response()->json([
            'message' => 'Item berhasil ditambahkan',
            'data' => $item
        ]);
    }
    
    public function update(Request $request, Item $item)
    {
        $item->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'brand' => $request->brand,
            'barcode' => $request->barcode,
            'sku' => $request->sku,
            'stock' => $request->stock,
        ]);

        return response()->json([
            'message' => 'Item berhasil diupdate',
            'data' => $item
        ]);
    }
    
    public function show(Item $item)
    {
        return response()->json([
            'data' => $item->load('category')
        ]);
    }

    public function destroy(Item $item)
    {
        $item->delete();

        return response()->json([
            'message' => 'Item berhasil dihapus'
        ]);
    }
}