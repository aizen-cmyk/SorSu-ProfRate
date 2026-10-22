<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $email = 'campus@example.com'): User
    {
        return User::create([
            'name' => 'Campus User',
            'email' => $email,
            'password' => 'a-strong-password-123',
            'terms_accepted_at' => now(),
        ]);
    }

    public function test_every_response_carries_the_security_headers(): void
    {
        $response = $this->get('/login');

        $response->assertOk();
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('X-XSS-Protection', '0');
        $response->assertHeader('Content-Security-Policy');
    }

    public function test_the_content_security_policy_blocks_inline_and_third_party_scripts(): void
    {
        $csp = $this->get('/login')->headers->get('Content-Security-Policy');

        $this->assertStringContainsString("script-src 'self'", $csp);
        $this->assertStringContainsString("object-src 'none'", $csp);
        $this->assertStringContainsString("frame-ancestors 'self'", $csp);
        $this->assertStringContainsString("base-uri 'self'", $csp);
        $this->assertStringContainsString("form-action 'self'", $csp);
        $this->assertStringNotContainsString("script-src 'self' 'unsafe-inline'", $csp);
        $this->assertStringNotContainsString("script-src *", $csp);
    }

    public function test_api_responses_also_carry_the_security_headers(): void
    {
        $response = $this->actingAs($this->user())
            ->getJson('/api/people?category=professor');

        $response->assertOk();
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
    }

    public function test_the_password_reset_form_does_not_reveal_whether_an_account_exists(): void
    {
        $this->user('known@example.com');

        $known = $this->postJson('/forgot-password', ['email' => 'known@example.com']);
        $unknown = $this->postJson('/forgot-password', ['email' => 'nobody@example.com']);

        $known->assertOk();
        $unknown->assertOk();
        $this->assertSame($known->json('message'), $unknown->json('message'));
        $this->assertStringNotContainsString('find a user', $unknown->getContent());
    }

    public function test_the_social_buttons_stay_on_the_page_with_a_disabled_notice(): void
    {
        config(['services.google.client_id' => null, 'services.facebook.client_id' => null]);

        $this->get('/login')
            ->assertOk()
            ->assertSee('Continue with Google')
            ->assertSee('Continue with Facebook')
            ->assertSee('Signing in with Google or Facebook is currently disabled.');
    }

    public function test_a_signed_in_student_cannot_reach_the_admin_pages(): void
    {
        $this->actingAs($this->user())
            ->get('/admin/users')
            ->assertNotFound();
    }

    public function test_a_guest_cannot_reach_the_protected_api(): void
    {
        $this->getJson('/api/people?category=professor')->assertUnauthorized();
    }

    public function test_the_profile_update_is_rate_limited(): void
    {
        $user = $this->user();

        foreach (range(1, 30) as $ignored) {
            $this->actingAs($user)->patchJson('/profile', [
                'name' => 'Campus User',
                'account_type' => 'public',
            ])->assertOk();
        }

        $this->actingAs($user)
            ->patchJson('/profile', ['name' => 'Campus User', 'account_type' => 'public'])
            ->assertStatus(429);
    }

    public function test_review_text_is_returned_as_plain_data_and_never_as_html(): void
    {
        $user = $this->user();
        $person = \App\Models\Person::create([
            'category' => 'professor',
            'group_label' => 'Computer Science and ICT',
            'name' => 'Test Professor',
        ]);

        $payload = '<script>alert("xss")</script>';

        $this->actingAs($user)
            ->postJson("/api/people/{$person->id}/reviews", ['rating' => 5, 'comment' => $payload])
            ->assertOk()
            ->assertJsonPath('review.comment', $payload);

        $this->actingAs($user)
            ->getJson("/api/people/{$person->id}/reviews")
            ->assertOk()
            ->assertJsonPath('reviews.0.comment', $payload);
    }
}
