<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Pelanggan::query();

        // ── Fitur Pencarian ──────────────────────────
        if ($request->filled('cari')) {
            $kw = $request->cari;
            $query->where(function ($q) use ($kw) {
                $q->where('nama_pelanggan', 'like', "%{$kw}%")
                    ->orWhere('kode_pelanggan', 'like', "%{$kw}%")
                    ->orWhere('no_telpon', 'like', "%{$kw}%");
            });
        }

        // ── Filter Tipe ─────────────────────────────
        if ($request->filled('tipe')) {
            $query->where('tipe_pelanggan', $request->tipe);
        }

        // ── Filter Status ───────────────────────────
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pelanggans = $query->latest()->paginate(10)->withQueryString();

        return view('pelanggan.index', compact('pelanggans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pelanggan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'kode_pelanggan' => 'required|unique:pelanggans,kode_pelanggan|max:15',
            'nama_pelanggan' => 'required|max:100',
            'no_telpon' => 'nullable|max:20',
            'tipe_pelanggan' => 'required|in:Umum,Member,VIP',
            'status' => 'required|in:Aktif,Nonaktif',
        ]);

        Pelanggan::create($validatedData);

        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pelanggan = Pelanggan::with(['pesanans'])->findOrFail($id);

        return view('pelanggan.show', compact('pelanggan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        return view('pelanggan.edit', compact('pelanggan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        $validatedData = $request->validate([
            'kode_pelanggan' => 'required|max:15|unique:pelanggans,kode_pelanggan,'.$pelanggan->id,
            'nama_pelanggan' => 'required|max:100',
            'no_telpon' => 'nullable|max:20',
            'tipe_pelanggan' => 'required|in:Umum,Member,VIP',
            'status' => 'required|in:Aktif,Nonaktif',
        ]);

        $pelanggan->update($validatedData);

        return redirect()->route('pelanggan.index')->with('success', 'Data Pelanggan berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->delete();

        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil dihapus!');
    }
}
