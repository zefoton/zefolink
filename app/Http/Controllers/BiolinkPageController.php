<?php

namespace App\Http\Controllers;

use App\Models\Biolink;
use App\Models\BiolinkItem;
use App\Services\ClickTracker;
use Illuminate\Http\Request;

class BiolinkPageController extends Controller
{
    public function __construct(protected ClickTracker $tracker) {}

    /**
     * Render a public biolink profile (mysrc.me/@username).
     */
    public function show(Request $request, string $username)
    {
        $biolink = Biolink::query()
            ->whereHas('user', fn ($q) => $q->whereRaw('LOWER(username) = ?', [mb_strtolower($username)]))
            ->with(['visibleItems', 'user'])
            ->firstOrFail();

        $biolink->increment('view_count');

        return view('public.biolink', compact('biolink'));
    }

    /**
     * Track a click on a biolink item and redirect out.
     */
    public function trackItem(Request $request, BiolinkItem $item)
    {
        $this->tracker->record($item->id, 'biolink', $request);
        $item->increment('click_count');

        return redirect()->away($item->url, 302);
    }
}
