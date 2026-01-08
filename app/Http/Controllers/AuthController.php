<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function registerForm() {
        return view('auth.register');
    }

    public function register(Request $r) {
        User::create([
            'name'=>$r->name,
            'email'=>$r->email,
            'password'=>Hash::make($r->password),
            'role'=>'siswa'
        ]);
        return redirect('/login');
    }

    public function loginForm() {
        return view('auth.login');
    }

    public function login(Request $r) {
        if(Auth::attempt($r->only('email','password'))) {
            return redirect('/dashboard');
        }
        return back()->with('error','Login gagal');
    }

    public function logout() {
        Auth::logout();
        return redirect('/login');
    }
}
