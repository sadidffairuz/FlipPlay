<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContentRequest;
use App\Http\Resources\ContentResource;
use App\Models\Content;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class ContentController extends Controller
{
 public function index(Request $request) {
  $q=Content::query()->with('creatorUser');
  if($request->filled('type')) $q->where('media_type',$request->string('type'));
  if($request->filled('search')) $q->where('title','like','%'.$request->string('search').'%');
  if($request->filled('genre')) $q->whereJsonContains('genres',$request->string('genre')->toString());
  return ContentResource::collection($q->latest()->paginate(min($request->integer('per_page',24),100)));
 }
 public function show(Content $content) { return new ContentResource($content->load('creatorUser')); }
 public function store(StoreContentRequest $request) {
  $data=$request->validated();
  if($request->hasFile('cover')) $data['cover_path']=$request->file('cover')->store('covers','public');
  unset($data['cover']); $data['created_by']=$request->user()->id;
  $content=Content::create($data)->load('creatorUser');
  return (new ContentResource($content))->response()->setStatusCode(201);
 }
 public function update(StoreContentRequest $request, Content $content) {
  abort_unless($request->user()->role==='admin' || (int)$content->created_by===(int)$request->user()->id,403,'Kamu hanya dapat mengubah konten milikmu sendiri.');
  $data=$request->validated();
  if($request->hasFile('cover')) { if($content->cover_path) Storage::disk('public')->delete($content->cover_path); $data['cover_path']=$request->file('cover')->store('covers','public'); }
  unset($data['cover']); $content->update($data);
  return new ContentResource($content->fresh()->load('creatorUser'));
 }
 public function destroy(Request $request, Content $content) { abort_unless($request->user()->role==='admin' || (int)$content->created_by===(int)$request->user()->id,403,'Kamu hanya dapat menghapus konten milikmu sendiri.'); if($content->cover_path) Storage::disk('public')->delete($content->cover_path); $content->delete(); return response()->json(['message'=>'Konten berhasil dihapus.']); }
 public function myContents(Request $request) { return ContentResource::collection(Content::with('creatorUser')->where('created_by',$request->user()->id)->latest()->paginate(50)); }
}
