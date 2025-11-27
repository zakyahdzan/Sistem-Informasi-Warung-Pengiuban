<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Meja;
use App\Models\Menu;
use App\Models\Reservation;
use App\Models\ProfilUsaha;
use Illuminate\Support\Facades\DB;

class ReservationController extends Controller
{
    public function create()
    {
        // Ambil meja yang tersedia
        $tables = Meja::all();
        
        // Ambil menu yang tersedia (stok 'Tersedia')
        $menus = Menu::available()->get();

        return view('home.booking', compact('tables', 'menus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pemesan' => 'required|string|max:255',
            'no_hp' => 'required|string|max:15',
            'tanggal_reservasi' => 'required|date|after_or_equal:today',
            'meja_id' => 'required|exists:mejas,id',
            'jam_reservasi' => 'required|date_format:H:i',
            'menus' => 'required|array|min:1',
            'menus.*.id' => 'required|exists:menu,id_menu',
            'menus.*.quantity' => 'required|integer|min:1|max:50',
            'total_pembayaran' => 'required|numeric|min:0',
            'catatan' => 'nullable|string|max:500',
        ], [
            'menus.required' => 'Pilih minimal 1 menu',
            'menus.*.id.required' => 'Menu harus dipilih',
            'menus.*.id.exists' => 'Menu tidak valid',
            'menus.*.quantity.required' => 'Jumlah harus diisi',
            'menus.*.quantity.min' => 'Jumlah minimal 1',
            'menus.*.quantity.max' => 'Jumlah maksimal 50 porsi',
        ]);

        DB::beginTransaction();
        try {
            // 1. Cek konflik jadwal
            $conflictCheck = Reservation::where('meja_id', $validated['meja_id'])
                                    ->where('tanggal_reservasi', $validated['tanggal_reservasi'])
                                    ->where('jam_reservasi', $validated['jam_reservasi'])
                                    ->whereIn('status', ['Menunggu', 'Diterima'])
                                    ->exists();

            if ($conflictCheck) {
                return back()->withErrors([
                    'jam_reservasi' => 'Jadwal meja pada jam tersebut sudah dipesan. Silakan pilih jam lain.'
                ])->withInput();
            }

            // 2. Validasi minimal 1 jam dari sekarang untuk hari ini
            $today = now();
            $reservationDateTime = \Carbon\Carbon::createFromFormat('Y-m-d H:i', 
                $validated['tanggal_reservasi'] . ' ' . $validated['jam_reservasi']);

            if ($reservationDateTime->isToday()) {
                $minimumTime = $today->addHour();
                if ($reservationDateTime->lt($minimumTime)) {
                    return back()->withErrors([
                        'jam_reservasi' => 'Untuk reservasi hari ini, minimal 1 jam dari sekarang.'
                    ])->withInput();
                }
            }

            // 3. Cek menu availability
            foreach ($validated['menus'] as $menuItem) {
                if (!empty($menuItem['id']) && !empty($menuItem['quantity'])) {
                    $menu = Menu::where('id_menu', $menuItem['id'])->first();
                    if (!$menu || !$menu->isAvailable()) {
                        return back()->withErrors([
                            'menus' => "Menu tidak tersedia atau sudah habis."
                        ])->withInput();
                    }
                }
            }

            // 4. Hitung jumlah orang dari kapasitas meja
            $meja = Meja::find($validated['meja_id']);
            
            // 5. Simpan reservasi utama
            $reservation = Reservation::create([
                'nama_pemesan' => $validated['nama_pemesan'],
                'no_hp' => $validated['no_hp'],
                'tanggal_reservasi' => $validated['tanggal_reservasi'],
                'jam_reservasi' => $validated['jam_reservasi'],
                'jumlah_orang' => $meja->kapasitas_meja ?? 1,
                'meja_id' => $validated['meja_id'],
                'total_pembayaran' => $validated['total_pembayaran'],
                'catatan' => $validated['catatan'] ?? null,
                'status' => 'Menunggu',
                'status_pembayaran' => 'belum bayar',
            ]);

            // 6. FIXED: Simpan menu ke pivot table dengan kolom 'jumlah'
            $menuData = [];
            foreach ($validated['menus'] as $menuItem) {
                if (!empty($menuItem['id']) && !empty($menuItem['quantity'])) {
                    $menu = Menu::where('id_menu', $menuItem['id'])->first();
                    if ($menu && $menu->isAvailable()) {
                        // FIXED: Gunakan 'jumlah' bukan 'quantity' di pivot
                        $menuData[$menuItem['id']] = [
                            'jumlah' => $menuItem['quantity'], // FIXED: 'jumlah' sesuai database
                            'harga_saat_pesan' => $menu->harga,
                            'created_at' => now(),
                            'updated_at' => now()
                        ];
                    }
                }
            }

            if (!empty($menuData)) {
                $reservation->menus()->attach($menuData);
            } else {
                throw new \Exception('Tidak ada menu yang valid untuk dipesan');
            }

            // Store reservation data in session
            session([
                'reservation' => [
                    'nama_pemesan' => $reservation->nama_pemesan,
                    'no_hp' => $reservation->no_hp,
                    'tanggal_reservasi' => $reservation->tanggal_reservasi,
                    'jam_reservasi' => $reservation->jam_reservasi,
                    'total_pembayaran' => $reservation->total_pembayaran,
                    'meja_info' => $reservation->meja->nomor_meja . ' (Kapasitas ' . $reservation->meja->kapasitas_meja . ' orang)',
                    'kode_invoice' => $reservation->kode_invoice,
                ],
                'reservation_id' => $reservation->id,
                'kode_invoice' => $reservation->kode_invoice
            ]);

            DB::commit();

            return redirect()->route('after_booking')
                        ->with('success', 'Reservasi berhasil dibuat!')
                        ->with('reservation_id', $reservation->id)
                        ->with('kode_invoice', $reservation->kode_invoice);

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Gagal menyimpan reservasi: ' . $e->getMessage()])
                        ->withInput();
        }
    }


