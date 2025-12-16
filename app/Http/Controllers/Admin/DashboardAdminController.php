<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardAdminController extends Controller
{
    public function index(Request $request)
    {
        // Total produk, kategori, dan user
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalUsers = User::where('role', 'user')->count();

        // Produk habis stok
        $outOfStockProducts = Product::where('stock', '<=', 0)->get();

        // Tipe grafik: 'day' atau 'month'
        $type = $request->get('type', 'month');

        // Filter bulan default: bulan ini
        $month = $request->get('month', date('Y-m'));

        if ($type == 'day') {
            [$year, $monthNum] = explode('-', $month);
            $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $monthNum, $year);

            // Ambil transaksi selesai per hari
            $salesDataRaw = Transaction::whereYear('created_at', $year)
                ->whereMonth('created_at', $monthNum)
                ->where('status', 'selesai')
                ->selectRaw('DAY(created_at) as day, SUM(total_price) as total')
                ->groupBy('day')
                ->orderBy('day')
                ->pluck('total', 'day');

            // Lengkapi semua hari dengan default 0
            $salesData = [];
            for ($day = 1; $day <= $daysInMonth; $day++) {
                $salesData[$day] = isset($salesDataRaw[$day]) ? (float)$salesDataRaw[$day] : 0;
            }

        } else {
            $year = date('Y');

            // Ambil transaksi selesai per bulan
            $salesDataRaw = Transaction::whereYear('created_at', $year)
                ->where('status', 'selesai')
                ->selectRaw('MONTH(created_at) as month, SUM(total_price) as total')
                ->groupBy('month')
                ->orderBy('month')
                ->pluck('total', 'month');

            // Lengkapi 12 bulan dengan default 0
            $salesData = [];
            for ($m = 1; $m <= 12; $m++) {
                $salesData[$m] = isset($salesDataRaw[$m]) ? (float)$salesDataRaw[$m] : 0;
            }
        }

        // Kirim semua data ke view
        return view('admin.dashboard', compact(
            'totalProducts',
            'totalCategories',
            'totalUsers',
            'salesData',
            'type',
            'month',
            'outOfStockProducts' // <-- kirim ke view
        ));
    }
}
