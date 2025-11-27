<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\Menu;
use App\Models\Meja;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminReservationController extends Controller
{
    /**
     * Display a listing of reservations with advanced filtering
     */
    public function index(Request $request)
    {
        $query = Reservation::with(['meja', 'menus']);

        // Advanced Filtering
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('status_pembayaran')) {
            $query->where('status_pembayaran', $request->status_pembayaran);
        }

        if ($request->filled('tanggal_dari') && $request->filled('tanggal_sampai')) {
            $query->whereBetween('tanggal_reservasi', [
                $request->tanggal_dari,
                $request->tanggal_sampai
            ]);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_pemesan', 'like', "%{$search}%")
                  ->orWhere('kode_invoice', 'like', "%{$search}%")
                  ->orWhere('no_hp', 'like', "%{$search}%");
            });
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $reservations = $query->paginate(15)->withQueryString();

        // Statistics for dashboard
        $stats = [
            'total_reservations' => Reservation::count(),
            'pending_reservations' => Reservation::where('status', 'Menunggu')->count(),
            'confirmed_reservations' => Reservation::where('status', 'Diterima')->count(),
            'pending_payments' => Reservation::where('status_pembayaran', 'belum bayar')->count(),
            'total_revenue_today' => Reservation::whereDate('created_at', today())
                                              ->where('status_pembayaran', '!=', 'belum bayar')
                                              ->sum('total_pembayaran'),
            'reservations_today' => Reservation::whereDate('tanggal_reservasi', today())->count(),
        ];

        return view('admin.reservations.index', compact('reservations', 'stats'));
    }

    /**
     * Show the specified reservation with full details
     */
    public function show($id)
    {
        $reservation = Reservation::with(['meja', 'menus'])->findOrFail($id);
        
        return view('admin.reservations.show', compact('reservation'));
    }

    /**
     * Update reservation status - AJAX Response
     */
    public function updateStatus(Request $request, $id)
    {
        try {
            $request->validate([
                'status' => 'required|in:Menunggu,Diterima,Ditolak'
            ]);

            $reservation = Reservation::findOrFail($id);
            
            $oldStatus = $reservation->status;
            $reservation->update(['status' => $request->status]);

            // Return JSON response for AJAX
            return response()->json([
                'success' => true,
                'message' => 'Status reservasi berhasil diperbarui dari ' . $oldStatus . ' ke ' . $request->status,
                'data' => [
                    'id' => $reservation->id,
                    'old_status' => $oldStatus,
                    'new_status' => $request->status,
                    'updated_at' => $reservation->updated_at->format('d/m/Y H:i')
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengubah status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Verify payment and update payment status
     */
    public function verifyPayment(Request $request, $id)
    {
        try {
            $request->validate([
                'status_pembayaran' => 'required|in:belum bayar,dp,lunas',
                'catatan_admin' => 'nullable|string|max:500',
                'jumlah_dp_verified' => 'nullable|numeric|min:0'
            ]);

            $reservation = Reservation::findOrFail($id);
            
            $updateData = [
                'status_pembayaran' => $request->status_pembayaran,
                'catatan_admin' => $request->catatan_admin,
                'verified_at' => now(),
                'verified_by' => auth()->id() ?? 1 // fallback jika tidak ada auth
            ];

            if ($request->filled('jumlah_dp_verified')) {
                $updateData['jumlah_dp'] = $request->jumlah_dp_verified;
            }

            $reservation->update($updateData);

            // Auto-confirm reservation if payment verified
            if ($request->status_pembayaran === 'dp' && $reservation->status === 'Menunggu') {
                $reservation->update(['status' => 'Diterima']);
            }

            return back()->with('success', 'Status pembayaran berhasil diverifikasi');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal verifikasi pembayaran: ' . $e->getMessage()]);
        }
    }

    /**
     * Update reservation details
     */
    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'tanggal_reservasi' => 'required|date',
                'jam_reservasi' => 'required',
                'jumlah_orang' => 'required|integer|min:1',
                'meja_id' => 'required|exists:mejas,id',
                'catatan_admin' => 'nullable|string|max:500'
            ]);

            $reservation = Reservation::findOrFail($id);
            
            $reservation->update([
                'tanggal_reservasi' => $request->tanggal_reservasi,
                'jam_reservasi' => $request->jam_reservasi,
                'jumlah_orang' => $request->jumlah_orang,
                'meja_id' => $request->meja_id,
                'catatan_admin' => $request->catatan_admin,
            ]);

            return back()->with('success', 'Data reservasi berhasil diperbarui');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal mengupdate reservasi: ' . $e->getMessage()]);
        }
    }

    /**
     * Delete reservation
     */
    public function destroy($id)
    {
        try {
            $reservation = Reservation::findOrFail($id);
            
            // Delete payment proof file if exists
            if ($reservation->bukti_pembayaran) {
                Storage::disk('public')->delete($reservation->bukti_pembayaran);
            }
            
            $reservation->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Reservasi berhasil dihapus'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus reservasi: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk actions for multiple reservations
     */
    public function bulkAction(Request $request)
    {
        try {
            $request->validate([
                'action' => 'required|in:confirm,reject,delete',
                'reservation_ids' => 'required|array',
                'reservation_ids.*' => 'exists:reservations,id'
            ]);

            $reservations = Reservation::whereIn('id', $request->reservation_ids);

            switch ($request->action) {
                case 'confirm':
                    $reservations->update(['status' => 'Diterima']);
                    $message = count($request->reservation_ids) . ' reservasi berhasil dikonfirmasi';
                    break;
                case 'reject':
                    $reservations->update(['status' => 'Ditolak']);
                    $message = count($request->reservation_ids) . ' reservasi berhasil ditolak';
                    break;
                case 'delete':
                    // Delete payment proof files
                    $reservationData = $reservations->get();
                    foreach ($reservationData as $reservation) {
                        if ($reservation->bukti_pembayaran) {
                            Storage::disk('public')->delete($reservation->bukti_pembayaran);
                        }
                    }
                    $reservations->delete();
                    $message = count($request->reservation_ids) . ' reservasi berhasil dihapus';
                    break;
            }

            return response()->json([
                'success' => true,
                'message' => $message
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal melakukan bulk action: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get reservation status for real-time updates
     */
    public function getReservationStatus($id)
    {
        try {
            $reservation = Reservation::findOrFail($id);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $reservation->id,
                    'status' => $reservation->status,
                    'status_pembayaran' => $reservation->status_pembayaran,
                    'updated_at' => $reservation->updated_at->format('d/m/Y H:i')
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Reservasi tidak ditemukan'
            ], 404);
        }
    }

    /**
     * Real-time notifications for new reservations
     */
    public function getNewReservations()
    {
        try {
            $newReservations = Reservation::where('created_at', '>', now()->subMinutes(5))
                                        ->with(['meja'])
                                        ->orderBy('created_at', 'desc')
                                        ->get();

            return response()->json([
                'success' => true,
                'count' => $newReservations->count(),
                'data' => $newReservations
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data reservasi baru'
            ], 500);
        }
    }

    /**
     * Print invoice
     */
    public function printInvoice($id)
    {
        $reservation = Reservation::with(['meja', 'menus'])->findOrFail($id);
        
        return view('admin.reservations.print', compact('reservation'));
    }

    /**
     * Show payment proof image
     */
    public function showPaymentProof($id)
    {
        $reservation = Reservation::findOrFail($id);
        
        if (!$reservation->bukti_pembayaran) {
            abort(404, 'Bukti pembayaran tidak ditemukan');
        }

        return view('admin.reservations.payment_proof', compact('reservation'));
    }
}