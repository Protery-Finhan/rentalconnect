<?php

namespace App\Http\Controllers;

use App\Models\Property;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $stats = [
            'properties' => Property::where('user_id', $user->id)->count(),

            'published' => Property::where('user_id', $user->id)
                ->where('status', 'published')
                ->count(),

            'pending' => Property::where('user_id', $user->id)
                ->where('status', 'pending')
                ->count(),

            'views' => 0,
        ];

        return view('dashboard', compact('stats'));
    }
}