<?php

namespace App\Http\Controllers;
use App\Models\Meja;

use Illuminate\Http\Request;

class MejaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mejas = Meja::all();
        return view('admin.meja.index', compact('mejas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {   
        $request->validate([
            'nomor_meja' => 'required|string|unique:mejas,nomor_meja',
            'kapasitas_meja' => 'required|integer|min:1',
        ]);

        Meja::create([
            'nomor_meja' => $request->nomor_meja,
            'kapasitas_meja' => $request->kapasitas_meja,
        ]);

        return redirect()->route('meja.index')->with('success', 'Meja berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $mejas = Meja::findOrFail($id);
        return response()->json($mejas);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,  $id)
    {
        $request->validate([
            'nomor_meja' => 'required|string|unique:mejas,nomor_meja,' . $id,
            'kapasitas_meja' => 'required|integer|min:1',
        ]);

        $mejas = Meja::findOrFail($id);
        $mejas->update([
            'nomor_meja' => $request->nomor_meja,
            'kapasitas_meja' => $request->kapasitas_meja,
        ]);

        return redirect()->route('meja.index')->with('success', 'Meja berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Meja::findOrFail($id)->delete();
        return redirect()->route('meja.index')->with('success', 'Meja berhasil dihapus.');
    }
}
