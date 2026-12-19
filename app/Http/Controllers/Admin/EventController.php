<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Models\Event;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:150'],
        ]);
        $search = trim($filters['search'] ?? '');

        $events = Event::query()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $term = '%'.$search.'%';
                $query->where(function (Builder $query) use ($term): void {
                    $query->where('name', 'like', $term)
                        ->orWhere('title', 'like', $term)
                        ->orWhere('description', 'like', $term)
                        ->orWhere('second_description', 'like', $term)
                        ->orWhere('location', 'like', $term);
                });
            })
            ->latest('date')
            ->latest('event_time')
            ->paginate(10)
            ->withQueryString();

        return view('admin.events.index', [
            'events' => $events,
            'search' => $search,
            'totalCount' => Event::query()->count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.events.form', ['event' => new Event]);
    }

    public function store(StoreEventRequest $request): RedirectResponse
    {
        $attributes = $request->safe()->only([...Event::translationColumns(),
            'name',
            'title',
            'description',
            'second_description',
            'date',
            'event_time',
            'time',
            'duration_unit',
            'location',
            'event_price',
        ]);

        if ($request->hasFile('picture')) {
            $attributes['picture'] = $request->file('picture')->store('events', 'public');
        }

        Event::create($attributes);

        return redirect()
            ->route('admin.events.index')
            ->with('status', 'تمت إضافة الفعالية بنجاح.');
    }

    public function edit(Event $event): View
    {
        return view('admin.events.form', compact('event'));
    }

    public function update(UpdateEventRequest $request, Event $event): RedirectResponse
    {
        $attributes = $request->safe()->only([...Event::translationColumns(),
            'name',
            'title',
            'description',
            'second_description',
            'date',
            'event_time',
            'time',
            'duration_unit',
            'location',
            'event_price',
        ]);

        if ($request->hasFile('picture')) {
            if ($event->picture) {
                Storage::disk('public')->delete($event->picture);
            }
            $attributes['picture'] = $request->file('picture')->store('events', 'public');
        }

        $event->update($attributes);

        return redirect()
            ->route('admin.events.index')
            ->with('status', 'تم تحديث بيانات الفعالية بنجاح.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        if ($event->registrations()->exists()) {
            return redirect()
                ->route('admin.events.index')
                ->with('error', 'لا يمكن حذف فعالية لها تسجيلات حضور. احذف التسجيلات أولًا إذا كنت متأكدًا.');
        }

        $event->delete();

        return redirect()
            ->route('admin.events.index')
            ->with('status', 'تم حذف الفعالية بنجاح.');
    }
}
