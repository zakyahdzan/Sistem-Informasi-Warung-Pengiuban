<?php

namespace App\Http\Controllers;

use App\Models\ProfilUsaha;
use App\Models\Menu;
use App\Models\Fasilitas;
use Illuminate\Http\Request;

class LandingPageController extends Controller
{
    public function index()
    {
        $profil = ProfilUsaha::first();
        $menus = Menu::with('gambar')->get();
        $fasilitas = Fasilitas::with('gambar')->get();

        return view('home.index', compact('profil', 'menus', 'fasilitas'));
    }
}
