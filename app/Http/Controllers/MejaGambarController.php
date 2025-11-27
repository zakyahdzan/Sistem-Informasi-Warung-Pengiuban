<?php

namespace App\Http\Controllers;

use App\Models\Meja;
use App\Models\GambarMeja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MejaGambarController extends Controller
{
    public function index($id_meja)
    {
        $meja = Meja::findOrFail($id_meja);
        $gambar = GambarMeja::where('meja_id', $id_meja)->get();

        return view('admin.meja.gambar', compact('meja', 'gambar'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'gambar' => 'required|image|max:2048',
            'meja_id' => 'required|exists:mejas,id',
        ]);

        $path = $request->file('gambar')->store('gambar-meja', 'public');

        GambarMeja::create([
            'meja_id' => $request->meja_id,
            'gambar' => $path,
        ]);

        return redirect()->back()->with('success', 'Gambar berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        $gambar = GambarMeja::findOrFail($id);
        Storage::disk('public')->delete($gambar->gambar);
        $gambar->delete();

        return redirect()->back()->with('success', 'Gambar berhasil dihapus.');
    }
}