    public function show($id)
    {
        $reservation = Reservation::with(['meja', 'menus'])->findOrFail($id);
        
        return view('admin.reservations.show', compact('reservation'));
    }

    // UPDATED: After booking with data
    public function afterBooking()
    {
        // Get profil usaha for display
        $profil = ProfilUsaha::first();
        
        // Check if reservation data exists in session
        if (!session('reservation')) {
            return redirect()->route('reservasi.create')
                           ->with('error', 'Data reservasi tidak ditemukan.');
        }

        return view('home.after_buy', compact('profil'));
    }

    // NEW: Show search form untuk cek reservasi
    public function showSearchForm()
    {
        return view('home.search_reservation');
    }

    // UPDATED: Search reservation by invoice dengan view yang tepat
    public function searchByInvoice(Request $request)
    {
        $validated = $request->validate([
            'kode_invoice' => 'required|string'
        ], [
            'kode_invoice.required' => 'Kode invoice harus diisi'
        ]);

        $reservation = Reservation::with(['meja', 'menus'])
                                ->where('kode_invoice', $validated['kode_invoice'])
                                ->first();

        if (!$reservation) {
            return back()->withErrors(['kode_invoice' => 'Kode invoice tidak ditemukan'])
                        ->withInput();
        }

        // Return view dengan data reservation
        return view('home.search_reservation', compact('reservation'));
    }

