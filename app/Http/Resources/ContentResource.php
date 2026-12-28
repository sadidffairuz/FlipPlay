<?php
namespace App\Http\Resources;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
class ContentResource extends JsonResource
{
 public function toArray(Request $request): array { return [
  'id'=>$this->id,'media_type'=>$this->media_type,'title'=>$this->title,'synopsis'=>$this->synopsis,'creator'=>$this->creator,
  'genres'=>$this->genres ?? [],'episodes'=>$this->episodes,'chapters'=>$this->chapters,'status'=>$this->status,
  'score'=>$this->score,'release_year'=>$this->release_year,'cover_path'=>$this->cover_path,
  'cover_url'=>$this->cover_path ? Storage::disk('public')->url($this->cover_path) : null,
  'external_url'=>$this->external_url,'created_by'=>$this->created_by,
  'creator_user'=>$this->whenLoaded('creatorUser', fn()=>['id'=>$this->creatorUser?->id,'name'=>$this->creatorUser?->name]),
  'created_at'=>$this->created_at,'updated_at'=>$this->updated_at
 ]; }
}
