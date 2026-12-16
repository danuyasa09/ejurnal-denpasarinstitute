@props(['partners' => null])
@php
    $partnerCollection = $partners ?? \App\Models\Partner::where('is_published', true)->orderBy('sort_order')->orderBy('id')->get();
    $partnerRowOne = $partnerCollection->where('row_number', 1)->values();
    $partnerRowTwo = $partnerCollection->where('row_number', 2)->values();
    $partnerTracks = collect([
        ['direction' => 'left', 'items' => $partnerRowOne],
        ['direction' => 'right', 'items' => $partnerRowTwo],
    ])->filter(fn (array $track): bool => $track['items']->isNotEmpty());
@endphp
<section class="partnership-section site-container" aria-label="Partnership Program">
    <div class="partnership-card">
        <span class="partnership-eyebrow">KEMITRAAN &amp; JARINGAN GLOBAL</span>
        <h2>Partnership Program</h2>
        <p>Denpasar Institute berkomitmen penuh untuk mengintegrasikan publikasi ilmiah, riset kolaboratif, dan jejaring akademik serta industri global.</p>
        @if ($partnerTracks->isNotEmpty())
            <div class="partnership-marquee">
                @foreach ($partnerTracks as $track)
                    <div class="partnership-track partnership-track-{{ $track['direction'] }}">
                        @foreach ($track['items']->concat($track['items']) as $partner)
                            @if ($partner->url)
                                <a class="partner-item" href="{{ $partner->url }}" target="_blank" rel="noopener noreferrer">
                            @else
                                <div class="partner-item">
                            @endif
                                <div class="partner-logo-box" aria-hidden="true">
                                    @if ($partner->logo)
                                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($partner->logo) }}" alt="{{ $partner->name }}" loading="lazy">
                                    @else
                                        <svg viewBox="0 0 24 24"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 10h2m2 0h2M9 14h2m2 0h2M10 21v-4h4v4"/></svg>
                                    @endif
                                </div>
                                <strong>{{ $partner->name }}</strong>
                                <span>{{ $partner->category }}</span>
                            @if ($partner->url)
                                </a>
                            @else
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
