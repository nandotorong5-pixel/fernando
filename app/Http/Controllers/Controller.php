<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $mahasiswa = Mahasiswa::where('email', $request->email)->first();

        if ($mahasiswa && Hash::check($request->password, $mahasiswa->password)) {

            Session::put('mahasiswa', $mahasiswa->id);

            return redirect('/dashboard');
        }

        return back()->with('error', 'Email atau password salah');
    }

    public function dashboard()
    {
        return view('dashboard');
    }

    public function logout()
    {
        Session::flush();

        return redirect('/');
    }
}