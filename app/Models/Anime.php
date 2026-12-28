<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
class Anime extends Model
{
    protected $fillable = ['external_id','title','creator','episodes','genre','score','year','image_url','mal_url'];
    protected function casts(): array { return ['episodes'=>'integer','score'=>'decimal:1','year'=>'integer']; }
    public function users(): BelongsToMany { return $this->belongsToMany(User::class)->withTimestamps(); }
}
