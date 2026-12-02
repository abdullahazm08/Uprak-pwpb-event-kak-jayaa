<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Show the public landing page.
     */
    public function __invoke(): View
    {
        $events = Event::query()
            ->published()
            ->where('start_at', '>', now())
            ->withCount('activeRegistrations')
            ->orderBy('start_at')
            ->limit(6)
            ->get();

        $stats = [
            'events' => Event::query()->published()->where('start_at', '>', now())->count(),
            'participants' => Event::query()->published()->withCount('activeRegistrations')->get()->sum('active_registrations_count'),
            'sports' => Event::query()->published()->where('start_at', '>', now())->distinct()->count('sport_type'),
        ];

        return view('home', compact('events', 'stats'));
    }
}
