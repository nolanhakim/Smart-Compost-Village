<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Handle user registration.
     */
    public function register(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255|unique:users,nama_lengkap',
            'email' => 'required|email|unique:users,email',
            'wilayah_rw' => 'required|string|max:100',
            'password' => 'required|string|min:8',
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'nama_lengkap.unique' => 'Nama lengkap sudah terdaftar.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'wilayah_rw.required' => 'Nomor RW wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        $user = User::create([
            'nama_lengkap' => $request->nama_lengkap,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'peran' => 'warga',
            'wilayah_rw' => $request->wilayah_rw,
            'tgl_terdaftar' => now(),
            'status' => 'Aktif',
        ]);

        return redirect('/login')->with('success', 'Pendaftaran akun berhasil! Silakan masuk.');
    }

    /**
     * Handle user login.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Check if user exists and is active
        $user = User::where('email', $request->email)->first();

        if ($user && $user->status === 'Nonaktif') {
            throw ValidationException::withMessages([
                'email' => 'Akun Anda telah dinonaktifkan. Hubungi administrator.',
            ]);
        }

        if (!Auth::attempt($request->only('email', 'password'))) {
            throw ValidationException::withMessages([
                'email' => 'Email atau password salah.',
            ]);
        }

        $request->session()->regenerate();

        // Retrieve and clear intended URL from session
        $intended = $request->session()->get('url.intended');
        $request->session()->forget('url.intended');

        // Redirect based on role
        if (Auth::user()->peran === 'admin' || Auth::user()->peran === 'owner') {
            $redirectUrl = ($intended && $intended !== url('/')) ? $intended : '/admin';
            return redirect($redirectUrl)->with('success', 'Berhasil masuk sebagai Admin/Owner!');
        }

        $redirectUrl = ($intended && $intended !== url('/admin')) ? $intended : '/';
        return redirect($redirectUrl)->with('success', 'Berhasil masuk! Selamat beraktivitas.');
    }

    /**
     * Handle user logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Berhasil keluar dari akun.');
    }
}
