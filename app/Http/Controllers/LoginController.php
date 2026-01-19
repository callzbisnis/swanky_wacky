<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function index()
    {
        return view("blog.login");
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);

        $user = \App\Models\User::where('email', $request->email)->first();

        $logininfo = [
            'email' => $request->email,
            'password' => $request->password,
        ];

        if (Auth::attempt($logininfo)) {
            if (Auth::user()->role == 'super-admin') {
                return redirect('/super-admin');
            } else if (Auth::user()->role == 'admin') {
                return redirect('/admin');
            }
        } else if (!Hash::check($request->password, $user->password)) {
            return redirect('/login')->withErrors('Password is wrong!')->withInput();
        } else {
            return redirect('/login')->withErrors('Username or Password is wrong!')->withInput();
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        return redirect('/');
    }
}
