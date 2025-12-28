<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin(){ return view('auth.login'); }
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            session(['role' => Auth::user()->role]);
            return redirect()->intended('/');
        }
        return back()->with('error','Credenciales inválidas');
    }

    public function showRegister(){ return view('auth.register'); }
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
            'role' => 'client',
        ]);
        Auth::login($user);
        session(['role' => $user->role]);
        return redirect('/')->with('success','Registro exitoso');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        session(['role' => 'guest']);
        return redirect('/');
    }

    public function showForgot(){ return view('auth.forgot'); }
    public function forgot(Request $request)
    {
        $data = $request->validate(['email' => 'required|email']);
        $user = User::where('email',$data['email'])->first();
        if(!$user){ return back()->with('error','Email no registrado'); }
        $new = Str::random(8);
        $user->password = bcrypt($new);
        $user->save();
        return back()->with('success',"Nueva contraseña: $new");
    }
}