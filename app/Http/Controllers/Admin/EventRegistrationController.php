<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEventRegistrationRequest;
use App\Http\Requests\UpdateEventRegistrationRequest;
use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EventRegistrationController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:150'],
            'event_id' => ['nullable', 'integer', 'exists:events,id'],
        ]);
        $search = trim($filters['search'] ?? '');
        $eventId = $filters['event_id'] ?? null;

        $registrations = EventRegistration::query()
            ->with('event:id,name,title,date,event_price')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $term = '%'.$search.'%';
                $query->where(function (Builder $query) use ($term): void {
                    $query->where('name', 'like', $term)
                        ->orWhere('whatsapp_number', 'like', $term)
                        ->orWhere('nationality', 'like', $term)
                        ->orWhere('notes', 'like', $term)
                        ->orWhereHas('event', function (Builder $query) use ($term): void {
                            $query->where('name', 'like', $term)
                                ->orWhere('title', 'like', $term);
                        });
                });
            })
            ->when($eventId !== null, fn (Builder $query) => $query->where('event_id', $eventId))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.event-registrations.index', [
            'registrations' => $registrations,
            'events' => Event::query()->orderBy('date')->get(['id', 'name', 'date']),
            'search' => $search,
            'eventId' => $eventId,
            'totalCount' => EventRegistration::query()->count(),
            'totalAttendees' => EventRegistration::query()->sum('count'),
        ]);
    }

    public function create(): View
    {
        return view('admin.event-registrations.form', [
            'events' => Event::query()->orderBy('date')->get(['id', 'name', 'title', 'date', 'event_price']),
            'eventRegistration' => new EventRegistration,
        ]);
    }

    public function store(StoreEventRegistrationRequest $request): RedirectResponse
    {
        $attributes = $request->safe()->only([
            'event_id',
            'name',
            'whatsapp_number',
            'count',
            'nationality',
            'notes',
        ]);

        DB::transaction(function () use ($attributes): void {
            $event = Event::query()
                ->lockForUpdate()
                ->findOrFail((int) $attributes['event_id']);
            $unitPrice = (string) $event->event_price;

            EventRegistration::create(array_merge($attributes, [
                'event_price_snapshot' => $unitPrice,
                'cost' => EventRegistration::calculateCost($unitPrice, (int) $attributes['count']),
            ]));
        });

        return redirect()
            ->route('admin.event-registrations.index')
            ->with('status', 'تمت إضافة التسجيل بنجاح وحساب التكلفة تلقائيًا.');
    }

    public function edit(EventRegistration $eventRegistration): View
    {
        return view('admin.event-registrations.form', [
            'events' => Event::query()->orderBy('date')->get(['id', 'name', 'title', 'date', 'event_price']),
            'eventRegistration' => $eventRegistration->load('event'),
        ]);
    }

    public function update(
        UpdateEventRegistrationRequest $request,
        EventRegistration $eventRegistration,
    ): RedirectResponse {
        $attributes = $request->safe()->only([
            'event_id',
            'name',
            'whatsapp_number',
            'count',
            'nationality',
            'notes',
        ]);

        DB::transaction(function () use ($attributes, $eventRegistration): void {
            if ((int) $attributes['event_id'] === (int) $eventRegistration->event_id) {
                $unitPrice = (string) $eventRegistration->event_price_snapshot;
            } else {
                $event = Event::query()
                    ->lockForUpdate()
                    ->findOrFail((int) $attributes['event_id']);
                $unitPrice = (string) $event->event_price;
            }

            $eventRegistration->update(array_merge($attributes, [
                'event_price_snapshot' => $unitPrice,
                'cost' => EventRegistration::calculateCost($unitPrice, (int) $attributes['count']),
            ]));
        });

        return redirect()
            ->route('admin.event-registrations.index')
            ->with('status', 'تم تحديث بيانات التسجيل وإعادة حساب التكلفة.');
    }

    public function destroy(EventRegistration $eventRegistration): RedirectResponse
    {
        $eventRegistration->delete();

        return redirect()
            ->route('admin.event-registrations.index')
            ->with('status', 'تم حذف التسجيل بنجاح.');
    }
}
