<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class GenreSeeder extends Seeder
{
    public function run(): void
    {
        $genres = [
            'Afrobeat',
            'Afropop',
            'Hip-hop / Rap',
            'R&B / Soul',
            'Gospel',
            'Zouk',
            'Reggae',
            'Dancehall',
            'Pop',
            'Jazz',
            'Musique traditionnelle tchadienne',
            'Musique traditionnelle africaine',
            'Musique urbaine',
            'Variété',
        ];

        foreach ($genres as $position => $name) {
            Genre::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'is_active' => true,
                    'position' => $position + 1,
                ]
            );
        }
    }
}
