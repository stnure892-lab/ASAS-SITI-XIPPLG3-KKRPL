<?php

namespace Database\Seeders;

use App\Models\Guru;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
  use App\Models\About;
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Ubah email, nama, dan password admin di sini
        User::updateOrCreate(
            ['id' => 1],
            [
                'name' => 'Siti Nursaidah',
                'email' => 'stnure892@gmail.com',
                'password' => Hash::make('12345678'),
            ]
        );

        // Data awal guru (biarkan jika sudah ada)
        $gurus = [
            [
                'nip' => '0084680921',
                'nama' => 'Irma Masruroh S.Pd',
                'mata_pelajaran' => 'Mapel Pilihan',
                'alamat' => 'Tasikmalaya',
            ],
            [
                'nip' => '0084683821',
                'nama' => 'Adi Irawan S.T',
                'mata_pelajaran' => 'HTML/CSS',
                'alamat' => 'Tasikmalaya',
            ],
            [
                'nip' => '0084683822',
                'nama' => 'Bintang Anugrah S.Kom',
                'mata_pelajaran' => 'Laravel',
                'alamat' => 'Tasikmalaya',
            ],
        ];

        foreach ($gurus as $guru) {
            Guru::updateOrCreate(['nip' => $guru['nip']], $guru);
        }
      

// Tambahkan di dalam run():
About::updateOrCreate(
    ['id' => 1],
    [
        'judul' => 'Tentang Pembuat',
        'deskripsi' => 'Halo! Saya adalah pembuat website ini. Website ini dibuat sebagai tugas praktik ASAS KK PPLG 2026 untuk jurusan PPLG.',
        'nama' => 'Siti Nuraidah',
        'kelas' => 'XI PPLG 3',
        'jurusan' => 'PPLG',
        'foto' => null,
    ]
);
    }
    
}