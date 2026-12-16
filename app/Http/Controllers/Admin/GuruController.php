<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $gurus = Guru::when($search, function ($query, $search) {
            $query->where('nama', 'like', "%{$search}%")
                  ->orWhere('nip', 'like', "%{$search}%")
                  ->orWhere('mata_pelajaran', 'like', "%{$search}%");
        })->orderBy('id')->get();

        return view('admin.guru.index', compact('gurus', 'search'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nip' => 'required|string|max:30|unique:gurus,nip',
            'nama' => 'required|string|max:255',
            'mata_pelajaran' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
        ], [
            'nip.unique' => 'NIP sudah terdaftar, gunakan NIP lain.',
        ]);

        Guru::create($validated);

        return redirect()->route('admin.guru.index')
                         ->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function update(Request $request, Guru $guru)
    {
        $validated = $request->validate([
            'nip' => 'required|string|max:30|unique:gurus,nip,' . $guru->id,
            'nama' => 'required|string|max:255',
            'mata_pelajaran' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
        ], [
            'nip.unique' => 'NIP sudah digunakan guru lain.',
        ]);

        $guru->update($validated);

        return redirect()->route('admin.guru.index')
                         ->with('success', 'Data guru berhasil diubah.');
    }

    public function destroy(Guru $guru)
    {
        $guru->delete();

        return redirect()->route('admin.guru.index')
                         ->with('success', 'Data guru berhasil dihapus.');
    }
}