<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthentikasiController extends Controller
{

    public function showLogin()
    {
        return view('login');
    }

    public function showRegister()
    {
        return view('register');
    }

    public function register(Request $request)
    {

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:4'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        return redirect('/login');
    }

    public function login(Request $request)
    {

        $user = User::where('name', $request->name)->first();

        if($user && Hash::check($request->password,$user->password))
        {
            Session::put('user',$user->name);
            return redirect('/dashboard');
        }

        return back()->with('error','Login gagal');
    }

    public function dashboard()
    {
        if(!Session::get('user')){
            return redirect('/login');
        }

        return view('dashboard');
    }

    public function logout()
    {
        Session::forget('user');
        return redirect('/login');
    }
}