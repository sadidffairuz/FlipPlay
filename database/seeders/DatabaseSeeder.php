<?php
namespace Database\Seeders;
use App\Models\Anime;
use App\Models\Content;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user=User::updateOrCreate(['email'=>'demo@flipplay.test'],['name'=>'FlipPlay Demo','password'=>Hash::make('password'),'role'=>'user']);
        User::updateOrCreate(['email'=>'creator@flipplay.test'],['name'=>'FlipPlay Creator','password'=>Hash::make('password'),'role'=>'creator']);
        $creator=User::where('email','creator@flipplay.test')->first();
        $items=[
        ['external_id'=>'52991','title'=>'Frieren: Beyond Journey’s End','creator'=>'Madhouse','episodes'=>28,'genre'=>'Adventure, Drama, Fantasy','score'=>9.3,'year'=>2023,'image_url'=>'https://cdn.myanimelist.net/images/anime/1015/138006l.webp','mal_url'=>'https://myanimelist.net/anime/52991'],
        ['external_id'=>'20583','title'=>'Haikyu!!','creator'=>'Production I.G','episodes'=>25,'genre'=>'Sports, Comedy','score'=>8.4,'year'=>2014,'image_url'=>'https://cdn.myanimelist.net/images/anime/7/76014l.webp','mal_url'=>'https://myanimelist.net/anime/20583'],
        ['external_id'=>'33352','title'=>'Violet Evergarden','creator'=>'Kyoto Animation','episodes'=>13,'genre'=>'Drama, Fantasy','score'=>8.6,'year'=>2018,'image_url'=>'https://cdn.myanimelist.net/images/anime/1795/95088l.webp','mal_url'=>'https://myanimelist.net/anime/33352'],
        ['external_id'=>'50265','title'=>'Spy x Family','creator'=>'Wit Studio / CloverWorks','episodes'=>12,'genre'=>'Action, Comedy','score'=>8.5,'year'=>2022,'image_url'=>'https://cdn.myanimelist.net/images/anime/1441/122795l.webp','mal_url'=>'https://myanimelist.net/anime/50265'],
        ['external_id'=>'35839','title'=>'A Place Further Than the Universe','creator'=>'Madhouse','episodes'=>13,'genre'=>'Adventure, Drama','score'=>8.5,'year'=>2018,'image_url'=>'https://cdn.myanimelist.net/images/anime/1001/1001l.webp','mal_url'=>'https://myanimelist.net/anime/35839'],
        ['external_id'=>'9253','title'=>'Steins;Gate','creator'=>'White Fox','episodes'=>24,'genre'=>'Drama, Sci-Fi, Suspense','score'=>9.1,'year'=>2011,'image_url'=>'https://cdn.myanimelist.net/images/anime/5/73199l.webp','mal_url'=>'https://myanimelist.net/anime/9253'],
        ['external_id'=>'1','title'=>'Cowboy Bebop','creator'=>'Sunrise','episodes'=>26,'genre'=>'Action, Sci-Fi','score'=>8.8,'year'=>1998,'image_url'=>'https://cdn.myanimelist.net/images/anime/4/19644l.webp','mal_url'=>'https://myanimelist.net/anime/1'],
        ['external_id'=>'16498','title'=>'Attack on Titan','creator'=>'Wit Studio','episodes'=>25,'genre'=>'Action, Drama','score'=>8.5,'year'=>2013,'image_url'=>'https://cdn.myanimelist.net/images/anime/10/47347l.webp','mal_url'=>'https://myanimelist.net/anime/16498']
        ];
        foreach($items as $item) Anime::updateOrCreate(['external_id'=>$item['external_id']],$item);
        $contents=[
          ['media_type'=>'anime','title'=>'Frieren: Beyond Journey’s End','synopsis'=>'Perjalanan setelah petualangan besar berakhir.','creator'=>'Madhouse','genres'=>['Adventure','Drama','Fantasy'],'episodes'=>28,'status'=>'completed','score'=>9.3,'release_year'=>2023],
          ['media_type'=>'manga','title'=>'Blue Period','synopsis'=>'Seorang siswa menemukan makna seni dan ambisinya.','creator'=>'Tsubasa Yamaguchi','genres'=>['Drama','Coming of Age'],'chapters'=>70,'status'=>'ongoing','score'=>8.2,'release_year'=>2017],
          ['media_type'=>'manhwa','title'=>'Solo Leveling','synopsis'=>'Pemburu terlemah memperoleh kesempatan untuk berkembang.','creator'=>'Chugong / DUBU','genres'=>['Action','Fantasy'],'chapters'=>200,'status'=>'completed','score'=>8.8,'release_year'=>2018],
          ['media_type'=>'comic','title'=>'The Sandman','synopsis'=>'Fantasi gelap tentang dunia mimpi dan para Endless.','creator'=>'Neil Gaiman','genres'=>['Fantasy','Drama'],'chapters'=>75,'status'=>'completed','score'=>8.7,'release_year'=>1989],
          ['media_type'=>'light_novel','title'=>'Ascendance of a Bookworm','synopsis'=>'Pecinta buku berusaha menciptakan buku di dunia baru.','creator'=>'Miya Kazuki','genres'=>['Fantasy','Slice of Life'],'chapters'=>33,'status'=>'completed','score'=>8.5,'release_year'=>2013],
          ['media_type'=>'donghua','title'=>'Link Click','synopsis'=>'Dua sahabat memasuki foto untuk mengungkap kisah masa lalu.','creator'=>'Studio LAN','genres'=>['Mystery','Drama'],'episodes'=>11,'status'=>'completed','score'=>8.7,'release_year'=>2021]
        ];
        foreach($contents as $content) Content::updateOrCreate(['title'=>$content['title']],$content+['created_by'=>$creator->id]);
    }
}
