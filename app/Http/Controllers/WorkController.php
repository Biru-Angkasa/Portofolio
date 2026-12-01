<?php

namespace App\Http\Controllers;

use App\MediaKind;
use App\Models\SiteProfile;
use App\Models\WorkItem;
use App\WorkStatus;
use Illuminate\View\View;

class WorkController extends Controller
{
    public function __invoke(WorkItem $workItem, ?string $slug = null): View
    {
        abort_unless($workItem->status === WorkStatus::Published, 404);

        $locale = request()->attributes->get('portfolio_locale') === 'en' ? 'en' : 'id';
        $workItem->load('media');
        $profile = SiteProfile::current();
        $portfolio = $profile->portfolio($locale);
        $portfolio['meta']['title'] = $workItem->localized('title', $locale).' — '.$portfolio['name'];
        $portfolio['meta']['description'] = $workItem->localized('summary', $locale);
        $coverImage = $workItem->media->first(fn ($media): bool => $media->kind === MediaKind::Image)?->fileUrl();

        $otherWorks = WorkItem::query()
            ->published()
            ->where('id', '!=', $workItem->id)
            ->with('media')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->limit(3)
            ->get();

        return view('portfolio.work', [
            'portfolio' => $portfolio,
            'profile' => $profile,
            'work' => $workItem,
            'otherWorks' => $otherWorks,
            'canonicalUrl' => $workItem->detailUrl($locale),
            'robots' => 'index, follow',
            'ogImage' => $coverImage ?? $profile->photoUrl(),
        ]);
    }
}
