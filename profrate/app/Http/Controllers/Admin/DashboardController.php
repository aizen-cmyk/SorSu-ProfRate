<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Person;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'userCount' => User::count(),
            'publicCount' => User::where('account_type', 'public')->count(),
            'anonymousCount' => User::where('account_type', 'anonymous')->count(),
            'peopleCounts' => [
                'professor' => Person::where('category', 'professor')->count(),
                'staff' => Person::where('category', 'staff')->count(),
                'guard' => Person::where('category', 'guard')->count(),
            ],
        ]);
    }
}
