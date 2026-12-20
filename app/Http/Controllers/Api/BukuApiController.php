<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\Request;

class BukuApiController extends Controller
{
    // GET: Menampilkan seluruh data buku
    public function index()
    {
        $buku = Buku::with('kategori')->get();

        return response()->json([
            'success' => true,
            'message' => 'Data buku berhasil ditampilkan',
            'data' => $buku
        ], 200);
    }

    // POST: Menambahkan data buku
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kd_buku' => 'required|string|max:10|unique:buku,kd_buku',
            'judul_buku' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1000|max:2100',
            'kd_kategori' => 'required|exists:kategori,kd_kategori'
        ]);

        $buku = Buku::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data buku berhasil ditambahkan',
            'data' => $buku
        ], 201);
    }

    // PUT: Memperbarui data buku
    public function update(Request $request, string $id)
    {
        $buku = Buku::findOrFail($id);

        $validated = $request->validate([
            'judul_buku' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1000|max:2100',
            'kd_kategori' => 'required|exists:kategori,kd_kategori'
        ]);

        $buku->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data buku berhasil diperbarui',
            'data' => $buku
        ], 200);
    }

    // DELETE: Menghapus data buku
    public function destroy(string $id)
    {
        $buku = Buku::findOrFail($id);

        $buku->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data buku berhasil dihapus'
        ], 200);
    }
}
