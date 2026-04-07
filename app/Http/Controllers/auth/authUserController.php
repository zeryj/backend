<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class authUserController extends Controller
{
    function login(Request $request){
        $request->validate([
            'login' => 'required',
            'password' => 'min:6|required',
        ]);

        $loginInput = trim($request->login);
       $user = User::where('username', $loginInput)
                ->orWhere('email', $loginInput)
                ->first();

        if(!$user || !Hash::check($request-> password, $user->password)){
            return response()->json([
                'massage' => "Email atau Username atau password salah"
            ],401);
        };

        $user->tokens()->delete();
        $token = $user -> createToken("authToken")->plainTextToken;

        return response()->json([
            "massage" => "login berhasil",
            "token" => $token,
            "user" => [
                "name" => $user->username,
                "role" => $user->role, // Pastikan ada kolom role di tabel users
            ]
        ]);
    }
    function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout berhasil'
        ]);
    }
    function index(){
        $user = User::all();

        return response()->json($user);
    }
}
