<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index(){
        $pelanggans = Pelanggan::simplePaginate(10);
        return view('pelanggan.index', compact('pelanggans'));
    }

    public function create(){
        return view('pelanggan.create');
    }

    public function store(Request $request){
        $request->validate([
            'nama_pelanggan' => 'required|string|max:50',
            'alamat' => 'required|string',
        ]);

        Pelanggan::create([
            'nama_pelanggan' => $request->nama_pelanggan,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan Berhasil Ditambahkan!');
    }

    public function edit($id){
        $pelanggans = Pelanggan::findOrFail($id);
            return view('pelanggan.edit', compact('pelanggans'));
    }
    
    public function update(Request $request, $id){
        $request->validate([
           'nama_pelanggan' => 'required|string|max:50',
           'alamat' => 'required|string', 
        ]);

        $pelanggans = Pelanggan::findOrFail($id);
        $pelanggans->update([
            'nama_pelanggan' => $request->nama_pelanggan,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan Berhasil di Update!');
    }

    public function destroy($id){
        $pelanggans = Pelanggan::findOrFail($id);
        $pelanggans->delete();

        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan Berhasil di Hapus!');
    }
}
