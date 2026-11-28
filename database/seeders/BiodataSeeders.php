<?php

namespace Database\Seeders;

use App\Models\Biodata;
use Illuminate\Database\Seeder;

class BiodataSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'nama' => 'Contoh Mahasiswa 1',
                'nim' => '24010410001',
                'deskripsi' => 'Data awal dari Seeder dengan foto URL internet.',
                'foto' => 'https://picsum.photos/seed/mhs1/600/600',
            ],
            [
                'nama' => 'Contoh Mahasiswa 2',
                'nim' => '24010410002',
                'deskripsi' => 'Data awal kedua dari Seeder dengan foto URL internet.',
                'foto' => 'https://picsum.photos/seed/mhs2/600/600',
            ],
        ];

        foreach ($items as $item) {
            Biodata::updateOrCreate(
                ['nim' => $item['nim']],
                $item
            );
        }
    }
}