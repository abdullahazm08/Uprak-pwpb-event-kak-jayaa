<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EventStatus;
use App\Enums\RegistrationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\EventRequest;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class EventController extends Controller
{
    /**
     * Show all events for admin management.
     */
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $status = EventStatus::tryFrom($request->string('status')->toString());

        $events = Event::query()
            ->withCount(['registrations', 'activeRegistrations'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%")
                        ->orWhere('sport_type', 'like', "%{$search}%");
                });
            })
            ->when($status, fn ($query) => $query->where('status', $status->value))
            ->orderByDesc('start_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.events.index', [
            'events' => $events,
            'search' => $search,
            'status' => $status,
            'statuses' => EventStatus::cases(),
        ]);
    }

    /**
     * Show the form for creating a new event.
     */
    public function create(): View
    {
        return view('admin.events.create', [
            'event' => new Event(['status' => EventStatus::Published, 'quota' => 50, 'price' => 0]),
        ]);
    }

    /**
     * Store a newly created event.
     */
    public function store(EventRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $posterPath = $this->storePoster($request);

        $event = Event::create([
            ...Arr::except($validated, ['poster']),
            'poster_path' => $posterPath,
            'slug' => Event::uniqueSlug($validated['title']),
            'created_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('admin.events.index')
            ->with('status', 'Event "'.$event->title.'" berhasil dibuat.');
    }

    /**
     * Show the form for editing an event.
     */
    public function edit(Event $event): View
    {
        return view('admin.events.edit', compact('event'));
    }

    /**
     * Update an existing event.
     */
    public function update(EventRequest $request, Event $event): RedirectResponse
    {
        $validated = $request->validated();
        $attributes = Arr::except($validated, ['poster']);

        if ($request->hasFile('poster')) {
            $this->deletePoster($event);
            $attributes['poster_path'] = $this->storePoster($request);
        }

        $event->update($attributes);

        return redirect()
            ->route('admin.events.index')
            ->with('status', 'Event "'.$event->title.'" berhasil diperbarui.');
    }

    /**
     * Delete an event that has no active registrations.
     */
    public function destroy(Event $event): RedirectResponse
    {
        $activeRegistrations = $event->registrations()
            ->where('status', '!=', RegistrationStatus::Cancelled->value)
            ->count();

        if ($activeRegistrations > 0) {
            return back()->withErrors([
                'event' => 'Event tidak dapat dihapus karena masih memiliki pendaftaran aktif. Batalkan pendaftaran atau ubah status event menjadi draft terlebih dahulu.',
            ]);
        }

        $this->deletePoster($event);
        $event->delete();

        return redirect()
            ->route('admin.events.index')
            ->with('status', 'Event "'.$event->title.'" berhasil dihapus.');
    }

    private function storePoster(EventRequest $request): ?string
    {
        return $request->hasFile('poster')
            ? $request->file('poster')->store('event-posters', 'public')
            : null;
    }

    private function deletePoster(Event $event): void
    {
        if ($event->poster_path) {
            Storage::disk('public')->delete($event->poster_path);
        }
    }
}
