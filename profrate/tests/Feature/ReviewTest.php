<?php

namespace Tests\Feature;

use App\Models\Person;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use RefreshDatabase;

    private function user(array $attributes = []): User
    {
        return User::create(array_merge([
            'name' => 'Student Tester',
            'email' => 'student-'.uniqid().'@example.com',
            'password' => 'a-strong-password-123',
            'account_type' => 'public',
        ], $attributes));
    }

    private function person(string $name = 'Test Professor'): Person
    {
        return Person::create([
            'category' => 'professor',
            'group_label' => 'Computer Science and ICT',
            'name' => $name,
            'department_or_role' => 'CC 101 Introduction to Computing',
            'image_path' => 'images/placeholder-person.png',
        ]);
    }

    private function reviewUrl(Person $person): string
    {
        return "/api/people/{$person->id}/reviews";
    }

    private function makeReview(User $user, Person $person, int $rating, ?string $comment = null): Review
    {
        $review = new Review;
        $review->user_id = $user->id;
        $review->person_id = $person->id;
        $review->rating = $rating;
        $review->comment = $comment;
        $review->save();

        return $review;
    }

    public function test_guests_cannot_post_or_delete_reviews(): void
    {
        $person = $this->person();

        $this->postJson($this->reviewUrl($person), ['rating' => 5])->assertUnauthorized();
        $this->deleteJson($this->reviewUrl($person))->assertUnauthorized();

        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_ratings_below_one_and_above_five_are_rejected(): void
    {
        $user = $this->user();
        $person = $this->person();

        $this->actingAs($user)
            ->postJson($this->reviewUrl($person), ['rating' => 0])
            ->assertStatus(422)
            ->assertJsonValidationErrors('rating');

        $this->actingAs($user)
            ->postJson($this->reviewUrl($person), ['rating' => 6])
            ->assertStatus(422)
            ->assertJsonValidationErrors('rating');

        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_a_missing_rating_is_rejected(): void
    {
        $user = $this->user();
        $person = $this->person();

        $this->actingAs($user)
            ->postJson($this->reviewUrl($person), ['comment' => 'No rating given.'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('rating');

        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_a_comment_longer_than_500_characters_is_rejected(): void
    {
        $user = $this->user();
        $person = $this->person();

        $this->actingAs($user)
            ->postJson($this->reviewUrl($person), [
                'rating' => 4,
                'comment' => str_repeat('a', 501),
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('comment');

        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_posting_twice_updates_the_same_review(): void
    {
        $user = $this->user();
        $person = $this->person();

        $this->actingAs($user)
            ->postJson($this->reviewUrl($person), ['rating' => 3, 'comment' => 'First take.'])
            ->assertOk();

        $this->actingAs($user)
            ->postJson($this->reviewUrl($person), ['rating' => 5, 'comment' => 'Second take.'])
            ->assertOk();

        $this->assertDatabaseCount('reviews', 1);
        $this->assertDatabaseHas('reviews', [
            'user_id' => $user->id,
            'person_id' => $person->id,
            'rating' => 5,
            'comment' => 'Second take.',
        ]);
    }

    public function test_a_user_cannot_delete_someone_elses_review(): void
    {
        $author = $this->user(['name' => 'Original Author']);
        $other = $this->user(['name' => 'Other Student']);
        $person = $this->person();
        $review = $this->makeReview($author, $person, 4, 'Keep me.');

        $this->actingAs($other)
            ->deleteJson($this->reviewUrl($person))
            ->assertNotFound();

        $this->assertDatabaseHas('reviews', [
            'id' => $review->id,
            'user_id' => $author->id,
            'rating' => 4,
        ]);
    }

    public function test_a_user_can_delete_their_own_review(): void
    {
        $user = $this->user();
        $person = $this->person();
        $this->makeReview($user, $person, 4, 'Remove me.');

        $this->actingAs($user)
            ->deleteJson($this->reviewUrl($person))
            ->assertOk()
            ->assertJsonPath('reviews_count', 0)
            ->assertJsonPath('avg_rating', null);

        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_the_response_reports_the_correct_average_and_count(): void
    {
        $person = $this->person();
        $first = $this->user();
        $second = $this->user();
        $third = $this->user();

        $this->actingAs($first)
            ->postJson($this->reviewUrl($person), ['rating' => 5])
            ->assertOk();

        $this->actingAs($second)
            ->postJson($this->reviewUrl($person), ['rating' => 4])
            ->assertOk();

        $response = $this->actingAs($third)
            ->postJson($this->reviewUrl($person), ['rating' => 4])
            ->assertOk();

        $response->assertJsonPath('avg_rating', 4.3);
        $response->assertJsonPath('reviews_count', 3);
        $response->assertJsonPath('review.rating', 4);
        $response->assertJsonPath('review.is_mine', true);

        $this->actingAs($third)
            ->getJson($this->reviewUrl($person))
            ->assertOk()
            ->assertJsonPath('avg_rating', 4.3)
            ->assertJsonPath('reviews_count', 3)
            ->assertJsonCount(3, 'reviews');
    }

    public function test_anonymous_accounts_are_shown_as_anonymous_student(): void
    {
        $person = $this->person();
        $anonymous = $this->user([
            'name' => 'Hidden Student',
            'email' => 'hidden.student@example.com',
            'account_type' => 'anonymous',
        ]);

        $this->actingAs($anonymous)
            ->postJson($this->reviewUrl($person), ['rating' => 4, 'comment' => 'Solid class.'])
            ->assertOk();

        $response = $this->actingAs($anonymous)
            ->getJson($this->reviewUrl($person))
            ->assertOk();

        $response->assertJsonPath('reviews.0.author_label', 'Anonymous student');
        $response->assertJsonPath('reviews.0.rating', 4);
        $response->assertJsonPath('reviews.0.comment', 'Solid class.');
        $response->assertJsonPath('reviews.0.is_mine', true);

        $content = $response->getContent();
        $this->assertStringNotContainsString('hidden.student@example.com', $content);
        $this->assertStringNotContainsString('Hidden Student', $content);
        $this->assertStringNotContainsString('user_id', $content);
    }

    public function test_public_accounts_are_shown_with_their_display_name(): void
    {
        $person = $this->person();
        $public = $this->user(['name' => 'Public Student', 'account_type' => 'public']);

        $this->actingAs($public)
            ->postJson($this->reviewUrl($person), ['rating' => 3])
            ->assertOk();

        $this->actingAs($public)
            ->getJson($this->reviewUrl($person))
            ->assertOk()
            ->assertJsonPath('reviews.0.author_label', 'Public Student');
    }

    public function test_comments_are_trimmed_and_blank_comments_are_saved_as_null(): void
    {
        $user = $this->user();
        $person = $this->person();

        $this->actingAs($user)
            ->postJson($this->reviewUrl($person), ['rating' => 4, 'comment' => '  Very helpful.  '])
            ->assertOk();

        $this->assertDatabaseHas('reviews', [
            'user_id' => $user->id,
            'person_id' => $person->id,
            'comment' => 'Very helpful.',
        ]);

        $this->actingAs($user)
            ->postJson($this->reviewUrl($person), ['rating' => 4, 'comment' => '   '])
            ->assertOk();

        $this->assertDatabaseHas('reviews', [
            'user_id' => $user->id,
            'person_id' => $person->id,
            'comment' => null,
        ]);
    }

    public function test_the_people_api_returns_the_average_rating_and_review_count(): void
    {
        $person = $this->person();
        $first = $this->user();
        $second = $this->user();

        $this->actingAs($first)
            ->postJson($this->reviewUrl($person), ['rating' => 5])
            ->assertOk();

        $this->actingAs($second)
            ->postJson($this->reviewUrl($person), ['rating' => 4])
            ->assertOk();

        $this->actingAs($first)
            ->getJson('/api/people?category=professor')
            ->assertOk()
            ->assertJsonPath('0.id', $person->id)
            ->assertJsonPath('0.avg_rating', 4.5)
            ->assertJsonPath('0.reviews_count', 2);
    }

    public function test_people_without_reviews_have_no_average_rating(): void
    {
        $this->person();

        $this->actingAs($this->user())
            ->getJson('/api/people?category=professor')
            ->assertOk()
            ->assertJsonPath('0.avg_rating', null)
            ->assertJsonPath('0.reviews_count', 0);
    }
}
