<?php

namespace App\Http\Controllers;

use App\Models\itemPengeluaranBarang;
use App\Models\PengeluaranBarang;
use App\Models\User;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;

use function Pest\Laravel\get;

class DashboardController extends Controller
{
    public function index()
    {
        $bulanIni = Carbon::now()->month;
        $tahunIni = Carbon::now()->year;

        //dd($bulanIni, $tahunIni);

        $totalUsers = User::count();
        $totalProduct = Product::count();

        $totalOrder = PengeluaranBarang::whereMonth('created_at', $bulanIni)
            ->whereYear('created_at', $tahunIni)
            ->count();
        $totalPendapatan = PengeluaranBarang::whereMonth('created_at', $bulanIni)
            ->whereYear('created_at', $tahunIni)
            ->sum('total_harga');
        $totalPendapatan = "Rp. " . number_format($totalPendapatan);

        $latestOrder = PengeluaranBarang::latest()->take(5)->get()->map(function ($item) {
            $item->tanggal_transaksi = Carbon::parse($item->created_at)->locale('id')->translatedFormat('l, d F Y');
            return $item;
        });
        $productTerlaris = itemPengeluaranBarang::select('nama_product')
            ->selectRaw('SUM(qty) as total_terjual')
            ->whereMonth('created_at', $bulanIni)
            ->whereYear('created_at', $tahunIni)
            ->groupBy('nama_product')
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->get();

       // dd($productTerlaris);

        return view('dashboard.index', compact('totalUsers', 'totalProduct', 'totalOrder', 'totalPendapatan', 'latestOrder', 'productTerlaris'));
    }
}
