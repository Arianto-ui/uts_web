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
                'foto' => 'https://static.wikia.nocookie.net/naruto/images/7/70/Naruto_newshot.jpg/revision/latest?cb=20141107130405&path-prefix=id',
            ],
            [
                'nama' => 'Contoh Mahasiswa 2',
                'nim' => '24010410002',
                'deskripsi' => 'Data awal kedua dari Seeder dengan foto URL internet.',
                'foto' => 'https://static.wikia.nocookie.net/naruto/images/2/21/Sasuke_Part_1.png/revision/latest/scale-to-width-down/1200?cb=20170716092103',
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