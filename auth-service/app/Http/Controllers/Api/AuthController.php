<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'email'=>'required|email|unique:users',
            'password'=>'required|min:6'
        ]);

        $user = User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>bcrypt($request->password),
            'role' => 'member'
        ]);

        return response()->json([
            'message'=>'Register berhasil',
            'user'=>$user
        ],201);
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email','password');

        if(!$token = Auth::attempt($credentials)){
            return response()->json([
                'message'=>'Email atau password salah'
            ],401);
        }

        $user = Auth::user();

        return response()->json([
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ]
        ]);
    }

    public function profile()
    {
        $user = Auth::user();

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
        ]);
    }

    public function logout()
    {
        Auth::logout();

        return response()->json([
            'message'=>'Logout berhasil'
        ]);
    }
}
