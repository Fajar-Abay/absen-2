<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        //   $jurusans = [
        //     'PPLG' => 'Pengembangan Perangkat Lunak dan Gim',
        //     'AKL' => 'Akuntasi dan Laba',
        //     'PM' => 'Pemasaran',
        //     'MPLB' => 'Manajemen Perkantoran dan Layanan Bisnis',
        // ];

        // // Insert jurusan dan simpan ID
        // $jurusanIds = [];
        // foreach ($jurusans as $singkatan => $nama) {
        //     $id = DB::table('jurusans')->insertGetId([
        //         'nama_jurusan' => $nama,
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ]);
        //     $jurusanIds[$singkatan] = $id;
        // }

        // // Buat kelas 10-12, sub_kelas 1-4 untuk setiap jurusan
        // foreach ($jurusanIds as $singkatan => $id_jurusan) {
        //     for ($tingkat = 10; $tingkat <= 12; $tingkat++) {
        //         for ($sub = 1; $sub <= 4; $sub++) {
        //             DB::table('kelas')->insert([
        //                 'tingkat' => $tingkat,
        //                 'jurusan_id' => $id_jurusan,
        //                 'sub_kelas' => $sub,
        //                 'created_at' => now(),
        //                 'updated_at' => now(),
        //             ]);
        //         }
        //     }
        // }

        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Fajar Bayu Saputra',
            'email' => 'fajar@example.com',
            "password" => Hash::make("fajar123"),
            "type" => "siswa",
            "nisn" => 123456789
        ]);
    }
}
