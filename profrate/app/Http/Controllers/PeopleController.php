<?php

namespace App\Http\Controllers;

use App\Models\Person;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PeopleController extends Controller
{
    /**
     * Generic avatar used until a real photo is uploaded for a person.
     */
    private const PLACEHOLDER_IMAGE = 'images/placeholder-person.png';

    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'category' => ['required', Rule::in(['professor', 'staff', 'guard'])],
            'group' => ['nullable', 'string', 'max:255'],
        ]);

        $people = Person::where('category', $validated['category'])
            ->when(
                $validated['group'] ?? null,
                fn ($query, string $group) => $query->where('group_label', $group)
            )
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->orderBy('id')
            ->get()
            ->map(fn (Person $person): array => [
                'id' => $person->id,
                'name' => $person->name,
                'department_or_role' => $person->department_or_role,
                'group_label' => $person->group_label,
                'image_url' => $person->image_path ? asset($person->image_path) : null,
                'is_placeholder' => $person->image_path === self::PLACEHOLDER_IMAGE,
                'avg_rating' => $person->reviews_count > 0
                    ? round((float) $person->reviews_avg_rating, 1)
                    : null,
                'reviews_count' => (int) $person->reviews_count,
            ]);

        return response()->json($people);
    }
}
