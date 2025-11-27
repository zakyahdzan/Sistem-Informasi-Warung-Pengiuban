<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\Menu;
use App\Models\Meja;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        try {
            // Get current date for calculations
            $today = Carbon::today();
            $thisMonth = Carbon::now()->startOfMonth();
            $thisYear = Carbon::now()->startOfYear();

            // ===== BASIC STATISTICS =====
            $stats = [
                // Revenue Statistics
                'revenue_today' => $this->getRevenueToday(),
                'revenue_month' => $this->getRevenueThisMonth(),
                'revenue_year' => $this->getRevenueThisYear(),
                'revenue_yesterday' => $this->getRevenueYesterday(),
                'revenue_last_month' => $this->getRevenueLastMonth(),
                
                // Transaction Statistics
                'transactions_today' => $this->getTransactionsToday(),
                'transactions_month' => $this->getTransactionsThisMonth(),
                'transactions_year' => $this->getTransactionsThisYear(),
                'transactions_yesterday' => $this->getTransactionsYesterday(),
                'transactions_last_month' => $this->getTransactionsLastMonth(),
                
                // Reservation Statistics
                'total_reservations' => Reservation::count(),
                'pending_reservations' => Reservation::where('status', 'Menunggu')->count(),
                'confirmed_reservations' => Reservation::where('status', 'Diterima')->count(),
                'rejected_reservations' => Reservation::where('status', 'Ditolak')->count(),
                
                // Payment Statistics
                'pending_payments' => Reservation::where('status_pembayaran', 'belum bayar')->count(),
                'dp_payments' => Reservation::where('status_pembayaran', 'dp')->count(),
                'full_payments' => Reservation::where('status_pembayaran', 'lunas')->count(),
                
                // Today's Reservations
                'reservations_today' => Reservation::whereDate('tanggal_reservasi', $today)->count(),
                'reservations_tomorrow' => Reservation::whereDate('tanggal_reservasi', $today->copy()->addDay())->count(),
                'reservations_this_week' => Reservation::whereBetween('tanggal_reservasi', [
                    Carbon::now()->startOfWeek(),
                    Carbon::now()->endOfWeek()
                ])->count(),
            ];

            // ===== CHART DATA =====
            $chartData = [
                'monthly_revenue' => $this->getMonthlyRevenueData(),
                'daily_revenue' => $this->getDailyRevenueData(),
                'reservation_status' => $this->getReservationStatusData(),
                'payment_status' => $this->getPaymentStatusData(),
            ];

            // ===== RECENT DATA =====
            $recentData = [
                'recent_reservations' => $this->getRecentReservations(),
                'upcoming_reservations' => $this->getUpcomingReservations(),
                'pending_verifications' => $this->getPendingVerifications(),
            ];

            // ===== GROWTH CALCULATIONS =====
            $growth = [
                'revenue_growth' => $this->calculateRevenueGrowth(),
                'transaction_growth' => $this->calculateTransactionGrowth(),
                'reservation_growth' => $this->calculateReservationGrowth(),
            ];

            // ===== TOP PERFORMERS =====
            $topPerformers = [
                'top_tables' => $this->getTopTables(),
                'top_menus' => $this->getTopMenus(),
                'busiest_times' => $this->getBusiestTimes(),
            ];

            return view('admin.index', compact('stats', 'chartData', 'recentData', 'growth', 'topPerformers'));

        } catch (\Exception $e) {
            // Log error for debugging
            \Log::error('Dashboard Error: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);

            // Return dashboard with default values if error occurs
            return $this->getDashboardWithDefaults();
        }
    }

    /**
     * Return dashboard with safe default values
     */
    private function getDashboardWithDefaults()
    {
        $stats = [
            'revenue_today' => 0,
            'revenue_month' => 0,
            'revenue_year' => 0,
            'revenue_yesterday' => 0,
            'revenue_last_month' => 0,
            'transactions_today' => 0,
            'transactions_month' => 0,
            'transactions_year' => 0,
            'transactions_yesterday' => 0,
            'transactions_last_month' => 0,
            'total_reservations' => 0,
            'pending_reservations' => 0,
            'confirmed_reservations' => 0,
            'rejected_reservations' => 0,
            'pending_payments' => 0,
            'dp_payments' => 0,
            'full_payments' => 0,
            'reservations_today' => 0,
            'reservations_tomorrow' => 0,
            'reservations_this_week' => 0,
        ];

        $chartData = [
            'monthly_revenue' => [],
            'daily_revenue' => [],
            'reservation_status' => [],
            'payment_status' => [],
        ];

        $recentData = [
            'recent_reservations' => collect([]),
            'upcoming_reservations' => collect([]),
            'pending_verifications' => collect([]),
        ];

        $growth = [
            'revenue_growth' => 0,
            'transaction_growth' => 0,
            'reservation_growth' => 0,
        ];

        $topPerformers = [
            'top_tables' => collect([]),
            'top_menus' => collect([]),
            'busiest_times' => collect([]),
        ];

        return view('admin.index', compact('stats', 'chartData', 'recentData', 'growth', 'topPerformers'));
    }

    // ===== REVENUE METHODS =====
    private function getRevenueToday()
    {
        try {
            return Reservation::whereDate('created_at', Carbon::today())
                             ->where('status_pembayaran', '!=', 'belum bayar')
                             ->sum('total_pembayaran') ?? 0;
        } catch (\Exception $e) {
            return 0;
        }
    }

    private function getRevenueThisMonth()
    {
        try {
            return Reservation::whereMonth('created_at', Carbon::now()->month)
                             ->whereYear('created_at', Carbon::now()->year)
                             ->where('status_pembayaran', '!=', 'belum bayar')
                             ->sum('total_pembayaran') ?? 0;
        } catch (\Exception $e) {
            return 0;
        }
    }

    private function getRevenueThisYear()
    {
        try {
            return Reservation::whereYear('created_at', Carbon::now()->year)
                             ->where('status_pembayaran', '!=', 'belum bayar')
                             ->sum('total_pembayaran') ?? 0;
        } catch (\Exception $e) {
            return 0;
        }
    }

    private function getRevenueYesterday()
    {
        try {
            return Reservation::whereDate('created_at', Carbon::yesterday())
                             ->where('status_pembayaran', '!=', 'belum bayar')
                             ->sum('total_pembayaran') ?? 0;
        } catch (\Exception $e) {
            return 0;
        }
    }

    private function getRevenueLastMonth()
    {
        try {
            return Reservation::whereMonth('created_at', Carbon::now()->subMonth()->month)
                             ->whereYear('created_at', Carbon::now()->subMonth()->year)
                             ->where('status_pembayaran', '!=', 'belum bayar')
                             ->sum('total_pembayaran') ?? 0;
        } catch (\Exception $e) {
            return 0;
        }
    }

    // ===== TRANSACTION METHODS =====
    private function getTransactionsToday()
    {
        try {
            return Reservation::whereDate('created_at', Carbon::today())->count();
        } catch (\Exception $e) {
            return 0;
        }
    }

    private function getTransactionsThisMonth()
    {
        try {
            return Reservation::whereMonth('created_at', Carbon::now()->month)
                             ->whereYear('created_at', Carbon::now()->year)
                             ->count();
        } catch (\Exception $e) {
            return 0;
        }
    }

    private function getTransactionsThisYear()
    {
        try {
            return Reservation::whereYear('created_at', Carbon::now()->year)->count();
        } catch (\Exception $e) {
            return 0;
        }
    }

    private function getTransactionsYesterday()
    {
        try {
            return Reservation::whereDate('created_at', Carbon::yesterday())->count();
        } catch (\Exception $e) {
            return 0;
        }
    }

    private function getTransactionsLastMonth()
    {
        try {
            return Reservation::whereMonth('created_at', Carbon::now()->subMonth()->month)
                             ->whereYear('created_at', Carbon::now()->subMonth()->year)
                             ->count();
        } catch (\Exception $e) {
            return 0;
        }
    }

    // ===== CHART DATA METHODS =====
    private function getMonthlyRevenueData()
    {
        try {
            $monthlyData = [];
            
            for ($i = 1; $i <= 12; $i++) {
                $revenue = Reservation::whereMonth('created_at', $i)
                                     ->whereYear('created_at', Carbon::now()->year)
                                     ->where('status_pembayaran', '!=', 'belum bayar')
                                     ->sum('total_pembayaran') ?? 0;
                
                $monthlyData[] = [
                    'month' => Carbon::create()->month($i)->format('M'),
                    'revenue' => $revenue
                ];
            }
            
            return $monthlyData;
        } catch (\Exception $e) {
            return [];
        }
    }

    private function getDailyRevenueData()
    {
        try {
            $dailyData = [];
            
            for ($i = 6; $i >= 0; $i--) {
                $date = Carbon::now()->subDays($i);
                $revenue = Reservation::whereDate('created_at', $date)
                                     ->where('status_pembayaran', '!=', 'belum bayar')
                                     ->sum('total_pembayaran') ?? 0;
                
                $dailyData[] = [
                    'date' => $date->format('M d'),
                    'revenue' => $revenue
                ];
            }
            
            return $dailyData;
        } catch (\Exception $e) {
            return [];
        }
    }

    private function getReservationStatusData()
    {
        try {
            return [
                ['name' => 'Menunggu', 'value' => Reservation::where('status', 'Menunggu')->count(), 'color' => '#ffc107'],
                ['name' => 'Diterima', 'value' => Reservation::where('status', 'Diterima')->count(), 'color' => '#28a745'],
                ['name' => 'Ditolak', 'value' => Reservation::where('status', 'Ditolak')->count(), 'color' => '#dc3545'],
            ];
        } catch (\Exception $e) {
            return [];
        }
    }

    private function getPaymentStatusData()
    {
        try {
            return [
                ['name' => 'Belum Bayar', 'value' => Reservation::where('status_pembayaran', 'belum bayar')->count(), 'color' => '#dc3545'],
                ['name' => 'DP', 'value' => Reservation::where('status_pembayaran', 'dp')->count(), 'color' => '#17a2b8'],
                ['name' => 'Lunas', 'value' => Reservation::where('status_pembayaran', 'lunas')->count(), 'color' => '#28a745'],
            ];
        } catch (\Exception $e) {
            return [];
        }
    }

    // ===== RECENT DATA METHODS =====
    private function getRecentReservations()
    {
        try {
            return Reservation::with(['meja'])
                             ->orderBy('created_at', 'desc')
                             ->limit(5)
                             ->get();
        } catch (\Exception $e) {
            return collect([]);
        }
    }

    private function getUpcomingReservations()
    {
        try {
            return Reservation::with(['meja'])
                             ->where('tanggal_reservasi', '>=', Carbon::today())
                             ->where('status', 'Diterima')
                             ->orderBy('tanggal_reservasi', 'asc')
                             ->orderBy('jam_reservasi', 'asc')
                             ->limit(5)
                             ->get();
        } catch (\Exception $e) {
            return collect([]);
        }
    }

    private function getPendingVerifications()
    {
        try {
            return Reservation::where('status_pembayaran', 'belum bayar')
                             ->whereNotNull('bukti_pembayaran')
                             ->orderBy('updated_at', 'desc')
                             ->limit(5)
                             ->get();
        } catch (\Exception $e) {
            return collect([]);
        }
    }

    // ===== GROWTH CALCULATION METHODS =====
    private function calculateRevenueGrowth()
    {
        try {
            $thisMonth = $this->getRevenueThisMonth();
            $lastMonth = $this->getRevenueLastMonth();
            
            if ($lastMonth == 0) return $thisMonth > 0 ? 100 : 0;
            
            return round((($thisMonth - $lastMonth) / $lastMonth) * 100, 2);
        } catch (\Exception $e) {
            return 0;
        }
    }

    private function calculateTransactionGrowth()
    {
        try {
            $thisMonth = $this->getTransactionsThisMonth();
            $lastMonth = $this->getTransactionsLastMonth();
            
            if ($lastMonth == 0) return $thisMonth > 0 ? 100 : 0;
            
            return round((($thisMonth - $lastMonth) / $lastMonth) * 100, 2);
        } catch (\Exception $e) {
            return 0;
        }
    }

    private function calculateReservationGrowth()
    {
        try {
            $today = $this->getTransactionsToday();
            $yesterday = $this->getTransactionsYesterday();
            
            if ($yesterday == 0) return $today > 0 ? 100 : 0;
            
            return round((($today - $yesterday) / $yesterday) * 100, 2);
        } catch (\Exception $e) {
            return 0;
        }
    }

    // ===== TOP PERFORMERS METHODS =====
    private function getTopTables()
    {
        try {
            return Reservation::select('meja_id', DB::raw('count(*) as total_reservations'))
                             ->whereMonth('created_at', Carbon::now()->month)
                             ->with('meja')
                             ->groupBy('meja_id')
                             ->orderBy('total_reservations', 'desc')
                             ->limit(5)
                             ->get();
        } catch (\Exception $e) {
            return collect([]);
        }
    }

    private function getTopMenus()
    {
        try {
            // Check if menu_reservation table exists
            if (!DB::getSchemaBuilder()->hasTable('menu_reservation')) {
                return collect([]);
            }

            return DB::table('menu_reservation')
                    ->select('menu_id', DB::raw('sum(jumlah) as total_ordered'))
                    ->whereExists(function($query) {
                        $query->select(DB::raw(1))
                              ->from('reservations')
                              ->whereRaw('reservations.id = menu_reservation.reservation_id')
                              ->whereMonth('created_at', Carbon::now()->month);
                    })
                    ->groupBy('menu_id')
                    ->orderBy('total_ordered', 'desc')
                    ->limit(5)
                    ->get()
                    ->map(function($item) {
                        $item->menu = Menu::find($item->menu_id);
                        return $item;
                    });
        } catch (\Exception $e) {
            return collect([]);
        }
    }

    private function getBusiestTimes()
    {
        try {
            return Reservation::select('jam_reservasi', DB::raw('count(*) as total'))
                             ->whereMonth('created_at', Carbon::now()->month)
                             ->groupBy('jam_reservasi')
                             ->orderBy('total', 'desc')
                             ->limit(5)
                             ->get();
        } catch (\Exception $e) {
            return collect([]);
        }
    }

    // ===== API ENDPOINTS FOR REAL-TIME UPDATES =====
    public function getDashboardStats(Request $request)
    {
        try {
            $stats = [
                'revenue_today' => $this->getRevenueToday(),
                'revenue_month' => $this->getRevenueThisMonth(),
                'transactions_today' => $this->getTransactionsToday(),
                'transactions_month' => $this->getTransactionsThisMonth(),
                'pending_reservations' => Reservation::where('status', 'Menunggu')->count(),
                'pending_payments' => Reservation::where('status_pembayaran', 'belum bayar')->count(),
            ];

            return response()->json([
                'success' => true,
                'data' => $stats
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch stats'
            ], 500);
        }
    }

    public function getChartData(Request $request)
    {
        try {
            $type = $request->get('type', 'monthly');
            
            $data = [];
            switch ($type) {
                case 'monthly':
                    $data = $this->getMonthlyRevenueData();
                    break;
                case 'daily':
                    $data = $this->getDailyRevenueData();
                    break;
                case 'status':
                    $data = $this->getReservationStatusData();
                    break;
                case 'payment':
                    $data = $this->getPaymentStatusData();
                    break;
            }

            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch chart data'
            ], 500);
        }
    }
}