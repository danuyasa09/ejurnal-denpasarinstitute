<x-filament-panels::page>
    @php($stats = $this->getBookStats())

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="fi-wi-stats-overview-stat rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Buku</div>
            <div class="mt-2 text-3xl font-semibold tracking-tight text-gray-950 dark:text-white">{{ $stats['total'] }}</div>
            <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Tersimpan di katalog buku</div>
        </div>
        <div class="fi-wi-stats-overview-stat rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Show (Tampil)</div>
            <div class="mt-2 text-3xl font-semibold tracking-tight text-success-600 dark:text-success-400">{{ $stats['published'] }}</div>
            <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Tayang di halaman /book</div>
        </div>
        <div class="fi-wi-stats-overview-stat rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Hide (Disembunyikan)</div>
            <div class="mt-2 text-3xl font-semibold tracking-tight text-warning-600 dark:text-warning-400">{{ $stats['draft'] }}</div>
            <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Draft / menunggu review</div>
        </div>
        <div class="fi-wi-stats-overview-stat rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Kategori Buku</div>
            <div class="mt-2 text-3xl font-semibold tracking-tight text-info-600 dark:text-info-400">{{ $stats['categories'] }}</div>
            <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Kelompok bidang buku</div>
        </div>
    </div>

    {{ $this->table }}
</x-filament-panels::page>
