<?php
namespace Tests\Feature;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
class FlipPlayApiTest extends TestCase
{
 use RefreshDatabase;
 public function test_public_catalog_is_available(): void { $this->getJson('/api/contents')->assertOk()->assertJsonStructure(['data']); }
 public function test_register_always_creates_user_role_and_returns_jwt(): void { $this->postJson('/api/auth/register',['name'=>'Test User','email'=>'test@example.com','password'=>'password123','password_confirmation'=>'password123'])->assertCreated()->assertJsonPath('user.role','user')->assertJsonStructure(['access_token']); }
 public function test_user_cannot_access_creator_studio(): void { $user=User::create(['name'=>'Reader','email'=>'reader@example.com','password'=>'password123','role'=>'user']); $token=auth('api')->login($user); $this->withHeader('Authorization','Bearer '.$token)->getJson('/api/creator/contents')->assertForbidden(); }
 public function test_creator_can_upload_and_publish_content(): void { Storage::fake('public'); $creator=User::create(['name'=>'Creator','email'=>'creator@example.com','password'=>'password123','role'=>'creator']); $token=auth('api')->login($creator); $this->withHeader('Authorization','Bearer '.$token)->post('/api/contents',['media_type'=>'manga','title'=>'Test Manga','genres'=>['Drama'],'cover'=>UploadedFile::fake()->image('cover.jpg')],['Accept'=>'application/json'])->assertCreated()->assertJsonPath('data.title','Test Manga')->assertJsonStructure(['data'=>['cover_url']]); }
 public function test_creator_can_manage_legacy_anime_crud(): void { $creator=User::create(['name'=>'Creator','email'=>'animecreator@example.com','password'=>'password123','role'=>'creator']); $token=auth('api')->login($creator); $headers=['Authorization'=>'Bearer '.$token,'Accept'=>'application/json']; $created=$this->postJson('/api/animes',['title'=>'New Anime','score'=>8.1],$headers)->assertCreated()->assertJsonPath('data.title','New Anime'); $id=$created->json('data.id'); $this->patchJson('/api/animes/'.$id,['score'=>9.0],$headers)->assertOk()->assertJsonPath('data.score','9.0'); $this->deleteJson('/api/animes/'.$id,[],$headers)->assertOk(); }
 public function test_user_can_attach_and_detach_anime_relationship(): void { $user=User::create(['name'=>'Reader','email'=>'relation@example.com','password'=>'password123','role'=>'user']); $anime=\App\Models\Anime::create(['title'=>'Relationship Anime']); $token=auth('api')->login($user); $headers=['Authorization'=>'Bearer '.$token]; $this->postJson('/api/anime-watchlist/'.$anime->id,[],$headers)->assertCreated(); $this->getJson('/api/anime-watchlist',$headers)->assertOk()->assertJsonFragment(['title'=>'Relationship Anime']); $this->deleteJson('/api/anime-watchlist/'.$anime->id,[],$headers)->assertOk(); }
 public function test_invalid_content_returns_field_validation_errors(): void { $creator=User::create(['name'=>'Creator','email'=>'creator2@example.com','password'=>'password123','role'=>'creator']); $token=auth('api')->login($creator); $this->withHeader('Authorization','Bearer '.$token)->postJson('/api/contents',['media_type'=>'anime'])->assertUnprocessable()->assertJsonValidationErrors(['title']); }
}
