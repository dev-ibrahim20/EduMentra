<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCustomerReviewRequest;
use App\Http\Requests\UpdateCustomerReviewRequest;
use App\Models\CustomerReview;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class CustomerReviewController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();

        $reviews = CustomerReview::query()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $term = '%'.$search.'%';

                $query->where(function (Builder $query) use ($term): void {
                    $query->where('name', 'like', $term)
                        ->orWhere('comment', 'like', $term)
                        ->orWhere('system_type', 'like', $term);
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.customer-reviews.index', [
            'reviews' => $reviews,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.customer-reviews.form', [
            'customerReview' => new CustomerReview,
        ]);
    }

    public function store(StoreCustomerReviewRequest $request): RedirectResponse
    {
        $attributes = $request->safe()->only([...CustomerReview::translationColumns(), 'name', 'comment', 'system_type']);
        $image = $request->file('image');
        $attributes['image_path'] = $image instanceof UploadedFile
            ? $this->storeImage($image)
            : null;

        CustomerReview::create($attributes);

        return redirect()
            ->route('admin.customer-reviews.index')
            ->with('status', 'تمت إضافة رأي العميل بنجاح.');
    }

    public function edit(CustomerReview $customerReview): View
    {
        return view('admin.customer-reviews.form', compact('customerReview'));
    }

    public function update(
        UpdateCustomerReviewRequest $request,
        CustomerReview $customerReview,
    ): RedirectResponse {
        $attributes = $request->safe()->only([...CustomerReview::translationColumns(), 'name', 'comment', 'system_type']);
        $previousImagePath = $customerReview->image_path;
        $image = $request->file('image');

        if ($image instanceof UploadedFile) {
            $attributes['image_path'] = $this->storeImage($image);
        }

        $customerReview->update($attributes);

        if (isset($attributes['image_path']) && $previousImagePath !== null) {
            $this->deleteImage($previousImagePath);
        }

        return redirect()
            ->route('admin.customer-reviews.index')
            ->with('status', 'تم تحديث رأي العميل بنجاح.');
    }

    public function destroy(CustomerReview $customerReview): RedirectResponse
    {
        $imagePath = $customerReview->image_path;
        $customerReview->delete();

        if ($imagePath !== null) {
            $this->deleteImage($imagePath);
        }

        return redirect()
            ->route('admin.customer-reviews.index')
            ->with('status', 'تم حذف رأي العميل بنجاح.');
    }

    private function storeImage(UploadedFile $image): string
    {
        $path = $image->storePublicly('customer-reviews', 'public');

        if ($path === false) {
            throw new RuntimeException('تعذر حفظ صورة رأي العميل.');
        }

        return $path;
    }

    private function deleteImage(string $path): void
    {
        $disk = Storage::disk('public');

        if ($disk->exists($path) && ! $disk->delete($path)) {
            Log::warning('تعذر حذف صورة رأي العميل من التخزين.', ['path' => $path]);
        }
    }
}
