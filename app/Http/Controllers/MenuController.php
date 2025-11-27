<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\GambarMenu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    public function index()
    {
        $menu = Menu::all();
        return view('admin.makanan.index', compact('menu'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_menu' => 'required|string',
            'detail_menu' => 'required|string',
            'kategori' => 'required|string',
            'stok' => 'required|in:Tersedia,Habis',
            'harga' => 'required|numeric'
        ]);

        Menu::create([
            'nama_menu' => $request->nama_menu,
            'detail_menu' => $request->detail_menu,
            'kategori' => $request->kategori,
            'stok' => $request->stok,
            'harga' => $request->harga,
        ]);

        return redirect()->route('admin.makanan.index')->with('message', 'Menu berhasil ditambahkan.');
    }

    public function show($id)
    {
        $menu = Menu::with('gambar')->findOrFail($id);
        return response()->json($menu);
    }
    
    public function edit($id)
    {
        $menu = Menu::findOrFail($id);
        return view('admin.makanan.edit', compact('menu'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_menu' => 'required|string',
            'detail_menu' => 'required|string',
            'kategori' => 'required|string',
            'stok' => 'required|in:Tersedia,Habis',
            'harga' => 'required|numeric'
        ]);

        $menu = Menu::findOrFail($id);
        $menu->update($validated);
    
        return redirect()->route('admin.makanan.index')->with('success', 'Menu berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);

        $menu->delete();

        return redirect()->route('admin.makanan.index')->with('success', 'Menu berhasil dihapus!');
    }
}
