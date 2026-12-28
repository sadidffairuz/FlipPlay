<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Content extends Model
{
 protected $fillable = ['media_type','title','synopsis','creator','genres','episodes','chapters','status','score','release_year','cover_path','external_url','created_by'];
 protected function casts(): array { return ['genres'=>'array','episodes'=>'integer','chapters'=>'integer','score'=>'decimal:1','release_year'=>'integer']; }
 public function creatorUser(): BelongsTo { return $this->belongsTo(User::class,'created_by'); }
}
