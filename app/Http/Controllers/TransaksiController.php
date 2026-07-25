<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Transaksi::with('pesanan');

        // ── Fitur Pencarian ──────────────────────────
        if ($request->filled('cari')) {
            $kw = $request->cari;
            $query->where(function ($q) use ($kw) {
                $q->where('nama_menu', 'like', "%{$kw}%")
                    ->orWhere('kode_menu', 'like', "%{$kw}%")
                    ->orWhere('kategori_menu', 'like', "%{$kw}%")
                    ->orWhereHas('pesanan', function ($p) use ($kw) {
                        $p->where('no_pesanan', 'like', "%{$kw}%");
                    });
            });
        }

        // ── Filter Kategori Menu ─────────────────────
        if ($request->filled('kategori')) {
            $query->where('kategori_menu', $request->kategori);
        }

        $transaksis = $query->latest()->paginate(10)->withQueryString();

        return view('transaksi.index', compact('transaksis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pesanans = Pesanan::where('status', '!=', 'Selesai')
            ->where('status', '!=', 'Dibatalkan')
            ->latest()->get();

        return view('transaksi.create', compact('pesanans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'pesanans_id' => 'required|exists:pesanans,id',
            'kode_menu' => 'required|max:20',
            'nama_menu' => 'required|max:100',
            'kategori_menu' => 'nullable|max:255',
            'jumlah' => 'required|integer|min:1',
            'harga_satuan' => 'required|numeric|min:0',
        ]);

        $validatedData['subtotal'] = $validatedData['jumlah'] * $validatedData['harga_satuan'];

        Transaksi::create($validatedData);

        // Update Total Harga di Pesanan
        $pesanan = Pesanan::where('id', $validatedData['pesanans_id'])->first();
        $pesanan->total_harga = Transaksi::where('pesanans_id', $pesanan->id)->sum('subtotal');
        $pesanan->save();

        return redirect()->route('transaksi.index')->with('success', 'Transaksi item berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $transaksi = Transaksi::with(['pesanan.pelanggan'])->findOrFail($id);

        return view('transaksi.show', compact('transaksi'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $pesanans = Pesanan::where('status', '!=', 'Selesai')
            ->where('status', '!=', 'Dibatalkan')
            ->orWhere('id', $transaksi->pesanans_id)
            ->latest()->get();

        return view('transaksi.edit', compact('transaksi', 'pesanans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $transaksi = Transaksi::findOrFail($id);

        $validatedData = $request->validate([
            'pesanans_id' => 'required|exists:pesanans,id',
            'kode_menu' => 'required|max:20',
            'nama_menu' => 'required|max:100',
            'kategori_menu' => 'nullable|max:255',
            'jumlah' => 'required|integer|min:1',
            'harga_satuan' => 'required|numeric|min:0',
        ]);

        $validatedData['subtotal'] = $validatedData['jumlah'] * $validatedData['harga_satuan'];

        $transaksi->update($validatedData);

        // Update Total Harga di Pesanan
        $pesanan = Pesanan::where('id', $transaksi->pesanans_id)->first();
        $pesanan->total_harga = Transaksi::where('pesanans_id', $pesanan->id)->sum('subtotal');
        $pesanan->save();

        return redirect()->route('transaksi.index')->with('success', 'Data Transaksi item berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $pesanan_id = $transaksi->pesanans_id;
        $transaksi->delete();

        // Update Total Harga di Pesanan setelah item dihapus
        $pesanan = Pesanan::where('id', $pesanan_id)->first();
        if ($pesanan) {
            $pesanan->total_harga = Transaksi::where('pesanans_id', $pesanan->id)->sum('subtotal');
            $pesanan->save();
        }

        return redirect()->route('transaksi.index')->with('success', 'Transaksi item berhasil dihapus!');
    }
}
