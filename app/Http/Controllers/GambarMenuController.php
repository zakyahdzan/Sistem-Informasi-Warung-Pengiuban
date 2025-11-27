<?php

namespace App\Http\Controllers;

use App\Models\GambarMenu;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GambarMenuController extends Controller
{
    public function index($id)
    {
        $menu = Menu::findOrFail($id);
        $gambar = GambarMenu::where('id_menu', $id)->get();
        return view('admin.makanan.gambar', compact('menu', 'gambar'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_menu' => 'required|exists:menu,id_menu',
            'gambar' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $path = $request->file('gambar')->store('gambar_menu', 'public');

        GambarMenu::create([
            'id_menu' => $request->id_menu,
            'gambar' => $path
        ]);

        return redirect()->back()->with('success', 'Gambar berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        $gambar = GambarMenu::findOrFail($id);
        Storage::disk('public')->delete($gambar->gambar);
        $gambar->delete();

        return back()->with('success', 'Gambar berhasil dihapus.');
    }
}
