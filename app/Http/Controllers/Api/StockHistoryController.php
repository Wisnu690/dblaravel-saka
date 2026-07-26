<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StockHistory;
use App\Models\Item;

class StockHistoryController extends Controller
{
    public function index(Request $request)
    {
        // 1. Buat query dasar
        $query = StockHistory::with('item')->latest();

        // 2. Cek apakah ada query parameter 'user_id'
        if ($request->has('user_id') && $request->user_id != null) {
            $query->where('user_id', $request->user_id);
        }

        // 3. Ambil data hasil query
        $history = $query->get();
        
        return response()->json([
            'success' => true,
            'message' => 'Daftar riwayat stok berhasil diambil',
            'data'    => $history
        ], 200);
    }

    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'item_id'  => 'required|exists:items,id',
            'user_id'  => 'required|exists:users,id', 
            'quantity' => 'required|integer|min:1',
        ]);

        // 2. Simpan secara manual ke database
        $stockHistory = new StockHistory();
        $stockHistory->item_id  = $request->item_id;
        $stockHistory->user_id  = $request->user_id;
        $stockHistory->quantity = $request->quantity; // Menggunakan 'quantity' sesuai migrasi
        $stockHistory->type     = 'in';               
        $stockHistory->notes    = $request->notes ?? null; 
        $stockHistory->save();

        // 3. Update stock utama di tabel Items (Kolomnya 'stock')
        $item = Item::find($request->item_id);
        if ($item) {
            $item->increment('stock', $request->quantity); 
        }

        // 4. Return response sukses berbentuk JSON
        return response()->json([
            'success' => true,
            'message' => 'Stok masuk berhasil dicatat!',
            'data'    => $stockHistory
        ], 201);
    }

    public function stockOut(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'item_id'  => 'required|exists:items,id',
            'user_id'  => 'required|exists:users,id', 
            'quantity' => 'required|integer|min:1',
        ]);

        // 2. Cek apakah stok barang mencukupi
        $item = Item::find($request->item_id);
        if ($item->stock < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Stok tidak mencukupi! Stok saat ini: ' . $item->stock,
            ], 400); // KODE 400 Bad Request jika stok kurang
        }

        // 3. Simpan ke database tabel stock_histories jika stok aman
        $stockHistory = new StockHistory();
        $stockHistory->item_id  = $request->item_id;
        $stockHistory->user_id  = $request->user_id;
        $stockHistory->quantity = $request->quantity;
        $stockHistory->type     = 'out';               // Dikunci 'out' untuk stok keluar
        $stockHistory->notes    = $request->notes ?? null; 
        $stockHistory->save();

        // 4. POTONG otomatis stok utama di tabel Items
        $item->decrement('stock', $request->quantity); // Mengurangi stok

        // 5. Return response sukses
        return response()->json([
            'success' => true,
            'message' => 'Stok keluar berhasil dicatat!',
            'data'    => [
                'history'            => $stockHistory,
                'item_name'          => $item->name,
                'total_stok_sekarang' => $item->stock
            ]
        ], 201);
    }
}