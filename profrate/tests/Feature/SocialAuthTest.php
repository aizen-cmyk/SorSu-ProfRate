<?php

namespace Tests\Feature;

use App\Models\SocialAccount;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Contracts\Provider;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
use Tests\TestCase;

class SocialAuthTest extends TestCase
{
    use RefreshDatabase;

    private function providerUser(string $id, ?string $email, bool $emailVerified = true, string $name = 'Campus Student', string $verifiedKey = 'email_verified'): SocialiteUser
    {
        $user = new SocialiteUser;
        $user->map([
            'id' => $id,
            'nickname' => 'campusstudent',
            'name' => $name,
            'email' => $email,
            'avatar' => 'https://example.test/avatar.png',
        ]);
        $user->setRaw([$verifiedKey => $emailVerified]);

        return $user;
    }

    private function configureProvider(string $provider): void
    {
        config([
            "services.{$provider}.client_id" => 'test-client-id',
            "services.{$provider}.client_secret" => 'test-client-secret',
        ]);
    }

    private function mockProvider(string $provider, ?SocialiteUser $user = null, bool $invalidState = false): void
    {
        $this->configureProvider($provider);

        $mock = Mockery::mock(Provider::class);

        if ($invalidState) {
            $mock->shouldReceive('user')->andThrow(new InvalidStateException);
        } else {
            $mock->shouldReceive('user')->andReturn($user);
        }

        Socialite::shouldReceive('driver')->with($provider)->andReturn($mock);
    }

    private function withAcceptedTerms(): self
    {
        return $this->withSession(['social_terms_accepted_at' => now()->toIso8601String()]);
    }

    private function student(string $email = 'campus@example.com', string $role = 'student'): User
    {
        $user = User::create([
            'name' => 'Campus User',
            'email' => $email,
            'password' => 'a-strong-password-123',
            'terms_accepted_at' => now(),
        ]);
        $user->forceFill(['role' => $role])->save();

        return $user;
    }

    public function test_the_redirect_requires_the_terms_to_be_accepted(): void
    {
        $this->configureProvider('google');

        $this->get('/auth/google/redirect')->assertRedirect(route('login'));
        $this->assertNull(session('social_terms_accepted_at'));
        $this->assertGuest();
    }

    public function test_a_provider_without_credentials_reports_that_it_is_disabled(): void
    {
        config(['services.google.client_id' => null, 'services.google.client_secret' => null]);

        $this->get('/auth/google/redirect?terms=1')
            ->assertRedirect(route('login'))
            ->assertSessionHas('error');

        $this->assertStringContainsString(
            'currently disabled',
            session('error'),
        );
        $this->assertNull(session('social_terms_accepted_at'));
        $this->assertGuest();
    }

    public function test_the_redirect_hands_off_to_the_provider_and_stores_the_terms_flag(): void
    {
        $this->configureProvider('google');

        $mock = Mockery::mock(Provider::class);
        $mock->shouldReceive('redirect')->once()->andReturn(redirect('https://accounts.google.com/o/oauth2/auth'));
        Socialite::shouldReceive('driver')->with('google')->andReturn($mock);

        $this->get('/auth/google/redirect?terms=1')
            ->assertRedirect('https://accounts.google.com/o/oauth2/auth');

        $this->assertNotNull(session('social_terms_accepted_at'));
    }

    public function test_only_known_providers_are_allowed(): void
    {
        $this->get('/auth/twitter/redirect?terms=1')->assertNotFound();
        $this->get('/auth/twitter/callback')->assertNotFound();
    }

    public function test_an_invalid_state_does_not_sign_anybody_in(): void
    {
        $this->mockProvider('google', invalidState: true);

        $this->withAcceptedTerms()
            ->get('/auth/google/callback')
            ->assertRedirect(route('login'));

        $this->assertGuest();
        $this->assertSame(0, User::count());
        $this->assertSame(0, SocialAccount::count());
    }

