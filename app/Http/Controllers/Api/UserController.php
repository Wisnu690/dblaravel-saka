<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // 📋 Get List All Users
    // 📋 Get List Only Users (Role = 'user')
    public function index()
    {
        // 🔹 Hanya ambil akun yang rolenya 'user'
        $users = User::where('role', 'user')->get(); 
        return response()->json($users, 200);
    }

    // ➕ Tambah User Baru (Password Otomatis Di-hash)
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|string',
            'password' => 'required|string|min:6',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'password' => Hash::make($request->password), // 🔒 Otomatis Hash
        ]);

        return response()->json([
            'message' => 'User berhasil ditambahkan',
            'data' => $user
        ], 201);
    }

    // ✏️ Update User & Password (Jika Diisi)
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|string',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;

        // Jika password diisi di Flutter, otomatis hash & simpan
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password); // 🔒 Otomatis Hash
        }

        $user->save();

        return response()->json([
            'message' => 'User berhasil diperbarui',
            'data' => $user
        ], 200);
    }

    // 🗑️ Hapus User
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return response()->json([
            'message' => 'User berhasil dihapus'
        ], 200);
    }
}