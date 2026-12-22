<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBlogRequest;
use App\Http\Requests\UpdateBlogRequest;
use App\Models\Blog;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class BlogController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();

        $blogs = Blog::query()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $term = '%'.$search.'%';
                $query->where(function (Builder $query) use ($term): void {
                    $query->where('name_en', 'like', $term)
                        ->orWhere('name_ar', 'like', $term)
                        ->orWhere('name_zh', 'like', $term)
                        ->orWhere('name', 'like', $term)
                        ->orWhere('short_description', 'like', $term)
                        ->orWhere('short_description_en', 'like', $term)
                        ->orWhere('short_description_ar', 'like', $term)
                        ->orWhere('short_description_zh', 'like', $term)
                        ->orWhere('tag_one', 'like', $term)
                        ->orWhere('tag_one_en', 'like', $term)
                        ->orWhere('tag_one_ar', 'like', $term)
                        ->orWhere('tag_one_zh', 'like', $term)
                        ->orWhere('tag_two', 'like', $term)
                        ->orWhere('tag_two_en', 'like', $term)
                        ->orWhere('tag_two_ar', 'like', $term)
                        ->orWhere('tag_two_zh', 'like', $term);
                });
            })
            ->latest()
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.blogs.index', [
            'blogs' => $blogs,
            'search' => $search,
            'totalCount' => Blog::query()->count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.blogs.form', ['blog' => new Blog]);
    }

    public function store(StoreBlogRequest $request): RedirectResponse
    {
        $attributes = $this->validatedBlogAttributes($request);
        $picture = $request->file('picture');

        if ($picture instanceof UploadedFile) {
            $attributes['picture'] = $this->storePicture($picture);
        }

        Blog::create($attributes);

        return redirect()
            ->route('admin.blogs.index')
            ->with('status', 'تمت إضافة المدونة بنجاح.');
    }

    public function edit(Blog $blog): View
    {
        return view('admin.blogs.form', compact('blog'));
    }

    public function update(UpdateBlogRequest $request, Blog $blog): RedirectResponse
    {
        $attributes = $this->validatedBlogAttributes($request);
        $previousPicture = $blog->picture;
        $picture = $request->file('picture');

        if ($picture instanceof UploadedFile) {
            $attributes['picture'] = $this->storePicture($picture);
        }

        $blog->update($attributes);

        if (isset($attributes['picture']) && $previousPicture !== null) {
            $this->deletePicture($previousPicture);
        }

        return redirect()
            ->route('admin.blogs.index')
            ->with('status', 'تم تحديث المدونة بنجاح.');
    }

    public function destroy(Blog $blog): RedirectResponse
    {
        $picture = $blog->picture;
        $blog->delete();

        $this->deletePicture($picture);

        return redirect()
            ->route('admin.blogs.index')
            ->with('status', 'تم حذف المدونة بنجاح.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedBlogAttributes(StoreBlogRequest $request): array
    {
        $attributes = $request->safe()->only([
            'name_en',
            'name_ar',
            'name_zh',
            'short_description_en',
            'short_description_ar',
            'short_description_zh',
            'reading_time',
            'detailed_description_en',
            'detailed_description_ar',
            'detailed_description_zh',
            'tag_one_en',
            'tag_one_ar',
            'tag_one_zh',
            'tag_two_en',
            'tag_two_ar',
            'tag_two_zh',
            'title',
        ]);
        $attributes['name'] = $attributes['name_en'];
        $attributes['short_description'] = $attributes['short_description_en'];
        $attributes['detailed_description'] = $attributes['detailed_description_en'];
        $attributes['tag_one'] = $attributes['tag_one_en'] ?? null;
        $attributes['tag_two'] = $attributes['tag_two_en'] ?? null;
        $attributes['title'] = array_map(
            static fn (array $question): array => [
                ...$question,
                'question' => $question['question_en'],
                'answer' => $question['answer_en'],
            ],
            $attributes['title'],
        );

        return $attributes;
    }

    private function storePicture(UploadedFile $picture): string
    {
        $path = $picture->storePublicly('blogs', 'public');

        if ($path === false) {
            throw new RuntimeException('تعذر حفظ صورة المدونة.');
        }

        return $path;
    }

    private function deletePicture(?string $path): void
    {
        if ($path === null) {
            return;
        }

        $disk = Storage::disk('public');

        if ($disk->exists($path) && ! $disk->delete($path)) {
            Log::warning('تعذر حذف صورة المدونة من التخزين.', ['path' => $path]);
        }
    }
}
