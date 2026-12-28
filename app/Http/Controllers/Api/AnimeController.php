<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAnimeRequest;
use App\Http\Resources\AnimeResource;
use App\Models\Anime;
use Illuminate\Http\Request;
class AnimeController extends Controller
{
    public function index(Request $request)
    {
        $query=Anime::query();
        if ($request->filled('search')) $query->where('title','like','%'.$request->string('search')->toString().'%');
        if ($request->filled('aura')) {
            $aura=$request->string('aura')->toString();
            if ($aura==='energy') $query->where(function($q){$q->where('genre','like','%Action%')->orWhere('genre','like','%Adventure%')->orWhere('genre','like','%Sports%');});
            elseif ($aura==='melancholy') $query->where(function($q){$q->where('genre','like','%Drama%')->orWhere('genre','like','%Romance%');});
            elseif ($aura==='binge') $query->whereBetween('episodes',[1,26]);
        }
        return AnimeResource::collection($query->orderBy('title')->paginate($request->integer('per_page',50)));
    }
    public function store(StoreAnimeRequest $request) { $anime=Anime::create($request->validated()); return (new AnimeResource($anime))->response()->setStatusCode(201); }
    public function show(Anime $anime) { return new AnimeResource($anime->load('users')); }
    public function update(StoreAnimeRequest $request, Anime $anime) { $anime->update($request->validated()); return new AnimeResource($anime->fresh()); }
    public function destroy(Anime $anime) { $anime->delete(); return response()->json(['message'=>'Anime berhasil dihapus.']); }
}
