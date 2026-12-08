<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\SchoolClass;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function showRegister(): View
    {
        $classes = SchoolClass::where('is_active', true)->orderBy('grade_level')->orderBy('name')->get();

        return view('auth.register', compact('classes'));
    }

    public function register(Request $request, AuditLogService $audit): RedirectResponse
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160', 'ends_with:@smkwikrama.sch.id', 'unique:users,email'],
            'class_id' => ['required', 'exists:classes,id'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.ends_with' => 'Email wajib menggunakan email sekolah (@smkwikrama.sch.id).',
            'email.unique' => 'Alamat email sudah terdaftar. Silakan masuk.',
            'class_id.required' => 'Kelas wajib dipilih.',
            'class_id.exists' => 'Kelas yang dipilih tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $muridRole = Role::where('name', Role::MURID)->firstOrFail();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role_id' => $muridRole->id,
            'is_active' => true,
        ]);

        if (! empty($validated['class_id'])) {
            $user->classes()->syncWithoutDetaching([(int) $validated['class_id'] => ['joined_at' => now()]]);
        }

        Auth::login($user);
        $request->session()->regenerate();
        $audit->record('auth.register', "Murid baru mendaftar: {$user->name} ({$user->email}).", $user, 'User', $user->id, [], $request);

        return redirect()->route('murid.dashboard')->with('success', 'Akun berhasil dibuat! Selamat datang di Pusaka Merdeka.');
    }

    public function login(Request $request, AuditLogService $audit): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau kata sandi tidak sesuai.']);
        }

        $user = $request->user();

        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Akun Anda sedang dinonaktifkan. Hubungi Administrator.']);
        }

        $request->session()->regenerate();
        $audit->record('auth.login', "Pengguna {$user->name} ({$user->email}) berhasil masuk.", $user, 'User', $user->id, [], $request);

        return redirect()->intended($user->dashboardRoute());
    }

    public function logout(Request $request, AuditLogService $audit): RedirectResponse
    {
        $user = $request->user();
        if ($user) {
            $audit->record('auth.logout', "Pengguna {$user->name} keluar dari sistem.", $user, 'User', $user->id, [], $request);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
