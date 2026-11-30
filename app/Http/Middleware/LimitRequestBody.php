<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LimitRequestBody
{
    /**
     * Reject bodies larger than a route could possibly need.
     *
     * PHP's `post_max_size` is otherwise the only gate, and it is usually
     * tuned for file uploads — hundreds of megabytes, which is absurd for a
     * JSON contact form and hands anyone a cheap way to tie up a worker.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next, int|string $kilobytes = 64): Response
    {
        $maxBytes = (int) $kilobytes * 1024;

        $declaredLength = $request->headers->get('Content-Length');

        // A chunked request declares no length, so fall back to what actually
        // arrived rather than waving it through.
        $size = is_numeric($declaredLength)
            ? (int) $declaredLength
            : strlen($request->getContent());

        abort_if($size > $maxBytes, Response::HTTP_REQUEST_ENTITY_TOO_LARGE, 'Request body too large.');

        return $next($request);
    }
}
