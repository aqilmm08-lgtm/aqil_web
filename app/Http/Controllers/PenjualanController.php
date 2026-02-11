<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    public function index()
    {
        $penjualans = Penjualan::with('pelanggan')->latest()->get();
        return view('penjualan.index', compact('penjualans'));
    }

    public function create()
    {
        $pelanggans = Pelanggan::all();
        return view('penjualan.create', compact('pelanggans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'faktur' => 'required|integer|unique:penjualans,faktur',
            'no_pelanggan' => 'required|exists:pelanggans,no_pelanggan',
            'tanggal_penjualan' => 'required|date'
        ]);

        Penjualan::create($request->all());
        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil ditambahkan!');
    }

    public function edit($faktur)
    {
        $penjualan = Penjualan::where('faktur', $faktur)->firstOrFail();
        $pelanggans = Pelanggan::all();
        return view('penjualan.edit', compact('penjualan', 'pelanggans'));
    }

    public function update(Request $request, $faktur)
    {
        $penjualan = Penjualan::where('faktur', $faktur)->firstOrFail();

        $request->validate([
            'no_pelanggan' => 'required|exists:pelanggans,no_pelanggan',
            'tanggal_penjualan' => 'required|date'
        ]);

        $penjualan->update($request->all());
        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil diupdate!');
    }

    public function destroy($faktur)
    {
        $penjualan = Penjualan::where('faktur', $faktur)->firstOrFail();
        $penjualan->delete();
        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil dihapus!');
    }
}