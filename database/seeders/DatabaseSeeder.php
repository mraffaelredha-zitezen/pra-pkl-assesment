<?php

namespace Database\Seeders;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Administrator UKS',
                'email_verified_at' => now(),
                'password' => 'password',
            ],
        );

        $students = [
            ['nama' => 'Ahmad Fauzan', 'kelas' => 'XI PPLG 1', 'jurusan' => 'PPLG', 'jenis_kelamin' => 'Perempuan'],
            ['nama' => 'Rizky Pratama', 'kelas' => 'XI PPLG 2', 'jurusan' => 'PPLG', 'jenis_kelamin' => 'Laki-laki'],
            ['nama' => 'Dinda Putri', 'kelas' => 'XI PPLG 1', 'jurusan' => 'PPLG', 'jenis_kelamin' => 'Perempuan'],
        ];

        foreach ($students as $attributes) {
            Siswa::updateOrCreate(
                [
                    'nama' => $attributes['nama'],
                    'kelas' => $attributes['kelas'],
                ],
                $attributes,
            );
        }

        $sampleExpiryDate = now()->addYear()->toDateString();
        $medicines = [
            ['nama_obat' => 'Paracetamol', 'kategori' => 'Obat Demam', 'jumlah_stok' => 50, 'satuan' => 'tablet', 'tanggal_kadaluarsa' => $sampleExpiryDate],
            ['nama_obat' => 'Antasida', 'kategori' => 'Obat Maag', 'jumlah_stok' => 30, 'satuan' => 'botol', 'tanggal_kadaluarsa' => $sampleExpiryDate],
            ['nama_obat' => 'Plaster Luka', 'kategori' => 'Perlengkapan P3K', 'jumlah_stok' => 100, 'satuan' => 'lembar', 'tanggal_kadaluarsa' => $sampleExpiryDate],
        ];

        foreach ($medicines as $attributes) {
            Obat::updateOrCreate(
                [
                    'nama_obat' => $attributes['nama_obat'],
                    'kategori' => $attributes['kategori'],
                ],
                $attributes,
            );
        }

        $student = Siswa::where('nama', 'Ahmad Fauzan')->firstOrFail();
        $medicine = Obat::where('nama_obat', 'Paracetamol')->firstOrFail();

        Kunjungan::updateOrCreate(
            [
                'siswa_id' => $student->id,
                'obat_id' => $medicine->id,
                'keluhan' => 'Pusing dan demam',
                'tindakan' => 'Istirahat dan diberikan obat',
            ],
            [
                'jumlah' => 1,
                'tanggal_kunjungan' => now(),
            ],
        );
    }
}
