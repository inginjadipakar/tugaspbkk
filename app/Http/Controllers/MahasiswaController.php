<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;

class MahasiswaController extends Controller
{
    public function index(Request $request) {
        if ($request->has('search')) {
            $mahasiswas = Mahasiswa::where('nama', 'LIKE', '%' . $request->search . '%')
                ->orWhere('nim', 'LIKE', '%' . $request->search . '%')
                ->with('kelas')
                ->paginate(10);
        } else {
            $mahasiswas = Mahasiswa::with('kelas')->latest()->paginate(10);
        }
        
        return view('mahasiswas.index', compact('mahasiswas'));
    }

    public function create() {
        $kelas = \App\Models\Kelas::all();
        return view('mahasiswas.create', ['kelas' => $kelas]);
    }

    public function store(Request $request) {
        $request->validate([
            'nim' => 'required',
            'nama' => 'required',
            'jurusan' => 'required',
            'tahun_angkatan' => 'required',
            'kelas_id' => 'required',
        ]);

        $mahasiswa = Mahasiswa::create($request->all());

        // Create detail if provided (optional)
        if($request->filled('alamat') || $request->filled('no_hp')){
             $mahasiswa->mahasiswaDetail()->create([
                 'alamat' => $request->alamat,
                 'no_hp' => $request->no_hp,
             ]);
        }

        return redirect()->route('mahasiswas.index')->with('success', 'Data Berhasil Ditambahkan');
    }

    public function show($id) {
         $mahasiswa = Mahasiswa::with(['kelas', 'mahasiswaDetail', 'mataKuliahs'])->findOrFail($id);
         return view('mahasiswas.show', compact('mahasiswa'));
    }

    public function edit($id) {
        $mahasiswa = Mahasiswa::with(['kelas', 'mahasiswaDetail'])->findOrFail($id);
        $kelas = \App\Models\Kelas::all();
        return view('mahasiswas.edit', compact('mahasiswa', 'kelas'));
    }

    public function update(Request $request, $id) {
        $request->validate([
            'nim' => 'required',
            'nama' => 'required',
            'jurusan' => 'required',
            'tahun_angkatan' => 'required',
            'kelas_id' => 'required',
        ]);
        
        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->update($request->all());

        // Update or Create detail
        if($request->filled('alamat') || $request->filled('no_hp')){
            $mahasiswa->mahasiswaDetail()->updateOrCreate(
                ['mahasiswa_id' => $mahasiswa->id],
                [
                    'alamat' => $request->alamat,
                    'no_hp' => $request->no_hp,
                ]
            );
        }

        return redirect()->route('mahasiswas.index')->with('success', 'Data Berhasil Diupdate');
    }

    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->delete();
        return redirect()->route('mahasiswas.index')->with('success', 'Data Berhasil Dihapus');
    }
}
