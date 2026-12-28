<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Tymon\JWTAuth\Facades\JWTAuth;
class AuthController extends Controller
{
 public function register(Request $request) {
  $data=$request->validate(['name'=>'required|string|max:100','email'=>'required|email|max:150|unique:users,email','password'=>'required|string|min:8|confirmed']);
  // Registrasi publik selalu menjadi user; role creator hanya diberikan admin/seeder.
  $user=User::create(['name'=>$data['name'],'email'=>$data['email'],'password'=>Hash::make($data['password']),'role'=>'user']);
  $token=auth('api')->login($user);
  return response()->json(['message'=>'Registrasi berhasil.','user'=>$user,'access_token'=>$token,'token_type'=>'bearer','expires_in'=>auth('api')->factory()->getTTL()*60],201);
 }
 public function login(Request $request) {
  $credentials=$request->validate(['email'=>'required|email','password'=>'required|string']);
  if (!$token=auth('api')->attempt($credentials)) return response()->json(['message'=>'Email atau password salah.'],401);
  return $this->tokenResponse($token);
 }
 public function me(Request $request) { return response()->json(['user'=>$request->user()]); }
 public function logout() { auth('api')->logout(); return response()->json(['message'=>'Logout berhasil.']); }
 public function refresh() { return $this->tokenResponse(auth('api')->refresh()); }
 private function tokenResponse(string $token) { return response()->json(['user'=>auth('api')->user(),'access_token'=>$token,'token_type'=>'bearer','expires_in'=>auth('api')->factory()->getTTL()*60]); }
}
