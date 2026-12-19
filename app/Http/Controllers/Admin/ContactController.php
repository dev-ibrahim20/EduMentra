<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactRequest;
use App\Http\Requests\UpdateContactRequest;
use App\Models\Contact;
use App\Models\ProgramDetail;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:254'],
        ]);
        $search = trim($filters['search'] ?? '');

        $contacts = Contact::query()
            ->with('course.program')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $term = '%'.$search.'%';
                $query->where(function (Builder $query) use ($term): void {
                    $query->where('name', 'like', $term)
                        ->orWhere('email', 'like', $term)
                        ->orWhere('phone', 'like', $term)
                        ->orWhere('nationality', 'like', $term)
                        ->orWhere('learning_mode', 'like', $term)
                        ->orWhere('message', 'like', $term);
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.contacts.index', [
            'contacts' => $contacts,
            'search' => $search,
            'totalCount' => Contact::query()->count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.contacts.form', [
            'contact' => new Contact,
            'courses' => ProgramDetail::query()->with('program')->latest()->get(),
        ]);
    }

    public function store(StoreContactRequest $request): RedirectResponse
    {
        Contact::create($request->validated());

        return redirect()
            ->route('admin.contacts.index')
            ->with('status', 'تمت إضافة رسالة التواصل بنجاح.');
    }

    public function edit(Contact $contact): View
    {
        return view('admin.contacts.form', [
            'contact' => $contact,
            'courses' => ProgramDetail::query()->with('program')->latest()->get(),
        ]);
    }

    public function update(UpdateContactRequest $request, Contact $contact): RedirectResponse
    {
        $contact->update($request->validated());

        return redirect()
            ->route('admin.contacts.index')
            ->with('status', 'تم تحديث رسالة التواصل بنجاح.');
    }

    public function destroy(Contact $contact): RedirectResponse
    {
        $contact->delete();

        return redirect()
            ->route('admin.contacts.index')
            ->with('status', 'تم حذف رسالة التواصل بنجاح.');
    }
}
