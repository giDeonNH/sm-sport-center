<?php

namespace Database\Seeders;

use App\Models\Lapangan;
use App\Models\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Pengguna::firstOrCreate(
            ['email' => 'admin@smsport.test'],
            [
                'nama' => 'Admin SM Sport',
                'no_hp' => '081234567890',
                'password' => Hash::make('password123'),
            ]
        );
        if ($admin->role !== 'admin') {
            $admin->role = 'admin';
            $admin->save();
        }

        $pelanggan = Pengguna::firstOrCreate(
            ['email' => 'pelanggan@smsport.test'],
            [
                'nama' => 'Budi Santoso',
                'no_hp' => '081298765432',
                'password' => Hash::make('password123'),
            ]
        );
        if ($pelanggan->role !== 'pelanggan') {
            $pelanggan->role = 'pelanggan';
            $pelanggan->save();
        }

        Lapangan::firstOrCreate(
            ['nama_lapangan' => 'Lapangan Futsal Sintetis A'],
            [
                'jenis_lapangan' => 'Futsal',
                'tarif_per_jam' => 120000,
                'status' => Lapangan::STATUS_TERSEDIA,
            ]
        );

        Lapangan::firstOrCreate(
            ['nama_lapangan' => 'Lapangan Badminton Karpet 1'],
            [
                'jenis_lapangan' => 'Badminton',
                'tarif_per_jam' => 60000,
                'status' => Lapangan::STATUS_TERSEDIA,
            ]
        );

        Lapangan::firstOrCreate(
            ['nama_lapangan' => 'Lapangan Mini Soccer Outdoor'],
            [
                'jenis_lapangan' => 'Mini Soccer',
                'tarif_per_jam' => 350000,
                'status' => Lapangan::STATUS_MAINTENANCE,
            ]
        );
    }
}