<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Prodi;

class ProdiSeeder extends Seeder
{
    /**
     * Jalankan seeder prodi.
     */
    public function run(): void
    {
        $prodis = [
            ['kode_prodi' => 'MPI', 'nama_prodi' => 'Manajemen Pendidikan Islam'],
            ['kode_prodi' => 'EKS', 'nama_prodi' => 'Ekonomi Syariah'],
            ['kode_prodi' => 'PBS', 'nama_prodi' => 'Perbankan Syariah'],
            ['kode_prodi' => 'AKS', 'nama_prodi' => 'Akuntansi Syariah'],
        ];

        foreach ($prodis as $prodi) {
            Prodi::updateOrCreate(
                ['kode_prodi' => $prodi['kode_prodi']],
                ['nama_prodi' => $prodi['nama_prodi']]
            );
        }
    }
}
