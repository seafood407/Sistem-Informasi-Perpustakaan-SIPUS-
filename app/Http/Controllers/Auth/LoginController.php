<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    
    use AuthenticatesUsers;

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    protected function username()
    {
        return 'nip_nis';
    }

    

    protected function authenticated(Request $request, $user)
    {
        \Log::info('Redirect role: ' . auth()->user()->role);

    if (auth()->user()->role === 'kepsek') {
        return redirect('/laporan');
    }

    if (auth()->user()->role === 'admin') {
        return redirect('/dashboard');
    }

     if (auth()->user()->role === 'petugas') {
        return redirect('/dashboard');
    }

    // default (misalnya petugas/anggota biasa)
    return redirect('/');
    
    }
}

