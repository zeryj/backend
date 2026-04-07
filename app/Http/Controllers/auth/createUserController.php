<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class createUserController extends Controller
{
    function createSiswa(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users,username',
            'nis' =>[   'unique:users,nis',
                        'min:9',
                        Rule::unique('users')->whereNull('deleted_at')
                    ],
            'kelas' => 'required',
        ]);
        $nis= $request->nis;

        $user = User::create([
            'email' => $request->email,
            'username' => $request->username,
            'nis' => $nis,
            'password' => Hash::make($nis.'826'),
            'kelas' => $request->kelas,
            'role' => "student",
        ]);

        $token = $user -> createToken("authToken")->plainTextToken;

        return response()->json([
            'massage' => "user succes created",
            'user' => $user,
            'token' => $token,
            'debug_password_asli' => $nis.'826',
            'nis_input' => $nis
        ]);
    }
    function updateSiswa(Request $request, $id)
    {
        $request->validate([
            'email' => 'nullable|email|unique:users,email',
            'username' => 'nullable',
            'kelas' => 'nullable',
        ]);

        $user = User::findOrFail($id);

        $user->update([
            "email" => $request->email ?? $user->email,
            "username" => $request->username ?? $user->username,
            "kelas" => $request->kelas ?? $user->kelas,
        ]);

        return response()->json([
            'massage' => "user succes created",
            'user' => $user,
        ]);
    }
    function delete($id)
    {
        $user = User::findOrFail($id);
        $user->deleted_by = Auth::id() ?? 1;
        $user->delete();

        return response()->json([
            'massage' => "user succes created",
            'user' => $user,
        ]);
    }
    function createAdmin(Request $request)
    {
        $request->validate([
            'email' => ['required'
            ,'email', Rule::unique('users')->whereNull('deleted_at')],
            'username' => 'required',
            'password' => 'min:6|required',
            'role' => 'nullable|in:admin,student'
        ]);

        $user = User::create([
            'email' => $request->email,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => $request->role ?? "admin",
        ]);

        $token = $user -> createToken("authToken")->plainTextToken;
        return response()->json([
            'massage' => "admin succes created",
            'user' => $user,
            'token' => $token
        ]);
    }
    function updateAdmin(Request $request, $id)
    {
        $request->validate([
            'email' => 'required|email',
            'username' => 'required',
            'password' => 'min:6|required',
        ]);

        $user= User::find($id);

        $user ->update([
            'email' => $request->email,
            'username' => $request->username,
            'password' => Hash::make($request->password),
        ]);

        return response()->json([
            'massage' => "admin succes created",
            'user' => $user,
        ]);
    }

}
