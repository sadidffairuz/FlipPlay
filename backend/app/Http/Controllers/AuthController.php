<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AuthController extends Controller {
    public function register(Request $r) {
        $data = $r->validate(['name' => 'required|string|max:100', 'email' => 'required|email|unique:users', 'password' => 'required|min:8']);
        $user = User::create($data); // role otomatis "user"
        return response()->json(['message' => 'Registrasi berhasil', 'user' => $user->fresh()], 201);
    }
    public function login(Request $r) {
        $cred = $r->validate(['email' => 'required|email', 'password' => 'required']);
        if (! $token = auth('api')->attempt($cred)) {
            return response()->json(['message' => 'Email atau password salah'], 401);
        }
        return response()->json(['token' => $token, 'user' => auth('api')->user()]);
    }
    public function me() { return response()->json(auth('api')->user()); }
    public function logout() {
        auth('api')->logout(); // token masuk blacklist
        return response()->json(['message' => 'Logout berhasil']);
    }
}
