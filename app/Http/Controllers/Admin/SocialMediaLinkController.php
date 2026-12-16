<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSocialMediaLinkRequest;
use App\Http\Requests\UpdateSocialMediaLinkRequest;
use App\Models\SocialMediaLink;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SocialMediaLinkController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $status = $request->string('status')->toString();

        $links = SocialMediaLink::query()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('platform', 'like', '%'.$search.'%')
                        ->orWhere('url', 'like', '%'.$search.'%');
                });
            })
            ->when(in_array($status, ['active', 'inactive'], true), function (Builder $query) use ($status): void {
                $query->where('is_active', $status === 'active');
            })
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.social-media-links.index', [
            'links' => $links,
            'search' => $search,
            'status' => $status,
            'totalCount' => SocialMediaLink::query()->count(),
            'activeCount' => SocialMediaLink::query()->where('is_active', true)->count(),
            'inactiveCount' => SocialMediaLink::query()->where('is_active', false)->count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.social-media-links.form', [
            'socialMediaLink' => new SocialMediaLink,
        ]);
    }

    public function store(StoreSocialMediaLinkRequest $request): RedirectResponse
    {
        $attributes = $request->safe()->only(['platform', 'url', 'sort_order']);
        $attributes['is_active'] = $request->boolean('is_active');

        SocialMediaLink::create($attributes);

        return redirect()
            ->route('admin.social-media-links.index')
            ->with('status', 'تمت إضافة رابط السوشيال ميديا بنجاح.');
    }

    public function edit(SocialMediaLink $socialMediaLink): View
    {
        return view('admin.social-media-links.form', compact('socialMediaLink'));
    }

    public function update(
        UpdateSocialMediaLinkRequest $request,
        SocialMediaLink $socialMediaLink,
    ): RedirectResponse {
        $attributes = $request->safe()->only(['platform', 'url', 'sort_order']);
        $attributes['is_active'] = $request->boolean('is_active');
        $socialMediaLink->update($attributes);

        return redirect()
            ->route('admin.social-media-links.index')
            ->with('status', 'تم تحديث رابط السوشيال ميديا بنجاح.');
    }

    public function destroy(SocialMediaLink $socialMediaLink): RedirectResponse
    {
        $socialMediaLink->delete();

        return redirect()
            ->route('admin.social-media-links.index')
            ->with('status', 'تم حذف رابط السوشيال ميديا بنجاح.');
    }
}
