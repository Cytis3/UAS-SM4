<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Menu;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPelanggan = Pelanggan::count();
        $totalMenu = Menu::count();
        $totalTransaksi = Transaksi::count();

        // Mengambil 5 transaksi terbaru
        $transaksiTerbaru = Transaksi::with(['pelanggan', 'menu'])
            ->latest()
            ->take(5)
            ->get();

        // Statistik pelanggan berdasarkan jumlah transaksi
        $statistikPelanggan = Pelanggan::withCount('transaksis')
            ->orderByDesc('transaksis_count')
            ->get();

        return view('dashboard', compact(
            'totalPelanggan',
            'totalMenu',
            'totalTransaksi',
            'transaksiTerbaru',
            'statistikPelanggan'
        ));
    }
}
