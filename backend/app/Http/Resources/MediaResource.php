<?php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MediaResource extends JsonResource {
    public function toArray($request): array {
        return [
            'id' => $this->id, 'title' => $this->title, 'type' => $this->type,
            'genre' => $this->genre, 'aura' => $this->aura, 'description' => $this->description,
            'file_url' => $this->file_path ? asset('storage/'.$this->file_path) : null,
            'creator' => $this->whenLoaded('creator', fn () => $this->creator->name),
        ];
    }
}
