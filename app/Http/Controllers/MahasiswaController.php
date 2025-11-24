<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;

class MahasiswaController extends Controller
{
    public function index() {
        $mahasiswas = Mahasiswa::latest()->paginate(10);
        return view('mahasiswas.index', compact('mahasiswas'));
    }

    public function create() {
        return view('mahasiswas.create');
    }

    public function store (Request $request) {
        $request->validate([
            'nim' => 'required',
            'nama' => 'required',
            'jurusan' => 'required',
            'tahun_angkatan' => 'required',
        ]);
        Mahasiswa::create($request->all());
        return redirect()->route('mahasiswas.index')->with('success', 'Data Berhasil Ditambahkan');
    }

    public function edit ($id) {
        $mahasiswa = Mahasiswa::findOrFail($id);
        return view('mahasiswas.edit', compact('mahasiswa'));
    }

    public function update (Request $request, $id) {
        $request->validate([
            'nim' => 'required',
            'nama' => 'required',
            'jurusan' => 'required',
            'tahun_angkatan' => 'required',
        ]);
        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->update($request->all());
        return redirect()->route('mahasiswas.index')->with('success', 'Data Berhasil Diupdate');
    }

    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->delete();
        return redirect()->route('mahasiswas.index')->with('success', 'Data Berhasil Dihapus');
    }
}
