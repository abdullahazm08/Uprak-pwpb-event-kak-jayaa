<?php

namespace App\Http\Controllers;

use App\Enums\EventStatus;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends Controller
{
    /**
     * Show the public event catalogue.
     */
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $sport = $request->string('sport')->trim()->toString();

        $events = Event::query()
            ->published()
            ->where('start_at', '>', now())
            ->withCount('activeRegistrations')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%")
                        ->orWhere('sport_type', 'like', "%{$search}%");
                });
            })
            ->when($sport !== '', fn ($query) => $query->where('sport_type', $sport))
            ->orderBy('start_at')
            ->paginate(9)
            ->withQueryString();

        $sportTypes = Event::query()
            ->published()
            ->where('start_at', '>', now())
            ->orderBy('sport_type')
            ->distinct()
            ->pluck('sport_type');

        return view('events.index', compact('events', 'sportTypes', 'search', 'sport'));
    }

    /**
     * Show a single event.
     */
    public function show(Request $request, Event $event): View
    {
        $isAdmin = $request->user()?->isAdmin() ?? false;

        abort_unless($event->status === EventStatus::Published || $isAdmin, 404);

        $event->loadCount('activeRegistrations');

        $registration = $request->user()
            ? $event->registrations()
                ->where('user_id', $request->user()->id)
                ->latest()
                ->first()
            : null;

        $otherEvents = Event::query()
            ->published()
            ->whereKeyNot($event->id)
            ->where('start_at', '>', now())
            ->withCount('activeRegistrations')
            ->orderBy('start_at')
            ->limit(3)
            ->get();

        return view('events.show', compact('event', 'registration', 'otherEvents'));
    }
}