    public function test_a_callback_without_accepted_terms_is_refused(): void
    {
        $this->mockProvider('google', $this->providerUser('google-1', 'new@example.com'));

        $this->get('/auth/google/callback')->assertRedirect(route('login'));

        $this->assertGuest();
        $this->assertSame(0, User::count());
    }

    public function test_a_new_provider_user_is_created_as_a_student_and_signed_in(): void
    {
        $this->mockProvider('google', $this->providerUser('google-1', 'new@example.com', true, 'Campus Student'));

        $this->withAcceptedTerms()
            ->get('/auth/google/callback')
            ->assertRedirect(route('home'));

        $user = User::where('email', 'new@example.com')->firstOrFail();
        $this->assertSame('student', $user->role);
        $this->assertNotNull($user->terms_accepted_at);
        $this->assertNotNull($user->email_verified_at);
        $this->assertAuthenticatedAs($user);

        $this->assertDatabaseHas('social_accounts', [
            'user_id' => $user->id,
            'provider' => 'google',
            'provider_id' => 'google-1',
        ]);
    }

    public function test_a_verified_provider_email_links_to_the_existing_student_account(): void
    {
        $existing = $this->student('campus@example.com');
        $this->mockProvider('facebook', $this->providerUser('fb-9', 'campus@example.com', true));

        $this->withAcceptedTerms()
            ->get('/auth/facebook/callback')
            ->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($existing);
        $this->assertSame(1, User::count());
        $this->assertDatabaseHas('social_accounts', [
            'user_id' => $existing->id,
            'provider' => 'facebook',
            'provider_id' => 'fb-9',
        ]);
    }

    public function test_a_facebook_verified_email_can_link_to_an_existing_student_account(): void
    {
        $existing = $this->student('campus@example.com');
        $this->mockProvider('facebook', $this->providerUser('fb-9', 'campus@example.com', true, 'Campus Student', 'verified'));

        $this->withAcceptedTerms()
            ->get('/auth/facebook/callback')
            ->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($existing);
        $this->assertDatabaseHas('social_accounts', [
            'user_id' => $existing->id,
            'provider' => 'facebook',
            'provider_id' => 'fb-9',
        ]);
    }

    public function test_an_unverified_provider_email_cannot_take_over_an_existing_account(): void
    {
        $existing = $this->student('campus@example.com');
        $this->mockProvider('facebook', $this->providerUser('fb-9', 'campus@example.com', false));

        $this->withAcceptedTerms()
            ->get('/auth/facebook/callback')
            ->assertRedirect(route('login'));

        $this->assertGuest();
        $this->assertSame(1, User::count());
        $this->assertSame(0, SocialAccount::count());
        $this->assertNull($existing->fresh()->socialAccounts()->first());
    }

    public function test_social_login_cannot_be_used_on_a_staff_or_admin_account(): void
    {
        $admin = $this->student('admin@example.com', 'admin');
        $this->mockProvider('google', $this->providerUser('google-1', 'admin@example.com', true));

        $this->withAcceptedTerms()
            ->get('/auth/google/callback')
            ->assertRedirect(route('login'));

        $this->assertGuest();
        $this->assertSame(0, SocialAccount::count());
        $this->assertSame('admin', $admin->fresh()->role);
    }

    public function test_a_provider_without_an_email_is_refused(): void
    {
        $this->mockProvider('facebook', $this->providerUser('fb-9', null));

        $this->withAcceptedTerms()
            ->get('/auth/facebook/callback')
            ->assertRedirect(route('login'));

        $this->assertGuest();
        $this->assertSame(0, User::count());
    }

    public function test_a_provider_account_never_promotes_itself_to_admin(): void
    {
        $this->mockProvider('google', $this->providerUser('google-1', 'new@example.com'));

        $this->withAcceptedTerms()
            ->get('/auth/google/callback')
            ->assertRedirect(route('home'));

        $user = User::where('email', 'new@example.com')->firstOrFail();
        $this->assertSame('student', $user->role);
        $this->assertNotSame('admin', $user->role);
    }
}
