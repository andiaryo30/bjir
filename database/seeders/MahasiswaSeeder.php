<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use App\Models\Prodi;
use App\Models\User;
use Illuminate\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::where('username', 'mahasiswa')->first();
        $prodi = Prodi::first();

        if (! $user || ! $prodi) {
            return;
        }

        Mahasiswa::updateOrCreate(
            ['user_id' => $user->id],
            [
                'nim' => 'NIM001',
                'nama' => 'Mahasiswa Satu',
                'email' => 'mahasiswa@example.com',
                'prodi_id' => $prodi->id,
                'angkatan' => '2025',
                'status' => 'aktif',
            ]
        );
    }
}
