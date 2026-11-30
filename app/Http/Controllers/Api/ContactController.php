<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Support\ContactFormToken;
use App\Support\VisitorTracker;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ContactController extends Controller
{
    /** More than this in one message is advertising, not an enquiry. */
    private const MAX_LINKS_IN_MESSAGE = 3;

    /**
     * Hand out the short-lived ticket the form must present when it submits.
     */
    public function token(): JsonResponse
    {
        return response()->json(['token' => ContactFormToken::issue()]);
    }

    public function store(Request $request): JsonResponse
    {
        // Honeypot: real visitors never fill this hidden field in. Answering
        // with the same success the form always gives means a spam bot learns
        // nothing about why its message went nowhere.
        if (filled($request->input('_gotcha'))) {
            return $this->sent();
        }

        if (! ContactFormToken::isValid($request->input('form_token'))) {
            throw ValidationException::withMessages([
                'form_token' => 'This form has expired. Please refresh the page and try again.',
            ]);
        }

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'min:2',
                'max:120',
                // Names have no line breaks and no links; both are spam tells.
                'regex:/^[^\r\n]+$/',
                'not_regex:/(https?:\/\/|www\.)/i',
            ],
            'email' => ['required', 'string', 'email:rfc', 'max:190'],
            'message' => [
                'required',
                'string',
                'min:10',
                'max:2000',
                $this->linkLimitRule(),
            ],
        ], [
            'name.not_regex' => 'Please put your name here, not a link.',
            'name.regex' => 'Please put your name here, on a single line.',
        ]);

        ContactMessage::query()->create([
            ...$validated,
            // Same fingerprint the visitor log uses, so a flood can be traced
            // back to one sender without ever storing their IP address.
            'ip_hash' => VisitorTracker::visitorHash($request),
            'user_agent' => Str::limit((string) $request->userAgent(), 500) ?: null,
        ]);

        return $this->sent();
    }

    /**
     * Reject messages that are mostly links.
     */
    private function linkLimitRule(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            $links = preg_match_all('/(https?:\/\/|www\.)/i', (string) $value);

            if ($links > self::MAX_LINKS_IN_MESSAGE) {
                $fail('Please keep your message to at most '.self::MAX_LINKS_IN_MESSAGE.' links.');
            }
        };
    }

    private function sent(): JsonResponse
    {
        return response()->json(['message' => 'Message sent.'], 201);
    }
}
