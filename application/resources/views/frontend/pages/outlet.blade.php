@extends('frontend.layouts.template')

@section('pageTitle', 'Cabang')

@push('customCss')
<style>
    .outlet-locator-wrap {
        margin-bottom: 56px;
    }

    .outlet-toolbar {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 36px;
    }

    .outlet-search-box {
        min-width: 260px;
        flex: 0 1 340px;
    }

    @media (max-width: 768px) {
        .outlet-locator-wrap {
            margin-bottom: 36px;
        }

        .outlet-toolbar {
            flex-direction: column;
            align-items: stretch;
            gap: 14px;
            margin-bottom: 24px;
        }

        .outlet-search-box {
            min-width: 0;
            flex: 1 1 auto;
            width: 100%;
        }

        .outlet-filters {
            gap: 8px;
        }
    }

    @media (max-width: 576px) {
        #outlet-search {
            font-size: 16px;
        }

        .o-card {
            padding: 20px 16px;
        }
    }
</style>
@endpush

@section('content')
@php
    $waNumber = preg_replace('/[^0-9]/', '', @$CONF->whatsapp ?: '6281181126771');
    $badgeColors = ['red', 'blue', 'green'];
@endphp

<!-- Subpage Hero Section -->
<section class="subhero-section">
    <div class="container">
        <span class="section-badge">Cabang KAMI</span>
        <h1 class="subhero-title">Lokasi <span class="gold-text">Cabang Terdekat</span></h1>
        <p class="subhero-subtitle">Kami hadir lebih dekat dengan Anda. Kunjungi cabang {{ @$CONF->title ?? 'Gadai Mulia' }} terdekat di lokasi Anda.</p>
    </div>
</section>

<!-- Outlets Map & List Section -->
<section class="page-content-section">
    <div class="container">
        <!-- Interactive Branch Locator (Sidebar + Leaflet Map + Nearest Geolocation) -->
        <div class="outlet-locator-wrap">
            @include('frontend.pages.part.branch-locator')
        </div>

        <div class="section-header-center" style="margin-bottom: 32px;">
            <span class="section-badge center">DIREKTORI LENGKAP</span>
            <h2 class="section-title-dark text-center">Daftar Seluruh Cabang</h2>
        </div>

        <!-- Filters & Search -->
        <div class="outlet-toolbar">
            <div class="outlet-filters" style="margin-bottom: 0; flex-wrap: wrap; justify-content: flex-start;">
                <button class="o-filter-btn active" onclick="filterOutlets('all', this)">Semua Wilayah</button>
                @foreach($provinces as $province)
                    <button class="o-filter-btn" onclick="filterOutlets('{{ $province->id }}', this)">{{ $province->name }}</button>
                @endforeach
            </div>

            <div class="outlet-search-box">
                <input type="text" id="outlet-search" class="input-select" placeholder="Cari nama cabang atau alamat..." oninput="applyOutletFilters()">
            </div>
        </div>

        <!-- Outlets Cards Grid -->
        <div class="outlets-grid" id="outlets-grid">
            @foreach($outlets as $idx => $outlet)
                @php
                    $colorClass = $badgeColors[$idx % count($badgeColors)];
                    $provName = @$outlet->province->name ?? 'CABANG RESMI';
                    $mapQuery = !empty($outlet->lat_lng) ? $outlet->lat_lng : urlencode($outlet->name . ' ' . $outlet->address);
                @endphp
                <div class="o-card outlet-card-item" data-province="{{ $outlet->province_id }}" data-search="{{ strtolower($outlet->name . ' ' . $outlet->address . ' ' . $provName) }}">
                    <div class="o-header">
                        <span class="region-badge-small {{ $colorClass }}">{{ strtoupper($provName) }}</span>
                        <h3>{{ $outlet->name }}</h3>
                    </div>
                    <div class="o-body">
                        <p class="o-address" style="display: flex; align-items: flex-start; gap: 8px;">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" style="flex-shrink: 0; margin-top: 3px; color: var(--primary);">
                                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z" />
                            </svg>
                            <span>{{ $outlet->address }}</span>
                        </p>
                        <p class="o-hours" style="display: flex; align-items: flex-start; gap: 8px;">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" style="flex-shrink: 0; margin-top: 3px; color: var(--text-muted);">
                                <path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z" />
                            </svg>
                            <span>{{ !empty($outlet->operational_hours) ? $outlet->operational_hours : ((!empty($outlet->days) ? $outlet->days : 'Senin - Sabtu') . ' (' . (!empty($outlet->open_hour) ? $outlet->open_hour : '08:30') . ' - ' . (!empty($outlet->close_hour) ? $outlet->close_hour : '17:00') . ')') }}</span>
                        </p>
                        <p class="o-phone" style="display: flex; align-items: center; gap: 8px;">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" style="flex-shrink: 0; color: var(--text-muted);">
                                <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z" />
                            </svg>
                            <span>{{ @$CONF->phone ?? '0811-8112-6771' }}</span>
                        </p>
                        
                        <div class="o-actions">
                            <a href="https://maps.google.com/?q={{ $mapQuery }}" target="_blank" rel="noopener" class="btn btn-secondary btn-sm">Petunjuk Arah</a>
                            <a href="https://api.whatsapp.com/send?phone={{ $waNumber }}&text=Halo%20Gadai%20Mulia%20Cabang%20{{ urlencode($outlet->name) }},%20saya%20ingin%20tanya..." target="_blank" rel="noopener" class="btn btn-primary btn-sm">WhatsApp Cabang</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection

@push('customJs')
<script>
    let activeProvince = 'all';

    function filterOutlets(provinceId, btnEl) {
        activeProvince = String(provinceId);
        document.querySelectorAll('.outlet-filters .o-filter-btn').forEach(btn => btn.classList.remove('active'));
        if (btnEl) btnEl.classList.add('active');
        applyOutletFilters();
    }

    function applyOutletFilters() {
        const query = (document.getElementById('outlet-search')?.value || '').toLowerCase().trim();
        document.querySelectorAll('.outlet-card-item').forEach(card => {
            const cardProv = card.getAttribute('data-province');
            const cardSearch = card.getAttribute('data-search') || '';
            const matchProv = (activeProvince === 'all' || cardProv === activeProvince);
            const matchSearch = (!query || cardSearch.includes(query));
            card.style.display = (matchProv && matchSearch) ? 'block' : 'none';
        });
    }
</script>
@endpush
