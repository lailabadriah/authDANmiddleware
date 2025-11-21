<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showAdminLoginForm()
    {
        return view('admin.login');
    }

    public function adminLogin(Request $request)
    {
        $credentials = $request->only('email', 'password');

        // cek login menggunakan guard admin
        if (Auth::guard('admin')->attempt($credentials)) {
            return "BERHASIL LOGIN";
            // atau redirect:
            // return redirect('/admin/dashboard');
        }

        return "GAGAL LOGIN — guard gagal memverifikasi akun admin";
    }
}
