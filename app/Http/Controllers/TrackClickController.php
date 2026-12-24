<?php

namespace App\Http\Controllers;

use App\Http\Middleware\TrackVisit;
use App\Models\PageView;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Throwable;

class TrackClickController extends Controller
{
    /**
     * Add a button or link click to the visitor's journey for today.
     */
    public function __invoke(Request $request): Response
    {
        $attributes = $request->validate([
            'label' => ['required', 'string', 'max:500'],
            'path' => ['required', 'string', 'max:2048'],
            'target' => ['nullable', 'string', 'max:2048'],
        ]);

        $visitId = TrackVisit::visitIdFromSession($request);

        if ($visitId !== null) {
            try {
                PageView::create([
                    'visit_id' => $visitId,
                    'type' => PageView::TypeClick,
                    'path' => Str::limit('/'.ltrim((string) parse_url($attributes['path'], PHP_URL_PATH), '/'), 2000, ''),
                    'label' => Str::limit(Str::squish($attributes['label']), 150, ''),
                    'target' => $this->normalizedTarget($request, $attributes['target'] ?? null),
                ]);
            } catch (Throwable $exception) {
                report($exception);
            }
        }

        return response()->noContent();
    }

    /**
     * Keep links to this site as a relative path, so admins can tell internal links from external ones.
     */
    private function normalizedTarget(Request $request, ?string $target): ?string
    {
        if ($target === null || trim($target) === '') {
            return null;
        }

        $host = parse_url($target, PHP_URL_HOST);

        if (is_string($host) && Str::lower($host) === Str::lower($request->getHost())) {
            $query = parse_url($target, PHP_URL_QUERY);
            $target = (parse_url($target, PHP_URL_PATH) ?: '/').(is_string($query) ? '?'.$query : '');
        }

        return Str::limit($target, 2000, '');
    }
}
