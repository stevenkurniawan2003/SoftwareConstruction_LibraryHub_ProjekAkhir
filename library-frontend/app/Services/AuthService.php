<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class AuthService
{
    public function login($email,$password)
    {
        return Http::post(
            env('AUTH_SERVICE_URL').'/api/login',
            [
                'email' => $email,
                'password' => $password
            ]
        )->json();
    }

    public function register($name,$email,$password)
    {
        return Http::post(
            env('AUTH_SERVICE_URL').'/api/register',
            [
                'name' => $name,
                'email' => $email,
                'password' => $password
            ]
        )->json();
    }

    public function profile($token)
    {
        return Http::withToken($token)
            ->get(
                env('AUTH_SERVICE_URL').'/api/profile'
            )
            ->json();
    }
}
