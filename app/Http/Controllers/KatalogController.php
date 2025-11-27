<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;


class KatalogController extends Controller
{
    /**
     * Display a listing of menus for katalog
     */
    public function index(Request $request)
    {
        try {
            $query = Menu::with(['gambar']);

            // Search functionality
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('nama_menu', 'like', "%{$search}%")
                      ->orWhere('kategori', 'like', "%{$search}%")
                      ->orWhere('detail_menu', 'like', "%{$search}%");
                });
            }

            // Category filter
            if ($request->filled('category')) {
                $query->where('kategori', $request->category);
            }

            // Price range filter
            if ($request->filled('min_price')) {
                $query->where('harga', '>=', $request->min_price);
            }

            if ($request->filled('max_price')) {
                $query->where('harga', '<=', $request->max_price);
            }

            // Sorting
            $sortBy = $request->get('sort', 'nama_menu');
            $sortOrder = $request->get('order', 'asc');
            
            $allowedSorts = ['nama_menu', 'harga', 'kategori', 'created_at'];
            if (in_array($sortBy, $allowedSorts)) {
                $query->orderBy($sortBy, $sortOrder);
            }

            $menus = $query->paginate(12)->withQueryString();

            // Get categories for filter
            $categories = Menu::distinct()
                            ->whereNotNull('kategori')
                            ->where('kategori', '!=', '')
                            ->pluck('kategori')
                            ->sort();

            // IMPORTANT: Pass 'menus' not 'menu' to match the view
            return view('home.katalog.index', compact('menus', 'categories'));

        } catch (\Exception $e) {
            \Log::error('Katalog Index Error: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'request' => $request->all()
            ]);

            // Return empty collection if error
            $menus = collect([]);  // Use 'menus' not 'menu'
            $categories = collect([]);
            
            return view('home.katalog.index', compact('menus', 'categories'))
                ->with('error', 'Terjadi kesalahan saat memuat katalog menu.');
        }
    }

    /**
     * Display the specified menu detail
     */
    public function show($id)
    {
        try {
            // Validate ID
            if (!is_numeric($id) || $id <= 0) {
                abort(404, 'Menu tidak ditemukan');
            }

            // Find menu with images
            $menu = Menu::with(['gambar'])->find($id);

            // Check if menu exists
            if (!$menu) {
                return view('home.katalog.detail', [
                    'menu' => null,
                    'relatedMenus' => collect([])
                ])->with('error', 'Menu tidak ditemukan');
            }

            // Get related menus (same category, excluding current menu)
            $relatedMenus = collect([]);
            if ($menu->kategori) {
                try {
                    $relatedMenus = Menu::with(['gambar'])
                                      ->where('kategori', $menu->kategori)
                                      ->where('id', '!=', $id)
                                      ->limit(4)
                                      ->get();
                } catch (\Exception $e) {
                    \Log::warning('Failed to load related menus: ' . $e->getMessage());
                    $relatedMenus = collect([]);
                }
            }

            return view('home.katalog.detail', compact('menu', 'relatedMenus'));

        } catch (\Exception $e) {
            \Log::error('Katalog Detail Error: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'menu_id' => $id
            ]);

            // Return 404 for any other error
            abort(404, 'Menu tidak ditemukan');
        }
    }

    /**
     * Get menu categories for API
     */
    public function getCategories()
    {
        try {
            $categories = Menu::distinct()
                            ->whereNotNull('kategori')
                            ->where('kategori', '!=', '')
                            ->pluck('kategori')
                            ->sort()
                            ->values();

            return response()->json([
                'success' => true,
                'data' => $categories
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch categories'
            ], 500);
        }
    }

    /**
     * Search menus for autocomplete
     */
    public function searchMenus(Request $request)
    {
        try {
            $search = $request->get('q', '');
            
            if (strlen($search) < 2) {
                return response()->json(['results' => []]);
            }

            $menus = Menu::where(function($query) use ($search) {
                $query->where('nama_menu', 'like', "%{$search}%")
                      ->orWhere('kategori', 'like', "%{$search}%");
            })
            ->limit(10)
            ->get(['id', 'nama_menu', 'kategori', 'harga']);

            $results = $menus->map(function($menu) {
                return [
                    'id' => $menu->id,
                    'text' => $menu->nama_menu,
                    'category' => $menu->kategori,
                    'price' => 'Rp ' . number_format($menu->harga, 0, ',', '.')
                ];
            });

            return response()->json(['results' => $results]);

        } catch (\Exception $e) {
            return response()->json(['results' => []]);
        }
    }

    /**
     * Get menu price range for filters
     */
    public function getPriceRange()
    {
        try {
            $minPrice = Menu::min('harga') ?? 0;
            $maxPrice = Menu::max('harga') ?? 100000;

            return response()->json([
                'success' => true,
                'data' => [
                    'min' => $minPrice,
                    'max' => $maxPrice
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch price range'
            ], 500);
        }
    }
}