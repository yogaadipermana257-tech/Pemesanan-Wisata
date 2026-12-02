<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session('user')) {
            return $this->kembali(session('user')['role']);
        }
        return view('pelanggan.auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = DB::table('users')->where('email', $data['email'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
        }

        $this->mulaiSesi($request, $user);
        return $this->kembali($user->role);
    }

    public function showRegister()
    {
        return view('pelanggan.auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'nama'     => 'required|string|max:100',
            'email'    => 'required|email|max:100|unique:users,email',
            'alamat'   => 'required|string',
            'password' => 'required|string|min:6',
        ], [
            'email.unique' => 'Email sudah terdaftar, silakan login.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        $id = DB::table('users')->insertGetId([
            'nama'     => $data['nama'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'alamat'   => $data['alamat'],
            'role'     => 'pelanggan',
        ], 'id_users');

        $user = DB::table('users')->where('id_users', $id)->first();
        $this->mulaiSesi($request, $user);

        return $this->kembali('pelanggan', 'Akun berhasil dibuat. Selamat datang, ' . $user->nama . '!');
    }

    public function logout(Request $request)
    {
        $request->session()->flush();
        $request->session()->regenerate();
        return redirect('/')->with('success', 'Anda sudah keluar.');
    }

    private function mulaiSesi(Request $request, $user): void
    {
        $request->session()->regenerate();
        $request->session()->put('user', [
            'id'    => $user->id_users,
            'nama'  => $user->nama,
            'email' => $user->email,
            'role'  => $user->role,
        ]);
    }

    private function kembali(string $role, ?string $pesan = null)
    {
        $pesan = $pesan ?? 'Login berhasil.';
        if ($role === 'admin') {
            return redirect()->route('admin.dashboard')->with('success', $pesan);
        }
        $tujuan = session()->pull('url.intended', '/');
        return redirect($tujuan)->with('success', $pesan);
    }
}
