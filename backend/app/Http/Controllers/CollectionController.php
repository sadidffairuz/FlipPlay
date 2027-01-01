<?php
namespace App\Http\Controllers;

use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\Request;

class CollectionController extends Controller {
    public function index(Request $r) { return MediaResource::collection($r->user()->collection()->get()); }
    public function store(Request $r, Media $media) {
        $result = $r->user()->collection()->syncWithoutDetaching($media->id);
        if (! $result['attached']) return response()->json(['message' => 'Sudah ada di koleksi'], 409);
        return response()->json(['message' => 'Ditambahkan ke koleksi'], 201);
    }
    public function destroy(Request $r, Media $media) {
        if (! $r->user()->collection()->detach($media->id)) return response()->json(['message' => 'Tidak ada di koleksi'], 404);
        return response()->json(['message' => 'Dihapus dari koleksi']);
    }
}
