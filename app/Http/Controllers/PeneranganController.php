<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penerangan;
use App\Models\Kelurahan;

class PeneranganController extends Controller
{
    public function index()
    {
        //Mengambil data penerangan beserta relasi kelurahan dan kecamatan
        $penerangan = Penerangan::with('kelurahan.kecamatan')->get();
        return view('penerangan.index', compact('penerangan'));
    }

    public function create()
    {
        $kelurahan = Kelurahan::all();
        return view('penerangan.create', compact('kelurahan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_jalan' => 'required|string|max:255',
            'kelurahan_id' => 'required|exists:kelurahangit,id',
            'kondisi' => 'required|string',
            'keterangan' => 'nullable|string',
        ]);

        Penerangan::create($request->all());

        return redirect()->route('penerangan.index')->with('success', 'Data penerangan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $penerangan = Penerangan::findOrFail($id);
        $kelurahan = Kelurahan::all();
        return view('penerangan.edit', compact('penerangan', 'kelurahan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_jalan' => 'required|string|max:255',
            'kelurahan_id' => 'required|exists:kelurahan,id',
            'kondisi' => 'required|string',
            'keterangan' => 'nullable|string',
        ]);

        $penerangan = Penerangan::findOrFail($id);
        $penerangan->update($request->all());

        return redirect()->route('penerangan.index')->with('success', 'Data penerangan berhasil diubah!');
    }

    public function destroy($id)
    {
        $penerangan = Penerangan::findOrFail($id);
        $penerangan->delete();

        return redirect()->route('penerangan.index')->with('success', 'Data penerangan berhasil dihapus!');
    }

}
