<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Partner;
use App\Models\PortalLink;
use App\Models\Proceeding;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;

class ProceedingsPageController extends Controller
{
    public function __invoke(): View
    {
        $proceedings = Proceeding::with('category')
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('welcome', [
            'settings' => SiteSetting::findOrFail(1),
            'categories' => Category::orderBy('sort_order')->orderBy('id')->get(),
            'journals' => collect(),
            'proceedings' => $proceedings,
            'indexingFilters' => Proceeding::indexingFilterOptions($proceedings),
            'reputableJournals' => collect(),
            'formJournals' => collect(),
            'members' => collect(),
            'partners' => Partner::where('is_published', true)->orderBy('sort_order')->orderBy('id')->get(),
            'links' => PortalLink::where('is_published', true)->orderBy('sort_order')->orderBy('id')->get()->groupBy('placement'),
            'showHomePage' => false,
            'proceedingPage' => true,
        ]);
    }
}
