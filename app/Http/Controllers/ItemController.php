<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    /**
     * Tampilkan daftar sumber daya (READ)
     */
    public function index()
    {
        $items = Item::latest()->paginate(10);
        // PERBAIKAN: Ganti 'item.index' menjadi 'items.index'
        return view('items.index', compact('items'));
    }

    /**
     * Tampilkan formulir untuk membuat sumber daya baru (CREATE - Form)
     */
    public function create()
    {
         return view('items.create');
    }

    /**
     * Simpan sumber daya yang baru dibuat di penyimpanan (CREATE - Logic)
     */
    public function store(Request $request)
    {
        // Validasi data
        $request->validate([
            'nama' => 'required|max:100',
            'jabatan' => 'required|max:50',
            'umur' => 'required|integer|min:18|max:65',
            'alamat' => 'required',
        ]);

        Item::create($request->all());

        return redirect()->route('item.index')
                         ->with('success','Data Pegawai berhasil ditambahkan!');
    }

    /**
     * Tampilkan formulir untuk mengedit sumber daya tertentu (UPDATE - Form)
     */
    public function edit(Item $item)
    {
        // PERBAIKAN: Ganti 'item.edit' menjadi 'items.edit'
        return view('items.edit', compact('item'));
    }

    /**
     * Perbarui sumber daya tertentu di penyimpanan (UPDATE - Logic)
     */
    public function update(Request $request, Item $item)
    {
        // Validasi data
        $request->validate([
            'nama' => 'required|max:100',
            'jabatan' => 'required|max:50',
            'umur' => 'required|integer|min:18|max:65',
            'alamat' => 'required',
        ]);

        $item->update($request->all());

        return redirect()->route('item.index')
                         ->with('success','Data Pegawai berhasil diperbarui!');
    }

    /**
     * Hapus sumber daya tertentu dari penyimpanan (DELETE)
     */
    public function destroy(Item $item)
    {
        $item->delete();

        return redirect()->route('item.index')
                         ->with('success','Data Pegawai berhasil dihapus!');
    }
}