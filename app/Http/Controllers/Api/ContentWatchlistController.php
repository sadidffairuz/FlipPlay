<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Resources\ContentResource;
use App\Models\Content;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class ContentWatchlistController extends Controller
{
 public function index(Request $request) { return ContentResource::collection($request->user()->watchlist()->with('creatorUser')->latest('contents.created_at')->paginate(50)); }
 public function store(Request $request, Content $content) { $user=$request->user(); $added=DB::transaction(function() use($user,$content) { $user->newQuery()->whereKey($user->id)->lockForUpdate()->first(); if($user->watchlist()->whereKey($content->id)->exists()) return false; $user->watchlist()->attach($content->id); return true; }); if(!$added) return response()->json(['message'=>'Konten sudah ada di daftar tersimpan.'],409); return response()->json(['message'=>'Konten disimpan.','data'=>new ContentResource($content)],201); }
 public function destroy(Request $request, Content $content) { $count=$request->user()->watchlist()->detach($content->id); return $count?response()->json(['message'=>'Konten dihapus dari daftar.']):response()->json(['message'=>'Konten tidak ditemukan di daftar.'],404); }
}
