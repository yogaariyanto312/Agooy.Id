<?php

namespace App\Http\Middleware;

use Closure;
use Filament\Facades\Filament;
use Illuminate\Foundation\Vite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    private const ICONIFY_SCRIPT = 'https://code.iconify.design';

    /** Iconify fetches icon data at runtime, with two documented fallbacks. */
    private const ICONIFY_APIS = [
        'https://api.iconify.design',
        'https://api.simplesvg.com',
        'https://api.unisvg.com',
    ];

    private const GOOGLE_FONTS_CSS = 'https://fonts.googleapis.com';

    private const GOOGLE_FONTS_FILES = 'https://fonts.gstatic.com';

    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $nonce = Str::random(24);

        // The shell's JSON-LD block is the page's only inline script, so it
        // carries this nonce instead of the policy having to allow every
        // inline script on the site.
        View::share('cspNonce', $nonce);

        $response = $next($request);
        $headers = $response->headers;

        $headers->set('X-Content-Type-Options', 'nosniff');
        $headers->set('X-Frame-Options', 'DENY');
        $headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $headers->set('Cross-Origin-Opener-Policy', 'same-origin');
        $headers->set('Permissions-Policy', 'accelerometer=(), autoplay=(), camera=(), display-capture=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), midi=(), payment=(), usb=()');

        // The legacy XSS auditor introduced holes of its own and is gone from
        // modern browsers; the explicit 0 stops the ones that kept it.
        $headers->set('X-XSS-Protection', '0');

        if ($request->isSecure()) {
            $headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        // A policy only means something for a document. JSON and the streamed
        // PDFs are covered by nosniff instead.
        if ($this->rendersHtml($response)) {
            $headers->set('Content-Security-Policy', $this->contentSecurityPolicy($request, $nonce));
        }

        return $response;
    }

    private function rendersHtml(Response $response): bool
    {
        return str_contains((string) $response->headers->get('Content-Type'), 'text/html');
    }

    private function contentSecurityPolicy(Request $request, string $nonce): string
    {
        $scriptSrc = ["'self'", self::ICONIFY_SCRIPT];

        if ($this->needsUnsafeScripts($request)) {
            $scriptSrc[] = "'unsafe-inline'";
            $scriptSrc[] = "'unsafe-eval'";
        } else {
            // A nonce makes browsers ignore 'unsafe-inline', so the two are
            // never combined.
            $scriptSrc[] = "'nonce-{$nonce}'";
        }

        $directives = [
            'default-src' => ["'self'"],
            'base-uri' => ["'self'"],
            'object-src' => ["'none'"],
            'frame-ancestors' => ["'none'"],
            'form-action' => ["'self'"],
            'script-src' => $scriptSrc,
            // Tailwind and React both set styles inline; nonces cannot reach a
            // style attribute, and style injection is a far smaller problem
            // than script injection.
            'style-src' => ["'self'", "'unsafe-inline'", self::GOOGLE_FONTS_CSS],
            'font-src' => ["'self'", 'data:', self::GOOGLE_FONTS_FILES],
            // Avatars and covers can be pointed at any host from the panel, and
            // the panel's uploader previews a picked file from a blob: URL.
            'img-src' => ["'self'", 'data:', 'blob:', 'https:'],
            'connect-src' => ["'self'", ...self::ICONIFY_APIS],
        ];

        return collect($directives)
            ->map(fn (array $sources, string $directive): string => $directive.' '.implode(' ', $sources))
            ->implode('; ');
    }

    /**
     * Filament is Livewire and Alpine: it emits inline scripts and evaluates
     * expressions from markup at runtime, so the panel cannot run under a
     * nonce-based policy. Vite's dev server needs the same freedom for HMR.
     */
    private function needsUnsafeScripts(Request $request): bool
    {
        $panelPath = Filament::getDefaultPanel()->getPath();

        if ($request->is($panelPath) || $request->is($panelPath.'/*')) {
            return true;
        }

        return app(Vite::class)->isRunningHot();
    }
}
