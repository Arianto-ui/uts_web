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
                'nama' => 'Arianto',
                'nim' => '24010410006',
                'deskripsi' => 'merupakan master dari uts ini dengan tugas membuat front-end dan mengirimkanya ke grup.',
                'foto' => 'https://assets.goal.com/images/v3/bltd58c4d60ecd9275e/GOAL_-_Blank_WEB_-_Facebook_-_2023-06-13T135350.847.png?auto=webp&format=pjpg&width=3840&quality=60',
            ],
            [
                'nama' => 'Muhammad Riza Saputra Idris',
                'nim' => '24010410020',
                'deskripsi' => 'Saya merupakan pegawai dan mempunyai tugas mengerjakan back-end pada UTS ini',
                'foto' => 'https://static.independent.co.uk/s3fs-public/thumbnails/image/2016/07/10/20/cristiano-ronaldo2.jpg?width=1200&height=1200&fit=crop',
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