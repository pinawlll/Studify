<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Display login form.
     */
    public function showLogin(): \Illuminate\View\View
    {
        return view('auth.login');
    }

    /**
     * Handle login request.
     */
    public function login(LoginRequest $request): RedirectResponse|JsonResponse
    {
        $email = $request->validated()['email'];
        $password = $request->validated()['password'];

        // Rate limiting
        $key = 'login.'.$email;
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $retryAfter = RateLimiter::availableIn($key);
            return response()->json(['message' => 'Too many attempts. Try again in '.$retryAfter.' seconds.'], 429);
        }

        $user = User::where('email', $email)->first();

        // Pesan error eksak sesuai REQUIREMENTS.md §1.3.2
        if (!$user || !Hash::check($password, $user->password)) {
            RateLimiter::hit($key, 60);
            // Redirect back with error message (for non-ajax)
            return redirect()->route('login')
                ->withErrors(['email' => 'User/Password Tidak Sesuai'])
                ->withInput($request->only('email'));
        }

        // Reset rate limiter on success
        RateLimiter::clear($key);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    /**
     * Display registration form.
     */
    public function showRegister(): \Illuminate\View\View
    {
        return view('auth.register');
    }

    /**
     * Handle registration request.
     */
    public function register(RegisterRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'nim' => $data['nim'] ?? null,
            'prodi' => $data['prodi'] ?? null,
            'fakultas' => $data['fakultas'] ?? null,
            'current_semester' => $data['current_semester'] ?? null,
            'password' => Hash::make($data['password']),
            'theme_preference' => 'light',
            'sidebar_collapsed' => false,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')
            ->with('success', 'Akun berhasil dibuat. Selamat datang!');
    }

    /**
     * Handle logout request.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}