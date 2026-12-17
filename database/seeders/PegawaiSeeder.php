<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PegawaiSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('pegawais')->truncate();

        DB::table('pegawais')->insert([
            [
                'nama_pegawai' => 'Andi Saputra',
                'jenis_kelamin' => 'Laki-laki',
                'pendidikan_terakhir' => 'S1',
                'tanggal_lahir' => '1998-05-10',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_pegawai' => 'Budi Santoso',
                'jenis_kelamin' => 'Laki-laki',
                'pendidikan_terakhir' => 'SMA/SMK',
                'tanggal_lahir' => '1995-08-15',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_pegawai' => 'Siti Nurhaliza',
                'jenis_kelamin' => 'Perempuan',
                'pendidikan_terakhir' => 'S1',
                'tanggal_lahir' => '1998-07-22',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_pegawai' => 'Ahmad Wijaya',
                'jenis_kelamin' => 'Laki-laki',
                'pendidikan_terakhir' => 'SMA/SMK',
                'tanggal_lahir' => '2000-11-10',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_pegawai' => 'Dewi Anggraini',
                'jenis_kelamin' => 'Perempuan',
                'pendidikan_terakhir' => 'S2',
                'tanggal_lahir' => '1992-11-30',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_pegawai' => 'Rizky Pratama',
                'jenis_kelamin' => 'Laki-laki',
                'pendidikan_terakhir' => 'D3',
                'tanggal_lahir' => '1999-04-12',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_pegawai' => 'Maya Lestari',
                'jenis_kelamin' => 'Perempuan',
                'pendidikan_terakhir' => 'S1',
                'tanggal_lahir' => '1997-09-18',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_pegawai' => 'Fajar Nugroho',
                'jenis_kelamin' => 'Laki-laki',
                'pendidikan_terakhir' => 'SMP',
                'tanggal_lahir' => '1989-02-25',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_pegawai' => 'Nabila Putri',
                'jenis_kelamin' => 'Perempuan',
                'pendidikan_terakhir' => 'S3',
                'tanggal_lahir' => '1985-06-07',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_pegawai' => 'Rian Hidayat',
                'jenis_kelamin' => 'Laki-laki',
                'pendidikan_terakhir' => 'SD',
                'tanggal_lahir' => '2003-12-03',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}