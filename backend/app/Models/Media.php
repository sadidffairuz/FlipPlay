<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model {
    protected $table = 'media';
    protected $fillable = ['user_id', 'title', 'type', 'genre', 'aura', 'description', 'file_path'];
    public function creator() { return $this->belongsTo(User::class, 'user_id'); }
}
