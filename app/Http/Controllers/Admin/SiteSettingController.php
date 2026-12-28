<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateSiteSettingRequest;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class SiteSettingController extends Controller
{
    public function edit(): View
    {
        $siteSetting = SiteSetting::query()
            ->where('setting_key', 'general')
            ->firstOrNew(['setting_key' => 'general']);

        return view('admin.site-settings.form', compact('siteSetting'));
    }

    public function update(UpdateSiteSettingRequest $request): RedirectResponse
    {
        $siteSetting = SiteSetting::query()
            ->where('setting_key', 'general')
            ->firstOrNew(['setting_key' => 'general']);
        $attributes = $request->safe()->only([...SiteSetting::translationColumns(),
            'address',
            'phone',
            'gmail',
            'whatsapp_number',
        ]);
        $previousVideoPath = $siteSetting->video;
        $video = $request->file('video');

        if ($video instanceof UploadedFile) {
            $videoPath = $video->storePubliclyAs(
                'site-settings',
                Str::random(40).'.'.strtolower($video->getClientOriginalExtension()),
                'public',
            );

            if ($videoPath === false) {
                throw new RuntimeException('تعذر حفظ فيديو إعدادات الموقع.');
            }

            $attributes['video'] = $videoPath;
        }

        $siteSetting->fill($attributes);
        $siteSetting->save();

        if (isset($attributes['video']) && is_string($previousVideoPath)) {
            $this->deleteVideo($previousVideoPath);
        }

        return redirect()
            ->route('admin.site-settings.edit')
            ->with('status', 'تم حفظ إعدادات الموقع بنجاح.');
    }

    private function deleteVideo(string $path): void
    {
        $disk = Storage::disk('public');

        if ($disk->exists($path) && ! $disk->delete($path)) {
            Log::warning('تعذر حذف فيديو إعدادات الموقع من التخزين.', ['path' => $path]);
        }
    }
}
