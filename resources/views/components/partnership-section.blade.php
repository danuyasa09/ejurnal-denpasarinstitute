@php
    $partnerRowOne = [
        ['The Hotel School', 'MITRA INDUSTRI'],
        ['Four Star by Trans Hotel', 'MITRA INDUSTRI'],
        ['Ausbildung', 'MITRA INDUSTRI'],
        ['Amnaya Resort Bali', 'MITRA INDUSTRI'],
        ['Marriott International', 'MITRA INDUSTRI'],
        ['Denpasar Institute Press', 'MITRA AKADEMIK'],
    ];
    $partnerRowTwo = [
        ['GCOM Education', 'MITRA INTERNASIONAL'],
        ['Bursa SDM Indonesia', 'MITRA INTERNASIONAL'],
        ['Bali Language Art & Culture', 'MITRA INTERNASIONAL'],
        ['TAFE', 'MITRA INTERNASIONAL'],
        ['The Hotel School Sydney', 'MITRA INTERNASIONAL'],
        ['Ausbildung Jerman', 'MITRA INTERNASIONAL'],
    ];
@endphp
<section class="partnership-section site-container" aria-label="Partnership Program">
    <div class="partnership-card">
        <span class="partnership-eyebrow">KEMITRAAN &amp; JARINGAN GLOBAL</span>
        <h2>Partnership Program</h2>
        <p>Denpasar Institute berkomitmen penuh untuk mengintegrasikan publikasi ilmiah, riset kolaboratif, dan jejaring akademik serta industri global.</p>
        <div class="partnership-marquee">
            <div class="partnership-track partnership-track-left">
                @foreach (array_merge($partnerRowOne, $partnerRowOne) as [$partnerName, $partnerType])
                    <div class="partner-item">
                        <div class="partner-logo-box" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 10h2m2 0h2M9 14h2m2 0h2M10 21v-4h4v4"/></svg>
                        </div>
                        <strong>{{ $partnerName }}</strong>
                        <span>{{ $partnerType }}</span>
                    </div>
                @endforeach
            </div>
            <div class="partnership-track partnership-track-right">
                @foreach (array_merge($partnerRowTwo, $partnerRowTwo) as [$partnerName, $partnerType])
                    <div class="partner-item">
                        <div class="partner-logo-box" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 10h2m2 0h2M9 14h2m2 0h2M10 21v-4h4v4"/></svg>
                        </div>
                        <strong>{{ $partnerName }}</strong>
                        <span>{{ $partnerType }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
