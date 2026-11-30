<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BuildingItemResource;
use App\Http\Resources\ExperienceResource;
use App\Http\Resources\GalleryItemResource;
use App\Http\Resources\HighlightItemResource;
use App\Http\Resources\ProjectResource;
use App\Http\Resources\SiteSettingResource;
use App\Http\Resources\SkillResource;
use App\Http\Resources\TechStackItemResource;
use App\Models\BuildingItem;
use App\Models\Document;
use App\Models\Experience;
use App\Models\GalleryItem;
use App\Models\HighlightItem;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\Skill;
use App\Models\TechStackItem;
use App\Models\VisitorLog;
use App\Support\VisitorTracker;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    /**
     * Return every piece of content the public site needs in a single response.
     *
     * The SPA calls this once per page load, so it doubles as the visit signal
     * for the admin dashboard.
     */
    public function __invoke(Request $request): JsonResponse
    {
        VisitorTracker::record(VisitorLog::TYPE_PAGE_VIEW, $request);

        $highlights = HighlightItem::query()->ordered()->get();

        return response()->json([
            'settings' => new SiteSettingResource(SiteSetting::current()),
            'has_documents' => Document::query()->exists(),
            'experiences' => ExperienceResource::collection(Experience::query()->ordered()->get()),
            'skills' => SkillResource::collection(Skill::query()->ordered()->get()),
            'tech_stack' => TechStackItemResource::collection(TechStackItem::query()->ordered()->get()),
            'projects' => ProjectResource::collection(Project::query()->ordered()->get()),
            'gallery' => GalleryItemResource::collection(GalleryItem::query()->ordered()->get()),
            'building' => BuildingItemResource::collection(BuildingItem::query()->ordered()->get()),
            'highlights' => [
                'open_source' => HighlightItemResource::collection($highlights->where('category', 'open_source')->values()),
                'certificate' => HighlightItemResource::collection($highlights->where('category', 'certificate')->values()),
                'learning' => HighlightItemResource::collection($highlights->where('category', 'learning')->values()),
            ],
        ]);
    }
}
