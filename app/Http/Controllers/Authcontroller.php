<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class Authcontroller extends Controller
{
    public function index()
    {
        if (session('user_id')) {
            return redirect()->route('siswa.index');
        }
        return view('auth.login');
    }

    public function authenticate(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $user = User::where('username', $request->username)->first();

        if (!$user || !Hash::check($request->password, $user->password))
 {
            return back()->withErrors([
                'username' => 'username atau password salah',
            ])->withInput();
        }
        
        session(['user_id' => $user->id, 'user_nama' => $user->nama, 'user_level' => $user->level]);

        $request->session()->regenerate();

       return redirect()->route('siswa.index')->with('success', 'Login berhasil');
    }

    public function logout()
    {
        session()->flush();
        return redirect()->route('login')->with('success', 'Logout berhasil');
    }
}
