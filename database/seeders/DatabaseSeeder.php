<?php

namespace Database\Seeders;

use App\Models\Pegawai;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@simpeg.local'],
            [
                'name' => 'Administrator',
                'password' => 'AdminKsi#2026',
                'role' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => 'password',
                'role' => 'user',
            ]
        );

        Pegawai::firstOrCreate(
            ['nama_pegawai' => 'Budi Santoso'],
            [
                'jenis_kelamin' => 'Laki-laki',
                'pendidikan_terakhir' => 'S1',
                'tanggal_lahir' => '1995-03-15',
            ]
        );

        Pegawai::firstOrCreate(
            ['nama_pegawai' => 'Siti Nurhaliza'],
            [
                'jenis_kelamin' => 'Perempuan',
                'pendidikan_terakhir' => 'S1',
                'tanggal_lahir' => '1998-07-22',
            ]
        );

        Pegawai::firstOrCreate(
            ['nama_pegawai' => 'Ahmad Wijaya'],
            [
                'jenis_kelamin' => 'Laki-laki',
                'pendidikan_terakhir' => 'SMA/SMK',
                'tanggal_lahir' => '2000-11-10',
            ]
        );
    }
}