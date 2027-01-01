<?php
namespace Database\Seeders;

use App\Models\{Media, User};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        $c = User::forceCreate(['name' => 'Creator', 'email' => 'creator@flipplay.test', 'password' => 'password123', 'role' => 'creator']);
        User::forceCreate(['name' => 'User', 'email' => 'user@flipplay.test', 'password' => 'password123', 'role' => 'user']);
        foreach ([
            ['Solo Leveling', 'anime', 'Action', 'High Energy', 'Semangat, laga, dan adrenalin yang nggak kasih jeda.'],
            ['Demon Slayer', 'anime', 'Action', 'High Energy', 'Semangat, laga, dan adrenalin yang nggak kasih jeda.'],
            ['Jujutsu Kaisen', 'anime', 'Supernatural', 'High Energy', 'Semangat, laga, dan adrenalin yang nggak kasih jeda.'],
            ['Haikyuu', 'anime', 'Sports', 'High Energy', 'Semangat, laga, dan adrenalin yang nggak kasih jeda.'],
            ['Chainsaw Man', 'anime', 'Action', 'High Energy', 'Semangat, laga, dan adrenalin yang nggak kasih jeda.'],
            ['My Hero Academia', 'anime', 'Superhero', 'High Energy', 'Semangat, laga, dan adrenalin yang nggak kasih jeda.'],
            ['Blue Lock', 'manga', 'Sports', 'High Energy', 'Semangat, laga, dan adrenalin yang nggak kasih jeda.'],
            ['Naruto', 'anime', 'Adventure', 'High Energy', 'Semangat, laga, dan adrenalin yang nggak kasih jeda.'],
            ['Kaiju No. 8', 'manga', 'Action', 'High Energy', 'Semangat, laga, dan adrenalin yang nggak kasih jeda.'],
            ['Dandadan', 'manga', 'Supernatural', 'High Energy', 'Semangat, laga, dan adrenalin yang nggak kasih jeda.'],
            ['Your Lie in April', 'anime', 'Music', 'Melancholy', 'Cerita pelan yang hangat sekaligus bikin sesak.'],
            ['Violet Evergarden', 'anime', 'Drama', 'Melancholy', 'Cerita pelan yang hangat sekaligus bikin sesak.'],
            ['Your Name', 'anime', 'Romance', 'Melancholy', 'Cerita pelan yang hangat sekaligus bikin sesak.'],
            ['Frieren', 'anime', 'Fantasy', 'Melancholy', 'Cerita pelan yang hangat sekaligus bikin sesak.'],
            ['A Silent Voice', 'anime', 'Drama', 'Melancholy', 'Cerita pelan yang hangat sekaligus bikin sesak.'],
            ['Anohana', 'anime', 'Drama', 'Melancholy', 'Cerita pelan yang hangat sekaligus bikin sesak.'],
            ['Oyasumi Punpun', 'manga', 'Psychological', 'Melancholy', 'Cerita pelan yang hangat sekaligus bikin sesak.'],
            ['Clannad After Story', 'anime', 'Drama', 'Melancholy', 'Cerita pelan yang hangat sekaligus bikin sesak.'],
            ['Reply 1988', 'drama', 'Slice of Life', 'Melancholy', 'Cerita pelan yang hangat sekaligus bikin sesak.'],
            ['My Mister', 'drama', 'Drama', 'Melancholy', 'Cerita pelan yang hangat sekaligus bikin sesak.'],
            ['One Piece', 'manga', 'Adventure', 'Binge Mode', 'Sekali mulai, susah berhenti sampai pagi.'],
            ['Attack on Titan', 'anime', 'Action', 'Binge Mode', 'Sekali mulai, susah berhenti sampai pagi.'],
            ['Death Note', 'anime', 'Thriller', 'Binge Mode', 'Sekali mulai, susah berhenti sampai pagi.'],
            ['Hunter x Hunter', 'anime', 'Adventure', 'Binge Mode', 'Sekali mulai, susah berhenti sampai pagi.'],
            ['Fullmetal Alchemist Brotherhood', 'anime', 'Fantasy', 'Binge Mode', 'Sekali mulai, susah berhenti sampai pagi.'],
            ['Vinland Saga', 'manga', 'Historical', 'Binge Mode', 'Sekali mulai, susah berhenti sampai pagi.'],
            ['Berserk', 'manga', 'Dark Fantasy', 'Binge Mode', 'Sekali mulai, susah berhenti sampai pagi.'],
            ['Steins Gate', 'anime', 'Sci-Fi', 'Binge Mode', 'Sekali mulai, susah berhenti sampai pagi.'],
            ['Spy x Family', 'anime', 'Comedy', 'Binge Mode', 'Sekali mulai, susah berhenti sampai pagi.'],
            ['Monster', 'manga', 'Thriller', 'Binge Mode', 'Sekali mulai, susah berhenti sampai pagi.'],
            ['Vincenzo', 'drama', 'Crime', 'Binge Mode', 'Sekali mulai, susah berhenti sampai pagi.'],
            ['Signal', 'drama', 'Mystery', 'Binge Mode', 'Sekali mulai, susah berhenti sampai pagi.'],
        ] as [$title, $type, $genre, $aura, $description]) {
            Media::create(compact('title', 'type', 'genre', 'aura', 'description') + ['user_id' => $c->id]);
        }
    }
}
