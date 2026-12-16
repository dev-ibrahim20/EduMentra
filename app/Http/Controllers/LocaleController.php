<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LocaleController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'locale' => ['required', 'string', Rule::in(array_keys(config('localization.supported')))],
        ]);

        $locale = $validated['locale'];
        $request->session()->put('locale', $locale);

        $previousUrl = parse_url(url()->previous());

        if (($previousUrl['host'] ?? null) !== $request->getHost()) {
            return redirect()->route('admin.login');
        }

        $segments = array_values(array_filter(
            explode('/', trim($previousUrl['path'] ?? '/', '/')),
            static fn (string $segment): bool => $segment !== '',
        ));

        if (($segments[0] ?? null) !== 'edu') {
            return redirect()->route('admin.login');
        }

        if (isset($segments[1]) && array_key_exists($segments[1], config('localization.supported'))) {
            $segments[1] = $locale;
        } elseif (($segments[1] ?? null) !== 'admin') {
            array_splice($segments, 1, 0, [$locale]);
        }

        $destination = '/'.implode('/', $segments);

        if (isset($previousUrl['query'])) {
            $destination .= '?'.$previousUrl['query'];
        }

        return redirect()->to($destination);
    }
}
