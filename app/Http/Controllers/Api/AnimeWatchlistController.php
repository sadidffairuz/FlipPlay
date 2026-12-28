<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Resources\AnimeResource;
use App\Models\Anime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class AnimeWatchlistController extends Controller
{
 public function index(Request $request) { return AnimeResource::collection($request->user()->animes()->orderBy('title')->paginate(50)); }
 public function store(Request $request, Anime $anime) {
  $user=$request->user();
  $attached=DB::transaction(function() use($user,$anime) { $user->newQuery()->whereKey($user->id)->lockForUpdate()->first(); if($user->animes()->whereKey($anime->id)->exists()) return false; $user->animes()->attach($anime->id); return true; });
  return $attached?response()->json(['message'=>'Anime ditambahkan ke watchlist.','data'=>new AnimeResource($anime)],201):response()->json(['message'=>'Anime sudah ada di watchlist.'],409);
 }
 public function destroy(Request $request, Anime $anime) { $removed=$request->user()->animes()->detach($anime->id); return $removed?response()->json(['message'=>'Anime dihapus dari watchlist.']):response()->json(['message'=>'Anime tidak ada di watchlist.'],404); }
}