    // UPDATED: Upload bukti pembayaran dengan error handling yang lebih baik
    public function uploadBukti(Request $request)
    {
        $validated = $request->validate([
            'kode_invoice' => 'required|string',
            'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg|max:5120', // 5MB
            'catatan_pembayaran' => 'nullable|string|max:500'
        ], [
            'bukti_pembayaran.required' => 'Bukti pembayaran harus diupload',
            'bukti_pembayaran.image' => 'File harus berupa gambar',
            'bukti_pembayaran.mimes' => 'Format yang didukung: JPEG, PNG, JPG',
            'bukti_pembayaran.max' => 'Ukuran file maksimal 5MB'
        ]);

        try {
            // Find reservation by kode_invoice
            $reservation = Reservation::where('kode_invoice', $validated['kode_invoice'])->first();
            
            if (!$reservation) {
                return response()->json([
                    'success' => false,
                    'message' => 'Reservasi dengan kode invoice tersebut tidak ditemukan'
                ], 404);
            }

            // Check if already uploaded
            if ($reservation->bukti_pembayaran) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bukti pembayaran sudah pernah diupload sebelumnya'
                ], 400);
            }

            // Check if reservation is still valid (not expired)
            $createdAt = $reservation->created_at;
            $now = now();
            $hoursDiff = $createdAt->diffInHours($now);
            
            if ($hoursDiff > 24) {
                return response()->json([
                    'success' => false,
                    'message' => 'Reservasi sudah kadaluarsa (lebih dari 24 jam). Silakan buat reservasi baru.'
                ], 400);
            }

            // Upload file
            $file = $request->file('bukti_pembayaran');
            $fileName = 'bukti_' . $reservation->kode_invoice . '_' . time() . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('bukti_pembayaran', $fileName, 'public');

            // Update reservation
            $reservation->update([
                'bukti_pembayaran' => $filePath,
                'status_pembayaran' => 'dp',
                'catatan_pembayaran' => $validated['catatan_pembayaran'] ?? null
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Bukti pembayaran berhasil diupload. Reservasi akan segera dikonfirmasi.',
                'data' => [
                    'file_path' => $filePath,
                    'status' => 'dp'
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal upload bukti pembayaran: ' . $e->getMessage()
            ], 500);
        }
    }

    // UPDATED: Check payment status
    public function checkPaymentStatus(Request $request)
    {
        $validated = $request->validate([
            'kode_invoice' => 'required|string'
        ]);

        $reservation = Reservation::where('kode_invoice', $validated['kode_invoice'])->first();

        if (!$reservation) {
            return response()->json([
                'success' => false,
                'message' => 'Reservasi tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'kode_invoice' => $reservation->kode_invoice,
                'status_pembayaran' => $reservation->status_pembayaran,
                'bukti_pembayaran' => $reservation->bukti_pembayaran ? Storage::url($reservation->bukti_pembayaran) : null,
                'status_reservasi' => $reservation->status,
                'total_pembayaran' => $reservation->total_pembayaran,
                'jumlah_dp' => $reservation->jumlah_dp ?? ($reservation->total_pembayaran * 0.5),
                'nama_pemesan' => $reservation->nama_pemesan,
                'tanggal_reservasi' => $reservation->tanggal_reservasi->format('d F Y'),
                'jam_reservasi' => $reservation->jam_reservasi
            ]
        ]);
    }

    // Helper method for admin notification (implement later)
    private function notifyAdminNewPayment($reservation)
    {
        // TODO: Implement notification to admin
        // Could be via email, WhatsApp API, etc.
        
        // Example structure:
        // - Send email to admin
        // - Send WhatsApp message
        // - Create admin notification in database
    }

    // FIXED: Method untuk time slot blocking yang berfungsi
    public function getAvailableTimeSlots(Request $request)
    {
        $request->validate([
            'meja_id' => 'required|exists:mejas,id',
            'tanggal' => 'required|date'
        ]);

        // All possible time slots
        $allTimeSlots = [
            '10:00', '10:30', '11:00', '11:30',
            '12:00', '12:30', '13:00', '13:30', '14:00', '14:30',
            '15:00', '15:30', '16:00', '16:30', '17:00', '17:30',
            '18:00', '18:30', '19:00', '19:30', '20:00', 
        ];

        // FIXED: Cek booked slots dari database
        $bookedSlots = Reservation::where('meja_id', $request->meja_id)
                                ->where('tanggal_reservasi', $request->tanggal)
                                ->whereIn('status', ['Menunggu', 'Diterima']) // Hanya yang aktif
                                ->pluck('jam_reservasi')
                                ->map(function($time) {
                                    // Format waktu untuk konsistensi
                                    return \Carbon\Carbon::createFromFormat('H:i:s', $time)->format('H:i');
                                })
                                ->toArray();

        // FIXED: Filter untuk hari ini - minimal 1 jam dari sekarang
        $availableSlots = array_diff($allTimeSlots, $bookedSlots);
        
        // Jika tanggal hari ini, filter slot yang sudah lewat
        if (\Carbon\Carbon::parse($request->tanggal)->isToday()) {
            $currentTime = now();
            $availableSlots = array_filter($availableSlots, function($slot) use ($currentTime) {
                $slotTime = \Carbon\Carbon::createFromFormat('H:i', $slot);
                return $slotTime->gt($currentTime->addHour()); // Minimal 1 jam dari sekarang
            });
        }

        return response()->json([
            'success' => true,
            'available_slots' => array_values($availableSlots),
            'booked_slots' => $bookedSlots, // FIXED: Include booked slots info
            'debug' => [
                'meja_id' => $request->meja_id,
                'tanggal' => $request->tanggal,
                'total_booked' => count($bookedSlots),
                'total_available' => count($availableSlots)
            ]
        ]);
    }

    // Method untuk update status
    public function updateStatus(Request $request, $id)
    {
        $reservation = Reservation::findOrFail($id);
        
        $validated = $request->validate([
            'status' => 'required|in:Menunggu,Diterima,Ditolak'
        ]);
        
        $reservation->update(['status' => $validated['status']]);
        
        return back()->with('success', 'Status reservasi berhasil diupdate');
    }

    // Admin dashboard
    public function index()
    {
        $reservations = Reservation::with(['meja', 'menus'])
                                 ->orderBy('tanggal_reservasi', 'desc')
                                 ->orderBy('jam_reservasi', 'asc')
                                 ->paginate(10);
        
        return view('admin.reservations.index', compact('reservations'));
    }
}