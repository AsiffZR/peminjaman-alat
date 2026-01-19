<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kategori;
use App\Models\Alat;
use App\Models\Peminjaman;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Users
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'no_identitas' => '1234567890123456',
            'alamat' => 'Jl. Admin No. 123',
            'no_telp' => '081234567890',
        ]);

        User::create([
            'name' => 'Petugas User',
            'email' => 'petugas@example.com',
            'password' => Hash::make('password'),
            'role' => 'petugas',
            'no_identitas' => '2345678901234567',
            'alamat' => 'Jl. Petugas No. 456',
            'no_telp' => '081234567891',
        ]);

        User::create([
            'name' => 'John Doe',
            'email' => 'peminjam@example.com',
            'password' => Hash::make('password'),
            'role' => 'peminjam',
            'no_identitas' => '3456789012345678',
            'alamat' => 'Jl. Peminjam No. 789',
            'no_telp' => '081234567892',
        ]);

        // Create Kategoris
        $kat1 = Kategori::create([
            'nama' => 'Peralatan Olahraga',
            'deskripsi' => 'Berbagai peralatan olahraga untuk kegiatan fisik',
        ]);

        $kat2 = Kategori::create([
            'nama' => 'Peralatan Elektronik',
            'deskripsi' => 'Alat-alat elektronik modern',
        ]);

        $kat3 = Kategori::create([
            'nama' => 'Peralatan Kantor',
            'deskripsi' => 'Alat-alat untuk perkantoran',
        ]);

        // Create Alats
        Alat::create([
            'nama' => 'Bola Volley',
            'deskripsi' => 'Bola volley standar internasional',
            'kategori_id' => $kat1->id,
            'jumlah' => 5,
            'jumlah_tersedia' => 5,
            'kondisi' => 'baik',
            'lokasi' => 'Gudang A - Rak 1',
        ]);

        Alat::create([
            'nama' => 'Raket Badminton',
            'deskripsi' => 'Raket badminton dengan kualitas baik',
            'kategori_id' => $kat1->id,
            'jumlah' => 10,
            'jumlah_tersedia' => 8,
            'kondisi' => 'baik',
            'lokasi' => 'Gudang A - Rak 2',
        ]);

        Alat::create([
            'nama' => 'Proyektor',
            'deskripsi' => 'Proyektor untuk presentasi',
            'kategori_id' => $kat2->id,
            'jumlah' => 3,
            'jumlah_tersedia' => 2,
            'kondisi' => 'baik',
            'lokasi' => 'Gudang B - Rak 1',
        ]);

        Alat::create([
            'nama' => 'Speaker Aktif',
            'deskripsi' => 'Speaker dengan kualitas suara jernih',
            'kategori_id' => $kat2->id,
            'jumlah' => 4,
            'jumlah_tersedia' => 3,
            'kondisi' => 'baik',
            'lokasi' => 'Gudang B - Rak 2',
        ]);

        Alat::create([
            'nama' => 'Meja Kerja',
            'deskripsi' => 'Meja kerja dengan ukuran standar',
            'kategori_id' => $kat3->id,
            'jumlah' => 15,
            'jumlah_tersedia' => 12,
            'kondisi' => 'baik',
            'lokasi' => 'Gudang C - Rak 1',
        ]);

        Alat::create([
            'nama' => 'Kursi Kantor',
            'deskripsi' => 'Kursi ergonomis untuk perkantoran',
            'kategori_id' => $kat3->id,
            'jumlah' => 20,
            'jumlah_tersedia' => 18,
            'kondisi' => 'baik',
            'lokasi' => 'Gudang C - Rak 2',
        ]);

        echo "Data seed berhasil dibuat!\n";
    }
}
