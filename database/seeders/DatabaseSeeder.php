<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Siswa;
use App\Models\Petugas;
use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\Sarana;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('Password123');

        $adminUser = User::updateOrCreate(
            ['username' => 'admin'],
            [
                'email' => 'admin@smkti-cimahi.sch.id',
                'password' => $password,
                'role' => 'admin',
                'status' => 'aktif',
            ]
        );

        $petugasUser = User::updateOrCreate(
            ['username' => 'petugas'],
            [
                'email' => 'petugas@smkti-cimahi.sch.id',
                'password' => $password,
                'role' => 'petugas',
                'status' => 'aktif',
            ]
        );

        $siswaUser = User::updateOrCreate(
            ['username' => 'siswa'],
            [
                'email' => 'siswa@smkti-cimahi.sch.id',
                'password' => $password,
                'role' => 'siswa',
                'status' => 'aktif',
            ]
        );

        Petugas::updateOrCreate(
            ['username' => 'petugas'],
            [
                'nama' => 'Pak Dedi',
                'telepon' => '081200000001',
                'password' => $password,
                'hak' => 'Petugas Sarana',
                'id_user' => $petugasUser->id_user,
                'status' => 'aktif',
            ]
        );

        Siswa::updateOrCreate(
            ['nis' => '001'],
            [
                'nama' => 'Ani Lestari',
                'telepon' => '081200000002',
                'tgllahir' => '2008-05-10',
                'kelas' => 'XI RPL 1',
                'password' => $password,
                'id_user' => $siswaUser->id_user,
                'status' => 'aktif',
            ]
        );

        $kategori = Kategori::updateOrCreate(
            ['kode_kategori' => 'ELK'],
            ['ket_kategori' => 'Kelistrikan', 'deskripsi' => 'Lampu, kabel, stopkontak, dan perangkat listrik.', 'status' => 'aktif']
        );

        $lokasi = Lokasi::updateOrCreate(
            ['kode_lokasi' => 'LAB-KOMP'],
            ['nama_lokasi' => 'Laboratorium Komputer', 'jenis_lokasi' => 'Laboratorium', 'keterangan' => 'Laboratorium praktik komputer.', 'status' => 'aktif']
        );

        Sarana::updateOrCreate(
            ['kode_sarana' => 'AC-LAB-001'],
            ['nama_sarana' => 'AC Ruang Laboratorium', 'idkategori' => $kategori->idkategori, 'id_lokasi' => $lokasi->id_lokasi, 'jumlah' => 2, 'kondisi' => 'baik', 'deskripsi' => 'Pendingin ruangan laboratorium.', 'status' => 'aktif']
        );
    }
}
