<?php

namespace App\Http\Controllers;

use App\Models\Person;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * How many reviews are returned per page.
     */
    private const PER_PAGE = 10;

    /**
     * Label used whenever the author chose to stay anonymous.
     */
    private const ANONYMOUS_LABEL = 'Anonymous student';

    /**
     * Latest reviews for a person together with the running average.
     */
    public function index(Request $request, Person $person): JsonResponse
    {
        $user = $request->user();

        $reviews = $person->reviews()
            ->with('user')
            ->latest()
            ->paginate(self::PER_PAGE);

        return response()->json([
            ...$this->statsFor($person),
            'my_review' => $this->myReviewFor($user, $person),
            'reviews' => $reviews->getCollection()
                ->map(fn (Review $review): array => $this->payloadFor($review, $user))
                ->values(),
            'pagination' => [
                'current_page' => $reviews->currentPage(),
                'last_page' => $reviews->lastPage(),
                'per_page' => $reviews->perPage(),
                'total' => $reviews->total(),
            ],
        ]);
    }

    /**
     * Store or update the signed in user's own review for a person.
     */
    public function store(Request $request, Person $person): JsonResponse
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:500'],
        ]);

        $user = $request->user();

        $comment = $validated['comment'] ?? null;
        $comment = is_string($comment) ? trim($comment) : null;
        if ($comment === '') {
            $comment = null;
        }

        // The author and the reviewed person are never taken from the payload.
        // Unguarding is required because both keys are intentionally kept
        // out of the mass assignable attributes of the model.
        $review = Review::unguarded(fn (): Review => Review::updateOrCreate(
            [
                'user_id' => $user->id,
                'person_id' => $person->id,
            ],
            [
                'rating' => (int) $validated['rating'],
                'comment' => $comment,
            ]
        ));

        $review->loadMissing('user');

        return response()->json([
            'message' => 'Your review has been saved.',
            'review' => $this->payloadFor($review, $user),
            ...$this->statsFor($person),
        ]);
    }

    /**
     * Remove the signed in user's own review for a person.
     */
    public function destroy(Request $request, Person $person): JsonResponse
    {
        $review = $person->reviews()
            ->where('user_id', $request->user()->id)
            ->first();

        if (! $review) {
            return response()->json([
                'message' => 'You have not reviewed this person yet.',
            ], 404);
        }

        $review->delete();

        return response()->json([
            'message' => 'Your review has been deleted.',
            ...$this->statsFor($person),
        ]);
    }

    /**
     * Average rating and review count for a person.
     *
     * @return array{avg_rating: float|null, reviews_count: int}
     */
    private function statsFor(Person $person): array
    {
        $stats = $person->reviews()
            ->selectRaw('COUNT(*) as reviews_count, AVG(rating) as avg_rating')
            ->first();

        $count = (int) ($stats->reviews_count ?? 0);

        return [
            'avg_rating' => $count > 0 ? round((float) $stats->avg_rating, 1) : null,
            'reviews_count' => $count,
        ];
    }

    /**
     * The review of the signed in user, when there is one.
     */
    private function myReviewFor(?User $user, Person $person): ?array
    {
        if (! $user) {
            return null;
        }

        $review = $person->reviews()
            ->where('user_id', $user->id)
            ->first();

        return $review ? $this->payloadFor($review, $user) : null;
    }

    /**
     * Public shape of a review. No identifier of the author is exposed.
     */
    private function payloadFor(Review $review, ?User $user): array
    {
        return [
            'id' => $review->id,
            'rating' => (int) $review->rating,
            'comment' => $review->comment,
            'created_at' => $review->created_at?->diffForHumans() ?? '',
            'author_label' => $this->authorLabelFor($review),
            'is_mine' => $user !== null && (int) $review->user_id === (int) $user->id,
        ];
    }

    /**
     * Display name of the author, or a generic label for anonymous accounts.
     */
    private function authorLabelFor(Review $review): string
    {
        $author = $review->user;

        if (! $author || $author->account_type === 'anonymous') {
            return self::ANONYMOUS_LABEL;
        }

        $name = trim((string) $author->name);

        return $name === '' ? self::ANONYMOUS_LABEL : $name;
    }
}
