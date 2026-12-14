<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $anggotas = Anggota::when($search, function ($query, $search) {
            return $query->where('nama_lengkap', 'like', "%{$search}%")
                         ->orWhere('nim_kode', 'like', "%{$search}%")
                         ->orWhere('divisi', 'like', "%{$search}%");
        })->latest()->get();

        return view('anggota.index', compact('anggotas', 'search'));
    }

    public function create()
    {
        return view('anggota.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim_kode' => 'required|unique:anggotas,nim_kode',
            'nama_lengkap' => 'required',
            'divisi' => 'required',
            'jabatan' => 'required',
            'no_hp' => 'required',
            'status' => 'required',
        ]);

        Anggota::create($request->all());

        return redirect()->route('anggota.index')->with('success', 'Data anggota berhasil ditambahkan!');
    }

    public function edit(Anggota $anggotum)
    {
        return view('anggota.edit', ['anggota' => $anggotum]);
    }

    public function update(Request $request, Anggota $anggotum)
    {
        $request->validate([
            'nim_kode' => 'required|unique:anggotas,nim_kode,' . $anggotum->id,
            'nama_lengkap' => 'required',
            'divisi' => 'required',
            'jabatan' => 'required',
            'no_hp' => 'required',
            'status' => 'required',
        ]);

        $anggotum->update($request->all());

        return redirect()->route('anggota.index')->with('success', 'Data anggota berhasil diperbarui!');
    }

    public function destroy(Anggota $anggotum)
    {
        $anggotum->delete();

        return redirect()->route('anggota.index')->with('success', 'Data anggota berhasil dihapus!');
    }
}
