<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    // Menampilkan semua data guru
    public function index()
    {
        $gurus = Guru::all();

        return view('data-guru', compact('gurus'));
    }

    // Menampilkan halaman tambah guru
    public function create()
    {
        return view('tambah-guru');
    }

    // Menyimpan data guru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nip' => 'nullable|unique:gurus,nip',
            'nama' => 'required|string|max:255',
            'mata_pelajaran' => 'required|string|max:255',
            'email' => 'nullable|email',
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
        ]);

        Guru::create($validated);

        return redirect()->route('guru.index')
            ->with('success', 'Data guru berhasil ditambahkan!');
    }

    // Menampilkan detail guru
    public function show(string $id)
    {
        $guru = Guru::findOrFail($id);

        return view('guru.show', compact('guru'));
    }

    // Menampilkan halaman edit guru
    public function edit(string $id)
    {
        $guru = Guru::findOrFail($id);

        return view('edit-guru', compact('guru'));
    }

    // Memperbarui data guru
    public function update(Request $request, string $id)
    {
        $guru = Guru::findOrFail($id);

        $validated = $request->validate([
            'nip' => 'nullable|unique:gurus,nip,' . $guru->id,
            'nama' => 'required|string|max:255',
            'mata_pelajaran' => 'required|string|max:255',
            'email' => 'nullable|email',
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
        ]);

        $guru->update($validated);

        return redirect()->route('guru.index')
            ->with('success', 'Data guru berhasil diperbarui!');
    }

    // Menghapus data guru
    public function destroy(string $id)
    {
        $guru = Guru::findOrFail($id);

        $guru->delete();

        return redirect()->route('guru.index')
            ->with('success', 'Data guru berhasil dihapus!');
    }
}
