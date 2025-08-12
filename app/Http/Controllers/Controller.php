<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class bukuController extends Controller
{
    /**
     * Tampilkan daftar buku.
     */
    public function index(): View
    {
        $buku = Buku::latest()->paginate(5);
        return view('buku.index', compact('buku'));
    }

    public function create(): View
    {
        return view('buku.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => 'required|min:3',
            'deskripsi' => 'required|min:10'
        ]);

        Buku::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi
        ]);

        return redirect()->route('buku.index')->with(['success' => 'Data Berhasil Disimpan!']);
    }
    public function edit(string $id): View
{
    // Ambil data buku berdasarkan ID
    $buku = Buku::findOrFail($id);

    // Tampilkan view edit dengan data buku
    return view('buku.edit', compact('buku'));
}
public function update(Request $request, string $id): RedirectResponse
{
    // Validasi data
    $validated = $request->validate([
        'judul' => 'required|min:3',
        'deskripsi' => 'required|min:10',
    ]);

    // Cari buku berdasarkan ID
    $buku = Buku::findOrFail($id);

    // Update data buku
    $buku->update($validated);

    // Redirect ke halaman index dengan pesan sukses
    return redirect()->route('buku.index')->with(['success' => 'Data Berhasil Diubah!']);
}
}
