<?php

namespace App\Http\Middleware;

use App\Models\PageView;
use App\Models\Visit;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class TrackVisit
{
    private const SessionDateKey = 'visit_tracked_on';

    private const SessionVisitKey = 'visit_id';

    private const SessionLastPageKey = 'visit_last_page';

    /**
     * Seconds within which reopening the same page counts as a reload, not a new step.
     */
    private const ReloadWindowSeconds = 30;

    /**
     * @var array<int, string>
     */
    private const SubmissionRoutes = [
        'frontend.contact.store',
        'frontend.course.apply',
        'frontend.event.register',
    ];

    private const BotPattern = '/bot|crawl|spider|slurp|preview|facebookexternalhit|whatsapp|telegram|headless|lighthouse|curl|wget|python|httpclient|scrapy|monitor/i';

    /**
     * Record one visit per visitor per day, plus every public page they open and every form they send.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $this->isTrackableVisitor($request)) {
            return $response;
        }

        if ($this->isPageView($request, $response)) {
            $this->recordPageView($request, PageView::TypeView);
        } elseif ($this->isSuccessfulSubmission($request, $response)) {
            $this->recordPageView($request, PageView::TypeSubmission);
        }

        return $response;
    }

    private function isTrackableVisitor(Request $request): bool
    {
        if ($request->prefetch() || $request->is('edu', 'edu/*')) {
            return false;
        }

        $userAgent = (string) $request->userAgent();

        return $userAgent !== '' && preg_match(self::BotPattern, $userAgent) !== 1;
    }

    private function isPageView(Request $request, Response $response): bool
    {
        return $request->isMethod('GET')
            && ! $request->ajax()
            && $response->isSuccessful()
            && str_contains((string) $response->headers->get('Content-Type'), 'text/html');
    }

    private function isSuccessfulSubmission(Request $request, Response $response): bool
    {
        if (! $request->isMethod('POST') || ! in_array($request->route()?->getName(), self::SubmissionRoutes, true)) {
            return false;
        }

        return $response->isSuccessful() || ($response->isRedirection() && ! $request->session()->has('errors'));
    }

    private function recordPageView(Request $request, string $type): void
    {
        $session = $request->session();
        $path = Str::limit('/'.ltrim($request->path(), '/'), 2000, '');

        try {
            $visitId = $this->currentVisitId($request, $type === PageView::TypeView);

            if ($visitId === null || ($type === PageView::TypeView && $this->isReload($request, $path))) {
                return;
            }

            PageView::create([
                'visit_id' => $visitId,
                'type' => $type,
                'path' => $path,
                'route_name' => $request->route()?->getName(),
            ]);

            $session->put(self::SessionLastPageKey, ['path' => $path, 'at' => now()->timestamp]);
        } catch (Throwable $exception) {
            $session->forget([self::SessionDateKey, self::SessionVisitKey]);
            report($exception);
        }
    }

    /**
     * Return today's visit for this session, creating it on the first page view of the day.
     */
    private function currentVisitId(Request $request, bool $createWhenMissing): ?int
    {
        $session = $request->session();
        $today = now()->toDateString();

        $visitId = self::visitIdFromSession($request);

        if ($visitId !== null) {
            return $visitId;
        }

        if (! $createWhenMissing) {
            return null;
        }

        $visit = $this->findOrCreateVisit($request, $today);
        $session->put(self::SessionDateKey, $today);
        $session->put(self::SessionVisitKey, $visit->id);

        return $visit->id;
    }

    /**
     * Today's visit id stored in the session, if the visitor already opened a page today.
     */
    public static function visitIdFromSession(Request $request): ?int
    {
        $session = $request->session();
        $visitId = $session->get(self::SessionVisitKey);

        return $session->get(self::SessionDateKey) === now()->toDateString() && is_int($visitId) ? $visitId : null;
    }

    private function isReload(Request $request, string $path): bool
    {
        $lastPage = $request->session()->get(self::SessionLastPageKey);

        return is_array($lastPage)
            && ($lastPage['path'] ?? null) === $path
            && now()->timestamp - (int) ($lastPage['at'] ?? 0) < self::ReloadWindowSeconds;
    }

    private function findOrCreateVisit(Request $request, string $today): Visit
    {
        $ipHash = $this->keyedHash((string) $request->ip());
        $referrer = $request->headers->get('referer');
        $referrerHost = $this->externalReferrerHost($request, $referrer);
        $utmSource = $this->limitedQueryValue($request, 'utm_source');

        return Visit::firstOrCreate(
            [
                'visitor_hash' => $this->keyedHash($ipHash.'|'.$request->userAgent()),
                'visited_on' => $today,
            ],
            [
                'ip_hash' => $ipHash,
                'path' => Str::limit('/'.ltrim($request->path(), '/'), 2000, ''),
                'referrer' => $referrerHost !== null ? Str::limit((string) $referrer, 2000, '') : null,
                'referrer_host' => $referrerHost,
                'utm_source' => $utmSource,
                'utm_medium' => $this->limitedQueryValue($request, 'utm_medium'),
                'utm_campaign' => $this->limitedQueryValue($request, 'utm_campaign'),
                'source' => $this->detectSource($request, $utmSource, $referrerHost),
                'user_agent' => Str::limit((string) $request->userAgent(), 500, ''),
            ],
        );
    }

    /**
     * Detect the traffic source from UTM tags first, then click ids, the referrer and in-app browsers.
     */
    private function detectSource(Request $request, ?string $utmSource, ?string $referrerHost): string
    {
        if ($utmSource !== null) {
            return $this->sourceFromName(Str::lower($utmSource)) ?? Visit::SourceOther;
        }

        if ($request->query->has('gclid')) {
            return Visit::SourceGoogle;
        }

        if ($referrerHost !== null) {
            return $this->sourceFromHost($referrerHost) ?? Visit::SourceOther;
        }

        $userAgent = (string) $request->userAgent();

        if (str_contains($userAgent, 'Instagram')) {
            return Visit::SourceInstagram;
        }

        if ($request->query->has('fbclid') || preg_match('/FBAN|FBAV|FB_IAB/', $userAgent) === 1) {
            return Visit::SourceFacebook;
        }

        return Visit::SourceDirect;
    }

    private function sourceFromName(string $name): ?string
    {
        return match (true) {
            str_contains($name, 'instagram'), $name === 'ig' => Visit::SourceInstagram,
            str_contains($name, 'facebook'), in_array($name, ['fb', 'meta'], true) => Visit::SourceFacebook,
            str_contains($name, 'google') => Visit::SourceGoogle,
            default => null,
        };
    }

    private function sourceFromHost(string $host): ?string
    {
        return match (true) {
            $host === 'instagram.com' || str_ends_with($host, '.instagram.com') => Visit::SourceInstagram,
            $host === 'fb.com' || $host === 'fb.me' || $host === 'facebook.com' || str_ends_with($host, '.facebook.com') => Visit::SourceFacebook,
            preg_match('/(^|\.)google\.[a-z.]+$/', $host) === 1 => Visit::SourceGoogle,
            default => null,
        };
    }

    private function externalReferrerHost(Request $request, ?string $referrer): ?string
    {
        $host = is_string($referrer) ? parse_url($referrer, PHP_URL_HOST) : null;

        if (! is_string($host) || $host === '') {
            return null;
        }

        $host = Str::lower($host);

        return $host === Str::lower($request->getHost()) ? null : Str::limit($host, 250, '');
    }

    private function limitedQueryValue(Request $request, string $key): ?string
    {
        $value = $request->query($key);

        if (! is_string($value) || trim($value) === '') {
            return null;
        }

        return Str::limit(trim($value), 250, '');
    }

    private function keyedHash(string $value): string
    {
        return hash_hmac('sha256', $value, (string) config('app.key'));
    }
}
