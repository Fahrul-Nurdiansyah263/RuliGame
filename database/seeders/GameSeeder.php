<?php

namespace Database\Seeders;

use App\Models\Game;
use Illuminate\Database\Seeder;

class GameSeeder extends Seeder
{
    public function run(): void
    {
        $games = [
            [
                'name'        => 'Elden Ring',
                'description' => 'Open-world action RPG dari FromSoftware. Jelajahi dunia The Lands Between yang luas dan hadapi berbagai boss mematikan.',
                'price'       => 499000,
                'genre'       => 'Action RPG',
                'platform'    => 'PC',
                'thumbnail'   => 'https://cdn.cloudflare.steamstatic.com/steam/apps/1245620/header.jpg',
            ],
            [
                'name'        => 'God of War Ragnarök',
                'description' => 'Kratos dan Atreus menghadapi Fimbulwinter dan ancaman Ragnarök dalam petualangan epik Norse mythology.',
                'price'       => 699000,
                'genre'       => 'Action Adventure',
                'platform'    => 'PS5',
                'thumbnail'   => 'https://cdn.cloudflare.steamstatic.com/steam/apps/2322010/header.jpg',
            ],
            [
                'name'        => 'Halo Infinite',
                'description' => 'Master Chief kembali beraksi melawan ancaman baru. Campaign open-world pertama dalam seri Halo.',
                'price'       => 399000,
                'genre'       => 'FPS',
                'platform'    => 'Xbox',
                'thumbnail'   => 'https://cdn.cloudflare.steamstatic.com/steam/apps/1240440/header.jpg',
            ],
            [
                'name'        => 'Cyberpunk 2077',
                'description' => 'RPG futuristik di kota Night City. Jadi V, seorang mercenary yang berjuang untuk bertahan hidup di dunia dystopia.',
                'price'       => 349000,
                'genre'       => 'RPG',
                'platform'    => 'PC',
                'thumbnail'   => 'https://cdn.cloudflare.steamstatic.com/steam/apps/1091500/header.jpg',
            ],
            [
                'name'        => 'Spider-Man 2',
                'description' => 'Peter Parker dan Miles Morales bekerja sama menghadapi ancaman terbesar yang pernah melanda New York City.',
                'price'       => 749000,
                'genre'       => 'Action Adventure',
                'platform'    => 'PS5',
                'thumbnail'   => 'https://cdn.cloudflare.steamstatic.com/steam/apps/2119490/header.jpg',
            ],
            [
                'name'        => 'Forza Horizon 5',
                'description' => 'Racing game open-world terbaik dengan latar Meksiko. Koleksi ratusan mobil dan ikuti berbagai event seru.',
                'price'       => 449000,
                'genre'       => 'Racing',
                'platform'    => 'Xbox',
                'thumbnail'   => 'https://cdn.cloudflare.steamstatic.com/steam/apps/1551360/header.jpg',
            ],
            [
                'name'        => 'Hollow Knight',
                'description' => 'Metroidvania indie dengan dunia bawah tanah yang gelap dan indah. Eksplorasi kerajaan serangga yang penuh misteri.',
                'price'       => 99000,
                'genre'       => 'Metroidvania',
                'platform'    => 'PC',
                'thumbnail'   => 'https://cdn.cloudflare.steamstatic.com/steam/apps/367520/header.jpg',
            ],
            [
                'name'        => 'Hogwarts Legacy',
                'description' => 'Rasakan kehidupan sebagai siswa Hogwarts di abad ke-19. Pelajari sihir, jelajahi kastil, dan ungkap misteri kuno.',
                'price'       => 599000,
                'genre'       => 'Action RPG',
                'platform'    => 'PS5',
                'thumbnail'   => 'https://cdn.cloudflare.steamstatic.com/steam/apps/990080/header.jpg',
            ],
            [
                'name'        => 'Stardew Valley',
                'description' => 'Farming simulator yang menenangkan. Bangun kebun impianmu, berteman dengan warga desa, dan temukan rahasia lembah.',
                'price'       => 79000,
                'genre'       => 'Simulation',
                'platform'    => 'PC',
                'thumbnail'   => 'https://cdn.cloudflare.steamstatic.com/steam/apps/413150/header.jpg',
            ],
            [
                'name'        => 'Starfield',
                'description' => 'RPG luar angkasa dari Bethesda. Jelajahi lebih dari 1000 planet dan tulis ceritamu sendiri di antara bintang-bintang.',
                'price'       => 549000,
                'genre'       => 'RPG',
                'platform'    => 'Xbox',
                'thumbnail'   => 'https://cdn.cloudflare.steamstatic.com/steam/apps/1716740/header.jpg',
            ],
        ];

        foreach ($games as $game) {
            Game::create($game);
        }
    }
}