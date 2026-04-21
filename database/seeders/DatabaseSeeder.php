<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Jurusan;
use App\Models\Mahasiswa;
use App\Models\Matakuliah;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seed User Admin
        User::create([
            'name'     => 'Administrator',
            'email'    => 'admin@akademik.com',
            'password' => Hash::make('password'),
        ]);

        // Seed Jurusan
        $jurusanData = [
            ['nama_jurusan' => 'Teknik Informatika',       'akreditasi' => 'A'],
            ['nama_jurusan' => 'Teknik Industri',          'akreditasi' => 'A'],
            ['nama_jurusan' => 'Desain Komunikasi Visual',  'akreditasi' => 'A'],
            ['nama_jurusan' => 'Bisnis Digital',           'akreditasi' => 'B'],
            ['nama_jurusan' => 'Manajemen Retail',    'akreditasi' => 'B'],
        ];

        foreach ($jurusanData as $data) {
            Jurusan::create($data);
        }

        // Seed Mahasiswa
        $mahasiswaData = [
            ['nim' => '2301001', 'nama' => 'Andi Pratama',      'id_jurusan' => 1],
            ['nim' => '2301002', 'nama' => 'Budi Santoso',      'id_jurusan' => 1],
            ['nim' => '2301003', 'nama' => 'Citra Dewi',        'id_jurusan' => 2],
            ['nim' => '2301004', 'nama' => 'Deni Kurniawan',    'id_jurusan' => 2],
            ['nim' => '2301005', 'nama' => 'Eka Putri',         'id_jurusan' => 3],
            ['nim' => '2301006', 'nama' => 'Fajar Nugroho',     'id_jurusan' => 1],
            ['nim' => '2301007', 'nama' => 'Gita Rahayu',       'id_jurusan' => 4],
            ['nim' => '2301008', 'nama' => 'Hendra Wijaya',     'id_jurusan' => 3],
            ['nim' => '2301009', 'nama' => 'Indah Sari',        'id_jurusan' => 2],
            ['nim' => '2301010', 'nama' => 'Joko Susanto',      'id_jurusan' => 2],
            ['nim' => '2301011', 'nama' => 'Kartika Wulandari', 'id_jurusan' => 1],
            ['nim' => '2301012', 'nama' => 'Luki Prasetyo',     'id_jurusan' => 4],
        ];

        foreach ($mahasiswaData as $data) {
            Mahasiswa::create($data);
        }

        // Seed Matakuliah
        $matakuliahData = [
            ['nama_matakuliah' => 'Pemrograman Web',          'sks' => 3, 'id_jurusan' => 1],
            ['nama_matakuliah' => 'Basis Data',               'sks' => 3, 'id_jurusan' => 1],
            ['nama_matakuliah' => 'Algoritma & Pemrograman',  'sks' => 4, 'id_jurusan' => 1],
            ['nama_matakuliah' => 'Jaringan Komputer',        'sks' => 3, 'id_jurusan' => 1],
            ['nama_matakuliah' => 'Sistem Informasi Manajemen','sks' => 3, 'id_jurusan' => 2],
            ['nama_matakuliah' => 'Analisis Sistem',          'sks' => 3, 'id_jurusan' => 2],
            ['nama_matakuliah' => 'Rangkaian Listrik',        'sks' => 4, 'id_jurusan' => 3],
            ['nama_matakuliah' => 'Elektronika Dasar',        'sks' => 3, 'id_jurusan' => 3],
            ['nama_matakuliah' => 'Manajemen Database',       'sks' => 3, 'id_jurusan' => 4],
            ['nama_matakuliah' => 'Rekayasa Perangkat Lunak', 'sks' => 3, 'id_jurusan' => 1],
        ];

        foreach ($matakuliahData as $data) {
            Matakuliah::create($data);
        }
    }
}