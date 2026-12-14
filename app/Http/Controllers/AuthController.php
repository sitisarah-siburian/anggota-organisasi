<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        // Otomatis membuat akun admin demo jika belum ada di database
        User::firstOrCreate(
            ['email' => 'admin@localhost.com'],
            [
                'name' => 'Admin Organisasi',
                'password' => Hash::make('@dmin#123'),
            ]
        );

        // Otomatis mengisi 5 data dummy anggota jika tabel masih kosong
        if (Anggota::count() === 0) {
            $dummyData = [
                ['nim_kode' => 'ORG-001', 'nama_lengkap' => 'Siti Sarah Siburian', 'divisi' => 'Inti / BPH', 'jabatan' => 'Ketua Umum', 'no_hp' => '081234567890', 'status' => 'Aktif'],
                ['nim_kode' => 'ORG-002', 'nama_lengkap' => 'Rahel Simanjuntak', 'divisi' => 'Humas & Publikasi', 'jabatan' => 'Koordinator', 'no_hp' => '082165432109', 'status' => 'Aktif'],
                ['nim_kode' => 'ORG-003', 'nama_lengkap' => 'Rachel Hutapea', 'divisi' => 'Acara & Kegiatan', 'jabatan' => 'Sekretaris Divisi', 'no_hp' => '085278901234', 'status' => 'Aktif'],
                ['nim_kode' => 'ORG-004', 'nama_lengkap' => 'Sebastian Siregar', 'divisi' => 'Kominfo / Media', 'jabatan' => 'Anggota', 'no_hp' => '081398765432', 'status' => 'Aktif'],
                ['nim_kode' => 'ORG-005', 'nama_lengkap' => 'Dina Manurung', 'divisi' => 'Logistik & Perlengkapan', 'jabatan' => 'Anggota', 'no_hp' => '082211223344', 'status' => 'Nonaktif'],
            ];

            foreach ($dummyData as $data) {
                Anggota::create($data);
            }
        }

        if (Auth::check()) {
            return redirect()->route('anggota.index');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('anggota.index'));
        }

        return back()->withErrors([
            'email' => 'Email atau password salah! Gunakan akun demo yang tertera.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
