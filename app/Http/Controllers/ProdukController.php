<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Kategori;

class ProdukController extends Controller
{
    public function index(Request $request)
{
    $query = Produk::with('kategori');

    if ($request->has('search') && $request->search != '') {
        $search = $request->search;
        $query->where('nama', 'like', "%{$search}%")
              ->orWhereHas('kategori', function($q) use ($search) {
                  $q->where('nama', 'like', "%{$search}%");
              });
    }

    $produks = $query->paginate(10);

    return view('produk.index', compact('produks'));
}


    public function create()
    {
        $kategoris = Kategori::all(); 
        return view('produk.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|integer',
            'deskripsi' => 'nullable|string',
            'kategori_id' => 'nullable|exists:kategoris,id',
            'gambar' => 'nullable|image|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar')->store('produk', 'public');
            $data['gambar'] = $file;
        }

        Produk::create($data);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan');
    }

    public function show($id)
    {
        $produk = Produk::with('kategori')->findOrFail($id);
        return view('produk.show', compact('produk'));
    }

    public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        $kategoris = Kategori::all();
        return view('produk.edit', compact('produk', 'kategoris'));
    }

    
    public function update(Request $request, $id)
{
    $request->validate([
        'nama' => 'required|string|max:255',
        'harga' => 'required|integer',
        'deskripsi' => 'nullable|string',
        'kategori_id' => 'nullable|exists:kategoris,id',
        'gambar' => 'nullable|image|max:2048',
    ]);

    $produk = Produk::findOrFail($id);

    $data = $request->only(['nama', 'harga', 'deskripsi', 'kategori_id']);

    if ($request->hasFile('gambar')) {
        $file = $request->file('gambar')->store('produk', 'public');
        $data['gambar'] = $file;
    }
    $produk->update($data);

    return redirect()->route('produk.index')->with('success', 'Produk berhasil diperbarui');
}



    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);
        $produk->delete();

        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus');
    }
}
