<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    protected function redirectTo(): string
    {
        return match (auth()->user()->role) {
            'super_admin', 'admin' => '/admin',
            'mahasiswa' => '/mahasiswa',
            default => '/dashboard',
        };
    }
}
