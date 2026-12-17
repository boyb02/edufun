<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function login()
    {
        return view('auth.login');
    }

    // Memproses login berdasarkan role
    public function authenticate(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
            'role' => ['required', Rule::in(['siswa', 'pengajar'])],
        ], [
            'role.required' => 'Silakan pilih jenis akun.',
            'role.in' => 'Jenis akun tidak valid.',
        ]);

        // Memeriksa email, password, dan role sekaligus
        $credentials = [
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => $validated['role'],
        ];

        if (!Auth::attempt($credentials)) {
            return back()
                ->withErrors([
                    'email' => 'Email, kata sandi, atau jenis akun tidak sesuai.',
                ])
                ->withInput($request->only('email', 'role'));
        }

        $request->session()->regenerate();

        return redirect()->intended('/dashboard')
            ->with('success', 'Selamat datang kembali di EduFun!');
    }

    // Menampilkan halaman registrasi
    public function register()
    {
        return view('auth.register');
    }

    // Memproses registrasi
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'min:8',
                'confirmed',
            ],

            'role' => [
                'required',
                Rule::in(['siswa', 'pengajar']),
            ],

            'teacher_code' => [
                'required_if:role,pengajar',
                'nullable',
                'string',
            ],

            'agreement' => ['accepted'],
        ], [
            'role.required' => 'Silakan pilih jenis akun.',
            'role.in' => 'Jenis akun tidak valid.',
            'teacher_code.required_if' => 'Kode undangan pengajar wajib diisi.',
            'agreement.accepted' => 'Kamu harus menyetujui Syarat dan Ketentuan EduFun.',
        ]);

        // Memeriksa kode undangan pengajar
        if ($validated['role'] === 'pengajar') {

            $teacherCode = config('edufun.teacher_invite_code');

            if (
                empty($teacherCode) ||
                !hash_equals(
                    (string) $teacherCode,
                    (string) $validated['teacher_code']
                )
            ) {
                return back()
                    ->withErrors([
                        'teacher_code' => 'Kode undangan pengajar tidak valid.',
                    ])
                    ->withInput($request->except([
                        'password',
                        'password_confirmation',
                        'teacher_code',
                    ]));
            }
        }

        // Membuat akun baru
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        // Login otomatis setelah registrasi
        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->route('dashboard')
            ->with('success', 'Akun EduFun berhasil dibuat. Selamat datang!');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
