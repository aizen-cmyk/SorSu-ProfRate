<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class AuthController extends Controller
{
    public function showLogin(): Response
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $response = response()->view('admin.auth.login');
        $response->headers->set('Pragma', 'no-cache');

        return $this->withNoStoreHeaders($response);
    }

    public function login(Request $request): JsonResponse|RedirectResponse
    {
        $email = Str::lower(trim((string) $request->input('email', '')));
        $password = $request->input('password');
        $user = filter_var($email, FILTER_VALIDATE_EMAIL)
            ? \App\Models\User::where('email', $email)->first()
            : null;

        if (is_string($password)
            && $user
            && $user->role === 'admin'
            && $user->password
            && Hash::check($password, $user->password)) {
            Auth::login($user);
            $request->session()->regenerate();
            $request->session()->put('admin_last_activity', now()->timestamp);

            if ($request->expectsJson()) {
                return response()->json(['redirect' => route('admin.dashboard')]);
            }

            return redirect()->route('admin.dashboard');
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Invalid credentials',
                'errors' => ['credentials' => ['Invalid credentials']],
            ], 422);
        }

        $request->session()->flash('error', 'Invalid credentials');

        return redirect()->route('admin.login');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return $this->withNoStoreHeaders(redirect()->route('admin.login'));
    }

    private function withNoStoreHeaders(Response $response): Response
    {
        $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        $response->headers->set('Pragma', 'no-cache');

        return $response;
    }
}
