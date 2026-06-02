<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seeder User Siswa
        $siswaUser = User::create([
            'name' => 'Siswa Test',
            'email' => 'siswa@gmail.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'siswa',
        ]);

        // Seeder Detail Siswa
        \App\Models\Siswa::create([
            'user_id' => $siswaUser->id,
            'nama' => 'Siswa Test',
            'nis' => '12345',
            'kelas' => 'XII RPL 1',
            'absen' => '01',
        ]);

        // Seeder User Guru
        $guruUser = User::create([
            'name' => 'Guru Test',
            'email' => 'guru@gmail.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'guru',
        ]);

        // Seeder Detail Guru
        \App\Models\Guru::create([
            'user_id' => $guruUser->id,
            'nama' => 'Guru Test',
            'nip' => '67890',
            'no_hp' => '081234567890',
        ]);
    }
}
