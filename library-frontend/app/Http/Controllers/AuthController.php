<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AuthService;

class AuthController extends Controller
{
    protected $authService;

    public function __construct(
        AuthService $authService
    ){
        $this->authService = $authService;
    }

    public function loginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $response =
        $this->authService->login(
            $request->email,
            $request->password
        );

        if(!isset($response['token']))
        {
            return back()
                ->with('error','Login gagal');
        }

        session([
            'token'=>$response['token'],
            'user' => $response['user']
        ]);

        return redirect('/dashboard');
    }
    public function registerForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $response = $this->authService->register(
            $request->name,
            $request->email,
            $request->password
        );

        if(isset($response['message']))
        {
            return redirect('/')
                ->with('success','Register berhasil');
        }

        return back()
            ->with('error','Register gagal');
    }
    public function logout()
    {
        session()->forget('token');

        return redirect('/');
    }
}
