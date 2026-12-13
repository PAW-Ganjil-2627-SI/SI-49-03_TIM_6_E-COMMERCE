<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::orderBy('id', 'desc')->get();
        return view('produk.index', compact('produk'));
    }

    public function create()
    {
        return view('produk.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_produk' => 'required',
            'merek'       => 'required',
            'kategori'    => 'required',
            'warna'       => 'nullable',
            'ukuran'      => 'nullable',
            'berat'       => 'required|numeric',
            'harga'       => 'required|numeric',
            'stok'        => 'required|numeric',
            'deskripsi'   => 'required',
            'foto'        => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi',
            'merek.required'       => 'Merek wajib diisi',
            'kategori.required'    => 'Pilih kategori',
            'berat.required'       => 'Berat wajib diisi',
            'berat.numeric'        => 'Berat hanya boleh angka',
            'harga.required'       => 'Harga wajib diisi',
            'harga.numeric'        => 'Harga hanya boleh angka',
            'stok.required'        => 'Stok wajib diisi',
            'stok.numeric'         => 'Stok hanya boleh angka',
            'deskripsi.required'   => 'Deskripsi wajib diisi',
            'foto.image'           => 'File harus berupa gambar',
            'foto.mimes'           => 'Foto harus berformat JPG, JPEG, PNG, GIF, atau WEBP',
            'foto.max'             => 'Ukuran foto maksimal 2 MB',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('produk', 'public');
        } else {
            unset($validated['foto']);
        }

        Produk::create($validated);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Produk $produk)
    {
        return view('produk.form', compact('produk'));
    }

    public function update(Request $request, Produk $produk)
    {
        $validated = $request->validate([
            'nama_produk' => 'required',
            'merek'       => 'required',
            'kategori'    => 'required',
            'warna'       => 'nullable',
            'ukuran'      => 'nullable',
            'berat'       => 'required|numeric',
            'harga'       => 'required|numeric',
            'stok'        => 'required|numeric',
            'deskripsi'   => 'required',
            'foto'        => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi',
            'merek.required'       => 'Merek wajib diisi',
            'kategori.required'    => 'Pilih kategori',
            'berat.required'       => 'Berat wajib diisi',
            'berat.numeric'        => 'Berat hanya boleh angka',
            'harga.required'       => 'Harga wajib diisi',
            'harga.numeric'        => 'Harga hanya boleh angka',
            'stok.required'        => 'Stok wajib diisi',
            'stok.numeric'         => 'Stok hanya boleh angka',
            'deskripsi.required'   => 'Deskripsi wajib diisi',
            'foto.image'           => 'File harus berupa gambar',
            'foto.mimes'           => 'Foto harus berformat JPG, JPEG, PNG, GIF, atau WEBP',
            'foto.max'             => 'Ukuran foto maksimal 2 MB',
        ]);

        if ($request->hasFile('foto')) {
            $fotoLama = $produk->foto;
            $validated['foto'] = $request->file('foto')->store('produk', 'public');

            if ($fotoLama && Storage::disk('public')->exists($fotoLama)) {
                Storage::disk('public')->delete($fotoLama);
            }
        } else {
            unset($validated['foto']);
        }

        $produk->update($validated);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        if ($produk->foto && Storage::disk('public')->exists($produk->foto)) {
            Storage::disk('public')->delete($produk->foto);
        }

        $produk->delete();
        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus.');
    }
}