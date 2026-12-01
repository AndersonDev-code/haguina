<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ArtistProfile;
use Illuminate\Database\Seeder;

class DemoArtistSeeder extends Seeder
{
    public function run(): void
    {
        // Créer ou retrouver le compte artiste
        $artist = User::updateOrCreate(
            ['email' => 'artiste@haguina.com'],
            [
                'name' => 'Artiste Haguina',
                'password' => 'Haguina@2026',
                'role' => 'artist',
                'country' => 'Tchad',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        // Créer son profil artiste
        ArtistProfile::updateOrCreate(
            ['user_id' => $artist->id],
            [
                'stage_name' => 'Artiste Haguina',
                'slug' => 'artiste-haguina',
                'biography' => 'Artiste de démonstration de la plateforme Haguina.',
                'city' => 'N’Djamena',
                'country' => 'Tchad',
                'is_verified' => false,
            ]
        );
    }
}
