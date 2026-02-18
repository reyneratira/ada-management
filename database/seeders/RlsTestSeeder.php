<?php

namespace Database\Seeders;

use App\Models\Absensi;
use App\Models\Cabang;
use App\Models\Region;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RlsTestSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        // --- 1. SETUP REGION ---
        $regionA = Region::updateOrCreate(
            ['name' => 'Region Banyumas'],
            ['created_at' => now()]
        );

        $regionB = Region::updateOrCreate(
            ['name' => 'Region Cilacap'],
            ['created_at' => now()]
        );

        // --- 2. SETUP CABANG ---
        // Cabang Purwokerto
        $cabangA1 = Cabang::updateOrCreate(
            ['name' => 'Cabang Purwokerto'],
            [
                'region_id' => $regionA->id,
                'alamat' => 'Jl. HR Bunyamin',
                'latitude' => -7.4244, 
                'longitude' => 109.2302,
                'radius_meter' => 100
            ]
        );

        // Cabang Kroya
        $cabangB1 = Cabang::updateOrCreate(
            ['name' => 'Cabang Kroya'],
            [
                'region_id' => $regionB->id,
                'alamat' => 'Jl. Jend Sudirman Kroya',
                'latitude' => -7.6331,
                'longitude' => 109.2473,
                'radius_meter' => 100
            ]
        );

        // --- 3. SETUP USERS ---

        // A. OWNER
        User::updateOrCreate(
            ['email' => 'owner@ada.com'],
            [
                'name' => 'Big Boss Owner',
                'password' => $password,
                'role' => 'owner',
            ]
        );

        // B. ADMIN
        User::updateOrCreate(
            ['email' => 'admin.banyumas@ada.com'],
            [
                'name' => 'Admin Banyumas',
                'password' => $password,
                'role' => 'admin',
                'region_id' => $regionA->id,
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin.cilacap@ada.com'],
            [
                'name' => 'Admin Cilacap',
                'password' => $password,
                'role' => 'admin',
                'region_id' => $regionB->id,
            ]
        );

        // C. KOORDINATOR & KARYAWAN
        User::updateOrCreate(
            ['email' => 'koor.pwt@ada.com'],
            [
                'name' => 'Koordinator Purwokerto',
                'password' => $password,
                'role' => 'koordinator_cabang',
                'region_id' => $regionA->id,
                'cabang_id' => $cabangA1->id,
            ]
        );

        $karyawanA = User::updateOrCreate(
            ['email' => 'staff.pwt@ada.com'],
            [
                'name' => 'Staff Purwokerto',
                'password' => $password,
                'role' => 'karyawan',
                'region_id' => $regionA->id,
                'cabang_id' => $cabangA1->id,
            ]
        );

        $karyawanB = User::updateOrCreate(
            ['email' => 'staff.kroya@ada.com'],
            [
                'name' => 'Staff Kroya',
                'password' => $password,
                'role' => 'karyawan',
                'region_id' => $regionB->id,
                'cabang_id' => $cabangB1->id,
            ]
        );

        // --- 4. SETUP ABSENSI (DENGAN LOKASI) ---
        
        // Absensi Karyawan Purwokerto (Koordinat disamakan dgn Cabang A1 biar Valid)
        for ($i = 0; $i < 5; $i++) {
            Absensi::create([
                'user_id' => $karyawanA->id,
                'tanggal' => now()->subDays($i),
                'jam_masuk' => '08:00',
                'jam_keluar' => '17:00',
                // UBAH JADI HURUF KECIL
                'status' => 'hadir', 
                'keterangan' => 'Absen PWT hari ke-'.$i,
                'lokasi_lat' => -7.4244, 
                'lokasi_long' => 109.2302,
            ]);
        }

        // Absensi Karyawan Kroya (Koordinat disamakan dgn Cabang B1 biar Valid)
        for ($i = 0; $i < 5; $i++) {
            Absensi::create([
                'user_id' => $karyawanB->id,
                'tanggal' => now()->subDays($i),
                'jam_masuk' => '08:00',
                'jam_keluar' => '17:00',
                // UBAH JADI HURUF KECIL
                'status' => 'hadir',
                'keterangan' => 'Absen Kroya hari ke-'.$i,
                'lokasi_lat' => -7.6331,
                'lokasi_long' => 109.2473,
            ]);
        }
    }
}