<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\SocialAccount;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;

class SocialAuthController extends Controller
{
    public function redirect(Request $request, string $provider): RedirectResponse
    {
        abort_unless(in_array($provider, ['google', 'facebook'], true), 404);

        if (! $this->providerIsConfigured($provider)) {
            return redirect()->route('login')->with('error', $this->disabledMessage($provider));
        }

        if ($request->query('terms') !== '1') {
            return redirect()->route('login')->with('error', 'Please accept the terms before signing in.');
        }

        $acceptedAt = now()->toIso8601String();
        $request->session()->put('social_terms_accepted_at', $acceptedAt);

        return Socialite::driver($provider)->redirect();
    }

    public function callback(Request $request, string $provider): RedirectResponse
    {
        abort_unless(in_array($provider, ['google', 'facebook'], true), 404);

        if (! $this->providerIsConfigured($provider)) {
            return redirect()->route('login')->with('error', $this->disabledMessage($provider));
        }

        try {
            $socialUser = Socialite::driver($provider)->user();
        } catch (InvalidStateException $exception) {
            Log::warning('Social login returned an invalid state.', ['provider' => $provider]);

            return redirect()->route('login')->with('error', 'We could not verify that sign-in. Please try again.');
        }

        $email = $socialUser->getEmail();
        if (! $email) {
            return redirect()->route('login')->with(
                'error',
                'This provider did not share an email address. Please use email and password or another provider.',
            );
        }

        $providerData = $socialUser->getRaw();
        // Google reports "email_verified", Facebook reports "verified" for the
        // same guarantee. An email is only trusted when the provider says so.
        $emailVerified = filter_var(
            $providerData['email_verified'] ?? $providerData['verified'] ?? false,
            FILTER_VALIDATE_BOOLEAN,
        );
        $avatar = $socialUser->getAvatar();

        $acceptedAt = $request->session()->pull('social_terms_accepted_at');
        if (! $acceptedAt) {
            return redirect()->route('login')->with('error', 'Please accept the terms before signing in.');
        }

        $existingAccount = SocialAccount::where('provider', $provider)
            ->where('provider_id', $socialUser->getId())
            ->first();

        if ($existingAccount && $existingAccount->user->role !== 'student') {
            return redirect()->route('login')->with('error', 'Use the standard sign-in for this account.');
        }

        $emailUser = User::where('email', $email)->first();
        if ($emailUser && $emailUser->role !== 'student') {
            return redirect()->route('login')->with('error', 'Use the standard sign-in for this account.');
        }

        if (! $existingAccount && $emailUser && ! $emailVerified) {
            return redirect()->route('login')->with('error', 'Use the standard sign-in for this account.');
        }

        $user = DB::transaction(function () use ($provider, $socialUser, $email, $emailVerified, $acceptedAt, $avatar): ?User {
            $account = SocialAccount::where('provider', $provider)
                ->where('provider_id', $socialUser->getId())
                ->lockForUpdate()
                ->first();

            if ($account) {
                $linkedUser = $account->user()->lockForUpdate()->firstOrFail();

                return $linkedUser->role === 'student' ? $linkedUser : null;
            }

            $user = User::where('email', $email)->lockForUpdate()->first();
            if ($user && $user->role !== 'student') {
                return null;
            }
            $user ??= new User;
            $user->email = $email;
            if (! $user->exists) {
                $user->name = Str::limit((string) ($socialUser->getName() ?: $email), 255, '');
                $user->avatar_url = $avatar ? Str::limit($avatar, 255, '') : null;
                $user->terms_accepted_at = $acceptedAt;
                $user->email_verified_at = $emailVerified ? now() : null;
                $user->save();
            } elseif (! $user->terms_accepted_at) {
                $user->forceFill(['terms_accepted_at' => $acceptedAt])->save();
            }

            $user->socialAccounts()->create([
                'provider' => $provider,
                'provider_id' => $socialUser->getId(),
            ]);

            return $user;
        });

        if (! $user || $user->fresh()->role !== 'student') {
            return redirect()->route('login')->with('error', 'Use the standard sign-in for this account.');
        }

        if (! $user->terms_accepted_at) {
            $user->forceFill(['terms_accepted_at' => $acceptedAt])->save();
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->route('home');
    }

    /**
     * A provider can only be used once its client id and secret are set.
     */
    private function providerIsConfigured(string $provider): bool
    {
        return filled(config("services.{$provider}.client_id"))
            && filled(config("services.{$provider}.client_secret"));
    }

    /**
     * Message shown while a provider is switched off.
     */
    private function disabledMessage(string $provider): string
    {
        return 'Signing in with '.ucfirst($provider).' is currently disabled. Please use your email and password.';
    }
}
