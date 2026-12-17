<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Journal;
use App\Models\Partner;
use App\Models\PortalLink;
use App\Models\SiteSetting;
use App\Models\TeamMember;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $settings = SiteSetting::findOrFail(1);
        $journals = Journal::with('category')->where('is_published', true)->where('is_reputable', false)->orderBy('sort_order')->orderBy('id')->get();

        return view('welcome', [
            'settings' => $settings,
            'categories' => Category::orderBy('sort_order')->orderBy('id')->get(),
            'journals' => $settings->journal_shuffle_on_load ? $journals->shuffle() : $journals,
            'indexingFilters' => Journal::indexingFilterOptions($journals),
            'reputableJournals' => Journal::with('category')->where('is_published', true)->where('is_reputable', true)->orderBy('sort_order')->orderBy('id')->get(),
            'formJournals' => Journal::with('category')->where('is_published', true)->orderBy('sort_order')->orderBy('id')->get(),
            'members' => TeamMember::where('is_published', true)->orderBy('sort_order')->orderBy('id')->get(),
            'partners' => Partner::where('is_published', true)->orderBy('sort_order')->orderBy('id')->get(),
            'links' => PortalLink::where('is_published', true)->orderBy('sort_order')->orderBy('id')->get()->groupBy('placement'),
        ]);
    }
}
