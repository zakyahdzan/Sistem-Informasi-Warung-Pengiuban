<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas;
use App\Models\GambarFasilitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FasilitasController extends Controller
{
    public function index()
    {
        $fasilitas = Fasilitas::all();
        return view('admin.fasilitas.index', compact('fasilitas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_fasilitas' => 'required|string|max:255',
            'deskripsi' => 'required|string',
        ]);

        Fasilitas::create([
            'nama_fasilitas' => $request->nama_fasilitas,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->back()->with('message', 'Fasilitas berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $fasilitas = Fasilitas::findOrFail($id);
        return view('admin.fasilitas.edit', compact('fasilitas'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_fasilitas' => 'required|string|max:255',
            'deskripsi' => 'required|string',
        ]);

        $fasilitas = Fasilitas::findOrFail($id);
        $fasilitas->update([
            'nama_fasilitas' => $request->nama_fasilitas,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('fasilitas.edit',  $fasilitas->id)->with('message', 'Fasilitas berhasil diperbarui!');
    }
    public function destroy($id)
    {
        $fasilitas = Fasilitas::findOrFail($id);
        $fasilitas->delete();

        return redirect()->back()->with('message', 'Fasilitas berhasil dihapus!');
    }

    // Metode untuk menampilkan gambar terkait fasilitas
    public function gambar($id)
    {
        $fasilitas = Fasilitas::with('gambar')->findOrFail($id); // Ambil fasilitas beserta gambar-gambarnya

        return view('admin.fasilitas.gambar', compact('fasilitas'));
    }


    // Fungsi untuk menambah gambar fasilitas
    public function storeImage(Request $request, $fasilitasId)
    {
        // Validasi file gambar yang di-upload
        $request->validate([
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Menyimpan gambar di storage
        $path = $request->file('gambar')->store('gambar_fasilitas', 'public');

        // Simpan gambar ke database
        GambarFasilitas::create([
            'gambar' => $path,
            'fasilitas_id' => $fasilitasId,
        ]);

        return redirect()->route('fasilitas.gambar', ['id' => $fasilitasId])->with('message', 'Gambar fasilitas berhasil ditambahkan!');
    }

    // Fungsi untuk menghapus gambar fasilitas
    public function destroyImage($id)
    {
        $gambar = GambarFasilitas::findOrFail($id);
        $fasilitasId = $gambar->fasilitas_id;

        // Menghapus gambar dari storage
        if (Storage::exists('public/' . $gambar->gambar)) {
            Storage::delete('public/' . $gambar->gambar);
        }

        // Hapus gambar dari database
        $gambar->delete();

        return redirect()->route('fasilitas.gambar', ['id' => $fasilitasId])->with('message', 'Gambar fasilitas berhasil dihapus!');
    }
}
