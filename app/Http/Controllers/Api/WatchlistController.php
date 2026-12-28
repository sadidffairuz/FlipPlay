<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Resources\AnimeResource;
use App\Models\Anime;
use App\Models\User;
use Illuminate\Http\JsonResponse;
class WatchlistController extends Controller
{
    // Demo pembelajaran: semua request memakai user ID 1 dari DatabaseSeeder. Ganti dengan auth saat dikembangkan.
    private function demoUser(): User { return User::findOrFail(1); }
    public function index() { $user=$this->demoUser(); return AnimeResource::collection($user->animes()->orderBy('title')->paginate(50)); }
    public function store(Anime $anime): JsonResponse
    {
        $user=$this->demoUser();
        if ($user->animes()->whereKey($anime->id)->exists()) return response()->json(['message'=>'Anime sudah ada di watchlist.'],409);
        $user->animes()->attach($anime->id);
        return response()->json(['message'=>'Anime berhasil ditambahkan ke watchlist.','data'=>new AnimeResource($anime)],201);
    }
    public function destroy(Anime $anime): JsonResponse
    {
        $detached=$this->demoUser()->animes()->detach($anime->id);
        return $detached ? response()->json(['message'=>'Anime dihapus dari watchlist.']) : response()->json(['message'=>'Anime tidak ditemukan di watchlist.'],404);
    }
}
