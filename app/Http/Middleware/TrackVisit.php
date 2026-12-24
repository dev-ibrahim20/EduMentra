<?php

namespace App\Http\Middleware;

use App\Models\Visit;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class TrackVisit
{
    private const SessionKey = 'visit_tracked_on';

    private const BotPattern = '/bot|crawl|spider|slurp|preview|facebookexternalhit|whatsapp|telegram|headless|lighthouse|curl|wget|python|httpclient|scrapy|monitor/i';

    /**
     * Record at most one visit per visitor per day for public pages.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($this->shouldTrack($request, $response)) {
            $this->recordVisit($request);
        }

        return $response;
    }

    private function shouldTrack(Request $request, Response $response): bool
    {
        if (! $request->isMethod('GET') || $request->ajax() || $request->prefetch()) {
            return false;
        }

        if ($request->is('edu', 'edu/*')) {
            return false;
        }

        if (! $response->isSuccessful() || ! str_contains((string) $response->headers->get('Content-Type'), 'text/html')) {
            return false;
        }

        $userAgent = (string) $request->userAgent();

        if ($userAgent === '' || preg_match(self::BotPattern, $userAgent) === 1) {
            return false;
        }

        return $request->session()->get(self::SessionKey) !== now()->toDateString();
    }

    private function recordVisit(Request $request): void
    {
        $today = now()->toDateString();
        $ipHash = $this->keyedHash((string) $request->ip());
        $referrer = $request->headers->get('referer');
        $referrerHost = $this->externalReferrerHost($request, $referrer);
        $utmSource = $this->limitedQueryValue($request, 'utm_source');

        try {
            Visit::firstOrCreate(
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

            $request->session()->put(self::SessionKey, $today);
        } catch (Throwable $exception) {
            report($exception);
        }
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
