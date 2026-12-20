<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BukuController extends Controller
{
    // Menampilkan seluruh data buku
    public function index()
    {
        $buku = Buku::with('kategori')->get();

        return view('buku.index', compact('buku'));
    }

    // Menampilkan form tambah buku
    public function create()
    {
        $kategori = Kategori::all();

        return view('buku.create', compact('kategori'));
    }

    // Menyimpan buku baru
    public function store(Request $request)
    {
        $request->validate([
            'kd_buku' => [
                'required',
                'string',
                'max:10',
                'unique:buku,kd_buku'
            ],
            'judul_buku' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1000|max:2100',
            'kd_kategori' => 'required|exists:kategori,kd_kategori'
        ]);

        Buku::create($request->only([
            'kd_buku',
            'judul_buku',
            'tahun_terbit',
            'kd_kategori'
        ]));

        return redirect()
            ->route('buku.index')
            ->with('success', 'Data buku berhasil ditambahkan.');
    }

    // Menampilkan form edit
    public function edit(string $id)
    {
        $buku = Buku::findOrFail($id);
        $kategori = Kategori::all();

        return view('buku.edit', compact('buku', 'kategori'));
    }

    // Memperbarui data buku
    public function update(Request $request, string $id)
    {
        $buku = Buku::findOrFail($id);

        $request->validate([
            'judul_buku' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1000|max:2100',
            'kd_kategori' => 'required|exists:kategori,kd_kategori'
        ]);

        $buku->update($request->only([
            'judul_buku',
            'tahun_terbit',
            'kd_kategori'
        ]));

        return redirect()
            ->route('buku.index')
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    // Menghapus data buku
    public function destroy(string $id)
    {
        $buku = Buku::findOrFail($id);

        $buku->delete();

        return redirect()
            ->route('buku.index')
            ->with('success', 'Data buku berhasil dihapus.');
    }
}
