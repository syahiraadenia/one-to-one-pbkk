<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswas = Mahasiswa::with('profil')->get();
        return view('mahasiswa.index', compact('mahasiswas'));
    }

    public function create()
    {
        return view('mahasiswa.create');
    }

    public function store(Request $request)
    {
        // Validasi data
        $request->validate([
            'nama' => 'required|string',
            'nim' => 'required|string',
            'alamat' => 'required|string',
            'no_hp' => 'required|string',
            'tanggal_lahir' => 'required|date',
        ]);

        // Simpan Mahasiswa & Profil
        $mahasiswa = Mahasiswa::create($request->only('nama', 'nim'));
        $mahasiswa->profil()->create($request->only('alamat', 'no_hp', 'tanggal_lahir'));

        return redirect()->route('mahasiswa.index');
    }

    public function edit(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        // Validasi data
        $request->validate([
            'nama' => 'required|string',
            'nim' => 'required|string',
            'alamat' => 'required|string',
            'no_hp' => 'required|string',
            'tanggal_lahir' => 'required|date',
        ]);

        // Update Mahasiswa & Profil
        $mahasiswa->update($request->only('nama', 'nim'));
        $mahasiswa->profil()->update($request->only('alamat', 'no_hp', 'tanggal_lahir'));

        return redirect()->route('mahasiswa.index');
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->profil()->delete();
        $mahasiswa->delete();
        return redirect()->route('mahasiswa.index');
    }
}
