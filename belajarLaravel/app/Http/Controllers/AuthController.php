<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AuthController extends Controller
{
    public function login (Request $request)
    {
        $username = $request['username'];
        $password = $request['password'];

        $user = User::where('name', $username)->first();

        if ( $user && $user->password === $password ) {
            return redirect('/dashboard');
        } else {
            return redirect('/')->with('error', 'Invalid username or password');
        }
    }

    public function register (Request $request)
    {
        $akun_baru = $request->validate([
            'password' => 'min:6',
        ]);

        User::create([
            'name' => $request['username'],
            'password' => $request['password'],
        ]);

        return redirect('/')->with('success', 'Registration successful. Please log in.');
    }
}
