<?php
namespace Database\Seeders;

use App\Models\{Media, User};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        $c = User::forceCreate(['name' => 'Creator', 'email' => 'creator@flipplay.test', 'password' => 'password123', 'role' => 'creator']);
        User::forceCreate(['name' => 'User', 'email' => 'user@flipplay.test', 'password' => 'password123', 'role' => 'user']);
        foreach ([
            ['Haikyuu', 'anime', 'Sports', 'High Energy', 'Tim voli SMA yang diremehkan berjuang kembali ke tingkat nasional.'],
            ['Your Lie in April', 'anime', 'Music', 'Melancholy', 'Pianis muda menemukan lagi musiknya lewat seorang pemain biola.'],
            ['One Piece', 'manga', 'Adventure', 'Binge Mode', 'Petualangan bajak laut mencari harta legendaris.'],
            ['Demon Slayer', 'anime', 'Action', 'High Energy', 'Seorang kakak berburu iblis demi menyelamatkan adiknya.'],
            ['Reply 1988', 'drama', 'Slice of Life', 'Melancholy', 'Lima keluarga bertetangga dan masa remaja yang hangat.'],
            ['Attack on Titan', 'anime', 'Action', 'Binge Mode', 'Umat manusia bertahan di balik tembok dari para raksasa.'],
            ['Blue Lock', 'manga', 'Sports', 'High Energy', 'Ratusan penyerang bersaing menjadi striker terbaik.'],
            ['Goblin', 'drama', 'Fantasy', 'Melancholy', 'Kisah fantasi tentang penjaga abadi, takdir, dan pertemuan.'],
        ] as [$title, $type, $genre, $aura, $description]) {
            Media::create(compact('title', 'type', 'genre', 'aura', 'description') + ['user_id' => $c->id]);
        }
    }
}
