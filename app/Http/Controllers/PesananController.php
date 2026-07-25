<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Pesanan::with('pelanggan');

        // ── Fitur Pencarian ──────────────────────────
        if ($request->filled('cari')) {
            $kw = $request->cari;
            $query->where(function ($q) use ($kw) {
                $q->where('no_pesanan', 'like', "%{$kw}%")
                    ->orWhere('no_meja', 'like', "%{$kw}%")
                    ->orWhereHas('pelanggan', function ($p) use ($kw) {
                        $p->where('nama_pelanggan', 'like', "%{$kw}%");
                    });
            });
        }

        // ── Filter Status ───────────────────────────
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // ── Filter Tipe Pesanan ─────────────────────
        if ($request->filled('tipe')) {
            $query->where('tipe_pesanan', $request->tipe);
        }

        $pesanans = $query->latest()->paginate(10)->withQueryString();

        return view('pesanan.index', compact('pesanans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pelanggans = Pelanggan::orderBy('nama_pelanggan')->get();
        return view('pesanan.create', compact('pelanggans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'pelanggans_id' => 'required|exists:pelanggans,id',
            'no_pesanan'    => 'required|unique:pesanans,no_pesanan|max:20',
            'no_meja'       => 'required|max:10',
            'tipe_pesanan'  => 'required|in:Dine In,Take Away,Delivery',
            'status'        => 'required|in:Pending,Diproses,Selesai,Dibatalkan',
            'total_harga'   => 'nullable|numeric',
            'metode_bayar'  => 'nullable|max:20',
            'catatan'       => 'nullable',
        ]);

        Pesanan::create($validatedData);

        return redirect()->route('pesanan.index')->with('success', 'Pesanan berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pesanan = Pesanan::with(['pelanggan', 'transaksis'])->findOrFail($id);

        return view('pesanan.show', compact('pesanan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pesanan = Pesanan::findOrFail($id);
        $pelanggans = Pelanggan::orderBy('nama_pelanggan')->get();
        return view('pesanan.edit', compact('pesanan', 'pelanggans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $pesanan = Pesanan::findOrFail($id);

        $validatedData = $request->validate([
            'pelanggans_id' => 'required|exists:pelanggans,id',
            'no_pesanan'    => 'required|max:20|unique:pesanans,no_pesanan,' . $pesanan->id,
            'no_meja'       => 'required|max:10',
            'tipe_pesanan'  => 'required|in:Dine In,Take Away,Delivery',
            'status'        => 'required|in:Pending,Diproses,Selesai,Dibatalkan',
            'total_harga'   => 'nullable|numeric',
            'metode_bayar'  => 'nullable|max:20',
            'catatan'       => 'nullable',
        ]);

        $pesanan->update($validatedData);

        return redirect()->route('pesanan.index')->with('success', 'Data Pesanan berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pesanan = Pesanan::findOrFail($id);
        $pesanan->delete();

        return redirect()->route('pesanan.index')->with('success', 'Pesanan berhasil dihapus!');
    }
}
