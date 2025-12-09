<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $username = $request->input('username');
        $password = $request->input('password');

        // Logika Login Hardcoded sesuai soal
        if ($username === 'admin' && $password === 'admin123') {
            session(['username' => 'admin', 'role' => 'admin']);
            return redirect()->route('admin.dashboard')->with('success', 'Login berhasil sebagai Admin.');
        } 
        
        if ($username === 'user' && $password === 'user123') {
            session(['username' => 'user', 'role' => 'user']);
            return redirect()->route('products.index')->with('success', 'Login berhasil sebagai User.');
        }

        // Jika gagal
        return back()->with('error', 'Username atau password salah.');
    }

    public function logout()
    {
        session()->flush(); // Hapus semua session
        return redirect()->route('login')->with('success', 'Berhasil logout.');
    }
}
