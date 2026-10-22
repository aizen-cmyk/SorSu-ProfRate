<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Person;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PersonController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->query('category', '');
        abort_unless($category === '' || in_array($category, ['professor', 'staff', 'guard'], true), 404);

        $people = Person::query()
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->orderBy('category')
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.people.index', compact('people', 'category'));
    }

    public function create(): View
    {
        return view('admin.people.form', ['person' => new Person]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePerson($request);
        $person = new Person($validated);
        $person->image_path = $request->file('image')?->store('people', 'public');
        $person->save();

        return redirect()->route('admin.people.index')->with('status', 'Person added.');
    }

    public function edit(Person $person): View
    {
        return view('admin.people.form', compact('person'));
    }

    public function update(Request $request, Person $person): RedirectResponse
    {
        $validated = $this->validatePerson($request);
        $person->fill($validated);

        if ($request->hasFile('image')) {
            if ($person->image_path && str_starts_with($person->image_path, 'people/')) {
                Storage::disk('public')->delete($person->image_path);
            }
            $person->image_path = $request->file('image')->store('people', 'public');
        }
        $person->save();

        return redirect()->route('admin.people.index')->with('status', 'Person updated.');
    }

    public function destroy(Person $person): RedirectResponse
    {
        if ($person->image_path && str_starts_with($person->image_path, 'people/')) {
            Storage::disk('public')->delete($person->image_path);
        }
        $person->delete();

        return redirect()->route('admin.people.index')->with('status', 'Person deleted.');
    }

    private function validatePerson(Request $request): array
    {
        return $request->validate([
            'category' => ['required', Rule::in(['professor', 'staff', 'guard'])],
            'group_label' => ['nullable', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'department_or_role' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }
}
