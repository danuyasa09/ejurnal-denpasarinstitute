<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use App\Models\Journal;
use App\Models\JournalManagerApplication;
use App\Models\Proceeding;
use App\Models\TeamMember;
use App\Support\BooksCatalog;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PortalStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 2;

    protected function getStats(): array
    {
        $publishedJournals = Journal::where('is_published', true)->count();
        $reputableJournals = Journal::where('is_published', true)->where('is_reputable', true)->count();
        $publishedProceedings = Proceeding::where('is_published', true)->count();
        $totalMembers = TeamMember::where('is_published', true)->count();
        $totalApplications = JournalManagerApplication::count();
        $totalCategories = Category::count();
        $bookStats = BooksCatalog::stats();

        return [
            Stat::make('Jurnal & Prosiding Terbit', $publishedJournals + $publishedProceedings)
                ->description("{$reputableJournals} bereputasi · {$publishedProceedings} prosiding")
                ->descriptionIcon(Heroicon::OutlinedBookOpen)
                ->color('primary'),
            Stat::make('Buku (Book) Tayang', $bookStats['published'])
                ->description("{$bookStats['draft']} disembunyikan · {$bookStats['categories']} kategori")
                ->descriptionIcon(Heroicon::OutlinedBookmarkSquare)
                ->color('success'),
            Stat::make('Pendaftar Pengelola', $totalApplications)
                ->description('Masuk dari Form Pengelola')
                ->descriptionIcon(Heroicon::OutlinedUserPlus)
                ->color('danger'),
            Stat::make('Editor & Reviewer', $totalMembers)
                ->description("{$totalCategories} kategori bidang ilmu")
                ->descriptionIcon(Heroicon::OutlinedUsers)
                ->color('info'),
        ];
    }
}
