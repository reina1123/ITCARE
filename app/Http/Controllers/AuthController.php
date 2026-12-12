<?php

namespace App\Http\Controllers;

use App\Models\{Role, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Hash};
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Menampilkan halaman register
    public function showRegister()
    {
        return view('auth.register');
    }

    public function login(Request $request)
    {
        $cred = $request->validate(['email' => 'required|email', 'password' => 'required|string'], [
            'email.required' => 'Email wajib diisi.', 'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);
        if (! Auth::validate($cred)) {
            return back()->withErrors(['email' => 'Email atau kata sandi salah.'])->onlyInput('email');
        }
        $user = User::where('email', $cred['email'])->first();
        if ($user->isInactive()) {
            return back()->withErrors(['email' => 'Akun Anda dinonaktifkan. Hubungi admin.'])->onlyInput('email');
        }
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();
        return redirect()->intended(route('dashboard'));
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => ['required', 'regex:/^[0-9+\- ]{8,20}$/'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'required' => 'Kolom ini wajib diisi.', 'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.', 'phone.regex' => 'Nomor telepon tidak valid.',
            'password.min' => 'Kata sandi minimal 8 karakter.', 'password.confirmed' => 'Konfirmasi kata sandi tidak sama.',
        ]);
        $role = Role::firstOrCreate(['name' => 'customer'], ['label' => 'Customer']);
        $user = new User;
        $user->forceFill(['role_id' => $role->id, 'name' => $data['name'], 'email' => $data['email'],
            'phone' => $data['phone'], 'password' => Hash::make($data['password'])])->save();
        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
