<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Action;

class DashboardController extends Controller
{
    public function index()
    {
        $events = Event::with('action')
            ->latest('occurred_at')
            ->take(5)
            ->get();

        $eventsCount = Event::count();

        $averageRating = Event::avg('rating');

        $actionsCount = Action::where('is_active', true)->count();

        return view('dashboard', compact(
            'events',
            'eventsCount',
            'averageRating',
            'actionsCount'
        ));
    }
}
