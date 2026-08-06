<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Menu;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::with(['pelanggan', 'menu']);

        if ($request->filled('cari')) {
            $kw = $request->cari;
            $query->where(function ($q) use ($kw) {
                $q->where('kode_struk', 'like', "%{$kw}%")
                    ->orWhereHas('pelanggan', function ($p) use ($kw) {
                        $p->where('nama_pelanggan', 'like', "%{$kw}%");
                    })
                    ->orWhereHas('menu', function ($m) use ($kw) {
                        $m->where('nama_menu', 'like', "%{$kw}%");
                    });
            });
        }

        $transaksis = $query->latest()->paginate(10)->withQueryString();

        return view('transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        $pelanggans = Pelanggan::orderBy('nama_pelanggan')->get();
        $menus = Menu::orderBy('nama_menu')->get();

        return view('transaksi.create', compact('pelanggans', 'menus'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'menu_id' => 'required|exists:menus,id',
            'kode_struk' => 'required|max:10',
            'jumlah' => 'required|integer|min:1',
            'tanggal_transaksi' => 'required|date',
        ]);

        $menu = Menu::findOrFail($validatedData['menu_id']);
        $validatedData['total_harga'] = $menu->harga * $validatedData['jumlah'];

        Transaksi::create($validatedData);

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil ditambahkan!');
    }

    public function show(string $id)
    {
        $transaksi = Transaksi::with(['pelanggan', 'menu'])->findOrFail($id);

        return view('transaksi.show', compact('transaksi'));
    }

    public function edit(string $id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $pelanggans = Pelanggan::orderBy('nama_pelanggan')->get();
        $menus = Menu::orderBy('nama_menu')->get();

        return view('transaksi.edit', compact('transaksi', 'pelanggans', 'menus'));
    }

    public function update(Request $request, string $id)
    {
        $transaksi = Transaksi::findOrFail($id);

        $validatedData = $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'menu_id' => 'required|exists:menus,id',
            'kode_struk' => 'required|max:10',
            'jumlah' => 'required|integer|min:1',
            'tanggal_transaksi' => 'required|date',
        ]);

        $menu = Menu::findOrFail($validatedData['menu_id']);
        $validatedData['total_harga'] = $menu->harga * $validatedData['jumlah'];

        $transaksi->update($validatedData);

        return redirect()->route('transaksi.index')->with('success', 'Data Transaksi berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->delete();

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dihapus!');
    }
}
