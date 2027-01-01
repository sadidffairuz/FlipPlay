<?php
namespace App\Http\Controllers;

use App\Http\Requests\MediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller {
    public function index(Request $r) {
        $q = Media::with('creator')->latest('id');
        if ($r->filled('search')) $q->where('title', 'like', '%'.$r->search.'%');
        return MediaResource::collection($q->get());
    }
    public function show(Media $media) { return new MediaResource($media->load('creator')); }
    public function store(MediaRequest $r) {
        $data = $r->safe()->except('file');
        if ($r->hasFile('file')) $data['file_path'] = $r->file('file')->store('covers', 'public');
        $media = Media::create($data + ['user_id' => $r->user()->id]);
        return (new MediaResource($media))->response()->setStatusCode(201);
    }
    public function update(MediaRequest $r, Media $media) {
        $data = $r->safe()->except('file');
        if ($r->hasFile('file')) {
            if ($media->file_path) Storage::disk('public')->delete($media->file_path);
            $data['file_path'] = $r->file('file')->store('covers', 'public');
        }
        $media->update($data);
        return new MediaResource($media);
    }
    public function destroy(Media $media) {
        if ($media->file_path) Storage::disk('public')->delete($media->file_path);
        $media->delete();
        return response()->json(['message' => 'Media dihapus']);
    }
}
