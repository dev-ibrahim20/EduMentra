<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOfferRequest;
use App\Http\Requests\UpdateOfferRequest;
use App\Models\Offer;
use App\Models\ProgramDetail;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class OfferController extends Controller
{
    public function index(): View
    {
        return view('admin.offers.index', [
            'offers' => Offer::query()
                ->with(['courses.program:id,name'])
                ->latest()
                ->paginate(10),
            'totalCount' => Offer::query()->count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.offers.form', [
            'offer' => new Offer,
            'courses' => $this->availableCourses(),
            'selectedCourseIds' => [],
        ]);
    }

    public function store(StoreOfferRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request): void {
            $offer = Offer::create($request->safe()->only([...Offer::translationColumns(),
                'name',
                'count_student',
                'price_type',
                'price',
                'price_after_discount',
            ]));

            $offer->courses()->sync($request->validated('courses'));
        });

        return redirect()
            ->route('admin.offers.index')
            ->with('status', 'تمت إضافة العرض بنجاح.');
    }

    public function edit(Offer $offer): View
    {
        $offer->load('courses');

        return view('admin.offers.form', [
            'offer' => $offer,
            'courses' => $this->availableCourses(),
            'selectedCourseIds' => $offer->courses->modelKeys(),
        ]);
    }

    public function update(UpdateOfferRequest $request, Offer $offer): RedirectResponse
    {
        DB::transaction(function () use ($request, $offer): void {
            $offer->update($request->safe()->only([...Offer::translationColumns(),
                'name',
                'count_student',
                'price_type',
                'price',
                'price_after_discount',
            ]));

            $offer->courses()->sync($request->validated('courses'));
        });

        return redirect()
            ->route('admin.offers.index')
            ->with('status', 'تم تحديث العرض بنجاح.');
    }

    public function destroy(Offer $offer): RedirectResponse
    {
        $offer->delete();

        return redirect()
            ->route('admin.offers.index')
            ->with('status', 'تم حذف العرض بنجاح.');
    }

    /**
     * @return Collection<int, ProgramDetail>
     */
    private function availableCourses(): Collection
    {
        return ProgramDetail::query()
            ->with('program:id,name')
            ->where('duration_unit', 'hours')
            ->orderBy('program_id')
            ->orderBy('programming_duration')
            ->get();
    }
}
