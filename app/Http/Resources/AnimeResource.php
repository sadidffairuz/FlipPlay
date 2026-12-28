<?php
namespace App\Http\Resources;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
class AnimeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return ['id'=>$this->id,'external_id'=>$this->external_id,'title'=>$this->title,'creator'=>$this->creator,
            'episodes'=>$this->episodes,'genre'=>$this->genre,'score'=>$this->score,'year'=>$this->year,
            'image_url'=>$this->image_url,'mal_url'=>$this->mal_url,
            'watchlisted'=>isset($this->watchlisted) ? (bool)$this->watchlisted : null,
            'users'=>$this->whenLoaded('users', fn()=> $this->users->pluck('id')),
            'created_at'=>$this->created_at,'updated_at'=>$this->updated_at];
    }
}
