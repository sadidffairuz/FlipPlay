<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    protected $fillable = ['name', 'email', 'password', 'role'];
    protected $hidden = ['password', 'remember_token'];
    protected function casts(): array { return ['email_verified_at' => 'datetime', 'password' => 'hashed']; }
    public function getJWTIdentifier(): mixed { return $this->getKey(); }
    public function getJWTCustomClaims(): array { return ['role' => $this->role]; }
    public function contents(): HasMany { return $this->hasMany(Content::class, 'created_by'); }
    public function watchlist(): BelongsToMany { return $this->belongsToMany(Content::class, 'content_user')->withTimestamps(); }
    // Relasi lama Modul 4 tetap dipertahankan.
    public function animes(): BelongsToMany { return $this->belongsToMany(Anime::class)->withTimestamps(); }
}
