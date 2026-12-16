<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\About;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutController extends Controller
{
    public function edit()
    {
        $about = About::firstOrCreate(
            ['id' => 1],
            [
                'judul' => 'Tentang Pembuat',
                'deskripsi' => 'Halo! Saya adalah pembuat website ini. Website ini dibuat sebagai tugas praktik ASAS KK PPLG 2026 untuk jurusan PPLG.',
                'nama' => 'Siti Nuraidah',
                'kelas' => 'XI PPLG 3',
                'jurusan' => 'PPLG',
            ]
        );

        return view('admin.about.edit', compact('about'));
    }

    public function update(Request $request)
    {
        $about = About::firstOrCreate(['id' => 1]);

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'nama' => 'required|string|max:255',
            'kelas' => 'required|string|max:100',
            'jurusan' => 'required|string|max:100',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($about->foto && Storage::disk('public')->exists($about->foto)) {
                Storage::disk('public')->delete($about->foto);
            }
            $validated['foto'] = $request->file('foto')->store('about', 'public');
        }

        $about->update($validated);

        return redirect()->route('admin.about.edit')
                         ->with('success', 'Profil About berhasil diperbarui dan langsung tampil di halaman publik.');
    }
}