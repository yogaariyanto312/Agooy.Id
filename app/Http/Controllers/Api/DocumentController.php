<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DocumentResource;
use App\Models\Document;
use App\Models\SiteSetting;
use App\Models\VisitorLog;
use App\Support\VisitorTracker;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    /**
     * Everything the public documents page lists, grouped by category.
     *
     * The page calls this on load, so it doubles as the visit signal for that
     * page on the admin dashboard.
     */
    public function index(Request $request): JsonResponse
    {
        VisitorTracker::record(VisitorLog::TYPE_DOCUMENT_PAGE_VIEW, $request);

        $documents = Document::query()->ordered()->get();
        $settings = SiteSetting::current();

        return response()->json([
            // Enough to head the page without calling /api/portfolio, which
            // would log a landing-page visit that never happened.
            'owner' => [
                'name' => $settings->name,
                'role' => $settings->role,
            ],
            'documents' => [
                'cv' => DocumentResource::collection(
                    $documents->where('category', Document::CATEGORY_CV)->values()
                ),
                'cover_letter' => DocumentResource::collection(
                    $documents->where('category', Document::CATEGORY_COVER_LETTER)->values()
                ),
                'certificate' => DocumentResource::collection(
                    $documents->where('category', Document::CATEGORY_CERTIFICATE)->values()
                ),
            ],
        ]);
    }

    /**
     * Serve a document inline — the point is to read it in the browser, not to
     * end up with a file in the downloads folder — and count the open.
     */
    public function show(Request $request, Document $document): StreamedResponse
    {
        $disk = Storage::disk('public');

        abort_unless($disk->exists($document->file_path), 404);

        VisitorTracker::record(
            VisitorLog::TYPE_DOCUMENT_OPEN,
            $request,
            throttleMinutes: 1,
            document: $document,
        );

        $filename = Str::slug($document->title).'.'
            .(pathinfo($document->file_path, PATHINFO_EXTENSION) ?: 'pdf');

        return $disk->response($document->file_path, $filename);
    }
}
