<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInstructorRequest;
use App\Http\Requests\UpdateInstructorRequest;
use App\Models\Instructor;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class InstructorController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:150'],
        ]);
        $search = trim($filters['search'] ?? '');

        $instructors = Instructor::query()
            ->withCount('certificates')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $term = '%'.$search.'%';
                $query->where(function (Builder $query) use ($term): void {
                    $query->where('name', 'like', $term)
                        ->orWhere('description', 'like', $term)
                        ->orWhere('specialization', 'like', $term)
                        ->orWhere('title_job', 'like', $term);
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.instructors.index', [
            'instructors' => $instructors,
            'search' => $search,
            'totalCount' => Instructor::query()->count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.instructors.form', [
            'instructor' => new Instructor,
        ]);
    }

    public function store(StoreInstructorRequest $request): RedirectResponse
    {
        $attributes = $request->safe()->only([...Instructor::translationColumns(),
            'name',
            'description',
            'specialization',
            'title_job',
            'language',
            'teacher_format',
            'teaching_focus',
            'experience',
        ]);
        $uploadedPaths = [];

        try {
            $attributes['picture'] = $this->storePicture($request->file('picture'), 'instructors');
            $uploadedPaths[] = $attributes['picture'];
            $certificates = $this->storeCertificates($request->validated('certificates', []), $uploadedPaths);

            DB::transaction(function () use ($attributes, $certificates): void {
                $instructor = Instructor::create($attributes);

                foreach ($certificates as $certificate) {
                    $instructor->certificates()->create($certificate);
                }
            });
        } catch (Throwable $exception) {
            $this->deletePictures($uploadedPaths);

            throw $exception;
        }

        return redirect()
            ->route('admin.instructors.index')
            ->with('status', 'تمت إضافة المدرب بنجاح.');
    }

    public function edit(Instructor $instructor): View
    {
        return view('admin.instructors.form', [
            'instructor' => $instructor->load('certificates'),
        ]);
    }

    public function update(
        UpdateInstructorRequest $request,
        Instructor $instructor,
    ): RedirectResponse {
        $attributes = $request->safe()->only([...Instructor::translationColumns(),
            'name',
            'description',
            'specialization',
            'title_job',
            'language',
            'teacher_format',
            'teaching_focus',
            'experience',
        ]);
        $previousPicturePath = $instructor->picture;
        $picture = $request->file('picture');
        $uploadedPaths = [];
        $removedCertificatePaths = [];

        try {
            if ($picture instanceof UploadedFile) {
                $attributes['picture'] = $this->storePicture($picture, 'instructors');
                $uploadedPaths[] = $attributes['picture'];
            }

            $certificates = $this->storeCertificates(
                $request->validated('certificates', []),
                $uploadedPaths,
            );
            $removedCertificateIds = $request->validated('remove_certificates', []);
            $certificateTranslations = $request->validated('certificate_translations', []);

            DB::transaction(function () use (
                $attributes,
                $certificates,
                $removedCertificateIds,
                $certificateTranslations,
                $instructor,
                &$removedCertificatePaths,
            ): void {
                $instructor->update($attributes);

                foreach ($instructor->certificates()->whereKey(array_keys($certificateTranslations))->get() as $existingCertificate) {
                    $existingCertificate->update([
                        'name_ar' => $certificateTranslations[$existingCertificate->id]['name_ar'] ?? null,
                        'name_zh' => $certificateTranslations[$existingCertificate->id]['name_zh'] ?? null,
                    ]);
                }

                if ($removedCertificateIds !== []) {
                    $certificatesToRemove = $instructor->certificates()
                        ->whereIn('id', $removedCertificateIds)
                        ->get(['id', 'picture']);
                    $removedCertificatePaths = $certificatesToRemove->pluck('picture')->all();
                    $instructor->certificates()
                        ->whereIn('id', $certificatesToRemove->modelKeys())
                        ->delete();
                }

                foreach ($certificates as $certificate) {
                    $instructor->certificates()->create($certificate);
                }
            });
        } catch (Throwable $exception) {
            $this->deletePictures($uploadedPaths);

            throw $exception;
        }

        if (isset($attributes['picture']) && is_string($previousPicturePath)) {
            $this->deletePictures([$previousPicturePath]);
        }

        $this->deletePictures($removedCertificatePaths);

        return redirect()
            ->route('admin.instructors.index')
            ->with('status', 'تم تحديث بيانات المدرب بنجاح.');
    }

    public function destroy(Instructor $instructor): RedirectResponse
    {
        $picturePaths = [$instructor->picture];
        $picturePaths = array_merge(
            $picturePaths,
            $instructor->certificates()->pluck('picture')->all(),
        );

        $instructor->delete();
        $this->deletePictures($picturePaths);

        return redirect()
            ->route('admin.instructors.index')
            ->with('status', 'تم حذف المدرب وشهاداته بنجاح.');
    }

    private function storePicture(UploadedFile $picture, string $directory): string
    {
        $path = $picture->storePublicly($directory, 'public');

        if ($path === false) {
            throw new RuntimeException('تعذر حفظ صورة المدرب أو الشهادة.');
        }

        return $path;
    }

    /**
     * @param  array<int|string, array{name: string, name_ar?: string|null, name_zh?: string|null, picture: UploadedFile}>  $certificates
     * @param  array<int, string>  $uploadedPaths
     * @return array<int, array{name: string, name_ar: string|null, name_zh: string|null, picture: string}>
     */
    private function storeCertificates(array $certificates, array &$uploadedPaths): array
    {
        $storedCertificates = [];

        foreach ($certificates as $certificate) {
            $picturePath = $this->storePicture($certificate['picture'], 'instructor-certificates');
            $uploadedPaths[] = $picturePath;
            $storedCertificates[] = [
                'name' => $certificate['name'],
                'name_ar' => $certificate['name_ar'] ?? null,
                'name_zh' => $certificate['name_zh'] ?? null,
                'picture' => $picturePath,
            ];
        }

        return $storedCertificates;
    }

    /**
     * @param  array<int, string>  $paths
     */
    private function deletePictures(array $paths): void
    {
        $disk = Storage::disk('public');

        foreach ($paths as $path) {
            if ($disk->exists($path) && ! $disk->delete($path)) {
                Log::warning('تعذر حذف صورة المدرب أو الشهادة من التخزين.', ['path' => $path]);
            }
        }
    }
}
