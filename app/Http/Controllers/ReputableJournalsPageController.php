<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Journal;
use App\Models\Partner;
use App\Models\PortalLink;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;

class ReputableJournalsPageController extends Controller
{
    public function __invoke(): View
    {
        $reputableJournals = Journal::with('category')->where('is_published', true)->where('is_reputable', true)->orderBy('sort_order')->orderBy('id')->get();

        return view('welcome', [
            'settings' => SiteSetting::findOrFail(1),
            'categories' => Category::orderBy('sort_order')->orderBy('id')->get(),
            'journals' => collect(),
            'indexingFilters' => Journal::indexingFilterOptions($reputableJournals),
            'reputableJournals' => $reputableJournals,
            'formJournals' => collect(),
            'members' => collect(),
            'partners' => Partner::where('is_published', true)->orderBy('sort_order')->orderBy('id')->get(),
            'links' => PortalLink::where('is_published', true)->orderBy('sort_order')->orderBy('id')->get()->groupBy('placement'),
            'showHomePage' => false,
            'reputablePage' => true,
        ]);
    }
}
