<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AuthService
{
    public function attemptLogin(array $credentials): bool
    {
        return Auth::attempt($credentials);
    }

    public function logout(): void
    {
        Auth::logout();
    }

    public function user()
    {
        return Auth::user();
    }

    public function check(): bool
    {
        return Auth::check();
    }

    public function isAdmin(): bool
    {
        return $this->check() && $this->user()->role === 1;
    }

    public function isManager(): bool
    {
        return $this->check() && $this->user()->role === 2;
    }
}