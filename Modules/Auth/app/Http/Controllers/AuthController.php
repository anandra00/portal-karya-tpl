<?php

namespace Modules\Auth\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\SendEmail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $role = Auth::user()->role;

            if ($role === 'superadmin' || $role === 'admin') {
                return redirect()->route('dashboard')->with('success', 'Login berhasil.');
            }

            return redirect()->route('home')->with('success', 'Login berhasil.');
        }

        return back()->withInput($request->only('email'))->with('error', 'Email atau kata sandi salah.');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => ['required', 'confirmed', PasswordRule::min(12)->uncompromised()],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'user',
        ]);

        return redirect()->route('login')->with('success', 'Pendaftaran berhasil. Silakan masuk.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function forgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $email = strtolower(trim($request->email));
        $user = User::where('email', $email)->first();

        if ($user) {
            $plainToken = Str::random(64);
            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $user->email],
                [
                    'token' => Hash::make($plainToken),
                    'created_at' => now(),
                ]
            );

            $resetLink = route('reset-password', ['token' => $plainToken]) . '?email=' . urlencode($user->email);
            Mail::to($user->email)->send(new SendEmail($resetLink, $user->name, 60));
        }

        return back()->with('success', 'Jika email terdaftar, tautan atur ulang kata sandi telah dikirim.');
    }

    public function resetPassword(Request $request, string $token)
    {
        $email = (string) $request->query('email', '');
        if (!$this->isValidResetToken($email, $token)) {
            return redirect()->route('forgot-password')
                ->with('error', 'Tautan atur ulang kata sandi tidak valid atau sudah kedaluwarsa.');
        }

        return view('auth.reset-password', [
            'token' => $token,
            'email' => $email,
        ]);
    }

    public function submitResetPassword(Request $request, string $token)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::min(12)->uncompromised()],
        ]);

        $email = strtolower(trim($validated['email']));
        if (!$this->isValidResetToken($email, $token)) {
            return redirect()->route('forgot-password')
                ->with('error', 'Tautan atur ulang kata sandi tidak valid atau sudah kedaluwarsa.');
        }

        $user = User::where('email', $email)->first();
        if (!$user) {
            return redirect()->route('forgot-password')
                ->with('error', 'Tautan atur ulang kata sandi tidak valid.');
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        // Cabut token reset (single-use) serta seluruh token API lama
        DB::table('password_reset_tokens')->where('email', $email)->delete();
        $user->tokens()->delete();

        return redirect()->route('login')->with('success', 'Kata sandi berhasil diperbarui. Silakan masuk kembali.');
    }

    private function isValidResetToken(string $email, string $plainToken): bool
    {
        if ($email === '' || strlen($plainToken) < 20) {
            return false;
        }

        $record = DB::table('password_reset_tokens')->where('email', strtolower(trim($email)))->first();
        if (!$record || !$record->created_at) {
            return false;
        }

        if (Carbon::parse($record->created_at)->addMinutes(60)->isPast()) {
            DB::table('password_reset_tokens')->where('email', strtolower(trim($email)))->delete();
            return false;
        }

        return Hash::check($plainToken, $record->token);
    }
}
