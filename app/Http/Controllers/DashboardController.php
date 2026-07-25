<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    public function index()
    {
        // Menghitung total data dari masing-masing model
        $totalPelanggan = Pelanggan::count();
        $totalPesanan   = Pesanan::count();
        $totalTransaksi = Transaksi::count();

        // Menghitung pelanggan yang statusnya 'Aktif'
        $pelangganAktif = Pelanggan::where('status', 'Aktif')->count();

        // Mengambil 5 pesanan terbaru beserta relasi pelanggannya
        $pesananTerbaru = Pesanan::with('pelanggan')
            ->latest()
            ->take(5)
            ->get();

        // Statistik pelanggan berdasarkan jumlah pesanan (diurutkan terbanyak)
        $statistikPelanggan = Pelanggan::withCount('pesanans')
            ->orderByDesc('pesanans_count')
            ->get();

        return view('dashboard', compact(
            'totalPelanggan',
            'totalPesanan',
            'totalTransaksi',
            'pelangganAktif',
            'pesananTerbaru',
            'statistikPelanggan'
        ));
    }
}
