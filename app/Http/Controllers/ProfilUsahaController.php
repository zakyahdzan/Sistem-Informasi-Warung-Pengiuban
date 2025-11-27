<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProfilUsaha;
use Illuminate\Support\Facades\Storage;

class ProfilUsahaController extends Controller
{
    public function index()
    {
        $profil = ProfilUsaha::first(); // Ambil profil usaha pertama
        return view('admin.profil_usaha.index', compact('profil'));
    }

    public function edit()
    {
        $profil = ProfilUsaha::first(); // Ambil data pertama (jika hanya ada satu profil)
        return view('admin.profil_usaha.edit', compact('profil'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'nama_usaha' => 'required',
            'deskripsi' => 'required',
            'alamat' => 'required',
            'nomor_telepon' => 'required|numeric',
            'email' => 'nullable|email',
            'instagram' => 'nullable|string',
            'facebook' => 'nullable|string',
            'tiktok' => 'nullable|string',   
            'jambuka' => 'nullable|string',   
            'maps_link' => 'nullable|string',
            'foto_usaha_1' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'foto_usaha_2' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'foto_usaha_3' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Ambil data profil pertama, atau buat baru jika belum ada
        $profil = ProfilUsaha::firstOrNew([]);

        // Simpan data kecuali gambar
        $profil->fill($request->except(['foto_usaha_1', 'foto_usaha_2', 'foto_usaha_3']));

        // Upload dan simpan nama file tetap (dengan timestamp)
        foreach (['foto_usaha_1', 'foto_usaha_2', 'foto_usaha_3'] as $field) {
            if ($request->hasFile($field)) {
                if ($profil->$field) {
                    Storage::disk('public')->delete($profil->$field);
                }

                $file = $request->file($field);
                $filename = $field . '_' . time() . '.' . $file->getClientOriginalExtension();
                $profil->$field = $file->storeAs('profil_usaha', $filename, 'public');
            }
        }

        $profil->save();

        return redirect()->back()->with('success', 'Profil usaha berhasil diperbarui.');
    }
}
