<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'account_type' => ['required', 'in:public,anonymous'],
        ]);

        $request->user()->update($validated);

        return response()->json([
            'message' => 'Profile saved.',
            'profile' => [
                'name' => $request->user()->name,
                'account_type' => $request->user()->account_type,
            ],
        ]);
    }
}
