<?php

namespace App\Http\Controllers;

use App\Models\SaranKritik;
use Illuminate\Http\Request;

class SaranKritikController extends Controller
{
    public function index()
    {
        $saran_kritik = SaranKritik::all();
        return view('admin.kritiksaran.index', compact('saran_kritik'));
    }

    public function create()
    {
        return view('home.krisar');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required',
            'email' => 'required|email',
            'saran' => 'required',
        ]);

        SaranKritik::create([
            'nama_pelanggan' => $request->nama_pelanggan,
            'email' => $request->email,
            'tanggal' => now(),
            'saran' => $request->saran,
        ]);

        return redirect()->route('user.krisar.create')->with('success', 'Saran berhasil dikirim');
    }

    public function show($id)
    {
        $saran_kritik = SaranKritik::findOrFail($id);
        return view('admin.kritiksaran.detail', compact('saran_kritik'));
    }

    public function destroy($id)
    {
        SaranKritik::findOrFail($id)->delete();
        return redirect()->route('admin.krisar')->with('success', 'Saran berhasil dihapus');
    }
}

