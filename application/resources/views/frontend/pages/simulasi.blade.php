@extends('frontend.layouts.template')

@section('pageTitle', 'Simulasi Taksiran Gadai Elektronik')

@push('customCss')
    <style>
        /* Styling Simulasi Taksiran Elektronik Simple (Rentang Terendah s/d Tertinggi) */
        .simulasi-container {
            position: relative;
        }

        .search-input-wrapper {
            position: relative;
            width: 100%;
        }

        .search-icon-badge {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            pointer-events: none;
            display: flex;
            align-items: center;
        }

        .input-search-custom {
            width: 100%;
            padding: 14px 44px 14px 44px;
            background: rgba(255, 255, 255, 0.05);
            border: 1.5px solid var(--border-color);
            border-radius: var(--radius-sm);
            color: var(--text-main);
            font-family: var(--font-body);
            font-size: 15px;
            outline: none;
            transition: var(--transition-smooth);
        }

        .input-search-custom:focus {
            border-color: var(--primary);
            background: rgba(255, 255, 255, 0.08);
            box-shadow: 0 0 0 4px rgba(255, 110, 43, 0.15);
        }

        .input-control-custom {
            width: 100%;
            padding: 14px 16px;
            background: rgba(255, 255, 255, 0.05);
            border: 1.5px solid var(--border-color);
            border-radius: var(--radius-sm);
            color: var(--text-main);
            font-family: var(--font-body);
            font-size: 15px;
            outline: none;
            transition: var(--transition-smooth);
        }

        .input-control-custom:focus {
            border-color: var(--primary);
            background: rgba(255, 255, 255, 0.08);
            box-shadow: 0 0 0 4px rgba(255, 110, 43, 0.15);
        }

        .input-control-custom.is-invalid,
        .input-select.is-invalid {
            border-color: #EF4444 !important;
            background: rgba(239, 68, 68, 0.08) !important;
        }

        .input-select:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .wilayah-required {
            color: #EF4444;
        }

        .wilayah-warn-badge {
            display: none;
            margin-left: 6px;
            padding: 2px 8px;
            border-radius: 20px;
            background: #EF4444;
            color: #ffffff;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            vertical-align: 2px;
        }

        .wilayah-warn-badge.is-visible {
            display: inline-block;
        }

        .wilayah-hint {
            margin: 6px 0 0;
            font-size: 12px;
            color: var(--text-muted);
        }

        .wilayah-hint.is-error {
            color: #EF4444;
            font-weight: 600;
        }

        .simulasi-consent-label {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin: 2px 0 4px;
            cursor: pointer;
            font-size: 11.5px;
            line-height: 1.5;
            color: var(--text-muted);
            font-weight: 400;
            user-select: none;
        }

        .simulasi-consent-checkbox {
            width: 15px;
            height: 15px;
            margin: 2px 0 0;
            flex-shrink: 0;
            accent-color: var(--primary);
            cursor: pointer;
        }

        .clear-search-btn {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            padding: 4px;
            display: none;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: var(--transition-smooth);
        }

        .clear-search-btn:hover {
            color: var(--text-main);
            background: rgba(255, 255, 255, 0.1);
        }

        /* Dropdown Autocomplete */
        .autocomplete-dropdown {
            position: absolute;
            top: calc(100% + 6px);
            left: 0;
            right: 0;
            background: #0f172a;
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: var(--radius-md);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.45);
            z-index: 999;
            max-height: 340px;
            overflow-y: auto;
            display: none;
        }

        :root.light-mode .autocomplete-dropdown {
            background: #ffffff;
            border-color: rgba(8, 56, 84, 0.12);
            box-shadow: 0 16px 36px rgba(8, 56, 84, 0.14);
        }

        .autocomplete-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 16px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            cursor: pointer;
            transition: var(--transition-smooth);
            text-decoration: none;
            color: inherit;
        }

        :root.light-mode .autocomplete-item {
            border-bottom-color: rgba(8, 56, 84, 0.06);
        }

        .autocomplete-item:hover,
        .autocomplete-item.active {
            background: rgba(255, 110, 43, 0.1);
        }

        .autocomplete-item:last-child {
            border-bottom: none;
        }

        .autocomplete-item-title {
            font-weight: 600;
            font-size: 14px;
            color: var(--text-main);
            margin-bottom: 2px;
        }

        .autocomplete-item-meta {
            font-size: 12px;
            color: var(--text-muted);
        }

        .autocomplete-item-price {
            text-align: right;
            font-weight: 700;
            font-size: 13px;
            color: var(--primary);
        }

        /* SKELETON LOADING SHIMMER ANIMATION */
        @keyframes shimmerAnim {
            0% {
                background-position: -200% 0;
            }

            100% {
                background-position: 200% 0;
            }
        }

        .skeleton-shimmer {
            background: linear-gradient(90deg, rgba(255, 255, 255, 0.04) 25%, rgba(255, 255, 255, 0.12) 50%, rgba(255, 255, 255, 0.04) 75%);
            background-size: 200% 100%;
            animation: shimmerAnim 1.4s infinite ease-in-out;
            border-radius: 4px;
        }

        :root.light-mode .skeleton-shimmer {
            background: linear-gradient(90deg, #f1f5f9 25%, #e2e8f0 50%, #f1f5f9 75%);
            background-size: 200% 100%;
        }

        .skeleton-search-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 16px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            gap: 12px;
        }

        :root.light-mode .skeleton-search-item {
            border-bottom-color: rgba(8, 56, 84, 0.06);
        }

        .skeleton-search-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            flex-shrink: 0;
        }

        .skeleton-search-body {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .skeleton-line {
            height: 12px;
            border-radius: 4px;
        }

        .skeleton-line.w-70 {
            width: 70%;
            height: 14px;
        }

        .skeleton-line.w-40 {
            width: 40%;
            height: 11px;
        }

        .skeleton-line.w-25 {
            width: 85px;
            height: 16px;
        }

        /* Skeleton for Results Simulation */
        .result-skeleton-overlay {
            position: relative;
            transition: opacity 0.25s ease;
        }

        .result-skeleton-overlay.is-loading {
            pointer-events: none;
            opacity: 0.55;
            filter: blur(1px);
        }

        /* Quick Suggestion Chips */
        .quick-chips-wrapper {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 10px;
            align-items: center;
        }

        .quick-chip-label {
            font-size: 12px;
            color: var(--text-muted);
            font-weight: 500;
        }

        .quick-chip {
            padding: 5px 12px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            color: var(--text-main);
            cursor: pointer;
            transition: var(--transition-smooth);
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .quick-chip:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: rgba(255, 110, 43, 0.08);
        }

        /* Submit Simulation Button */
        .btn-simulasi-submit {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 15px 24px;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.2px;
            background: var(--primary);
            border: none;
            border-radius: var(--radius-sm);
            color: #ffffff;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.16);
            transition: var(--transition-smooth);
            margin-top: 14px;
        }

        .btn-simulasi-submit:hover:not(:disabled) {
            background: #e55918;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.22);
        }

        .btn-simulasi-submit:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        /* Item Highlight Banner */
        .selected-item-banner {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: 16px 20px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            animation: fadeInResult 0.35s ease;
        }

        :root.light-mode .selected-item-banner {
            background: #f8fafc;
            border-color: rgba(15, 23, 42, 0.1);
        }

        .selected-item-info h4 {
            margin: 0 0 4px 0;
            font-size: 16px;
            font-weight: 700;
            color: var(--text-main);
        }

        .selected-item-info p {
            margin: 0;
            font-size: 13px;
            color: var(--text-muted);
        }

        .selected-item-price-val {
            font-weight: 800;
            font-size: 15px;
            color: var(--primary);
        }

        :root.light-mode .selected-item-price-val,
        :root.light-mode .autocomplete-item-price {
            color: #c2410c;
        }

        /* Range Summary Card */
        .range-highlight-card {
            background: rgba(20, 184, 166, 0.06);
            border: 1px solid rgba(45, 212, 191, 0.3);
            border-radius: var(--radius-md);
            padding: 24px;
            margin-bottom: 20px;
            position: relative;
            overflow: hidden;
            animation: fadeInResult 0.35s ease;
        }

        :root.light-mode .range-highlight-card {
            background: #f0fdf9;
            border-color: rgba(15, 118, 110, 0.25);
        }

        .range-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            background: rgba(255, 255, 255, 0.07);
            color: var(--text-muted);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            border-radius: 6px;
            margin-bottom: 10px;
        }

        :root.light-mode .range-badge {
            background: rgba(15, 23, 42, 0.06);
            color: #334155;
        }

        .range-main-val {
            font-family: var(--font-heading);
            font-size: 26px;
            font-weight: 800;
            color: #2dd4bf;
            line-height: 1.25;
            margin-bottom: 4px;
        }

        :root.light-mode .range-main-val {
            color: #0f766e;
        }

        .simulasi-note-text {
            font-size: 13px;
            line-height: 1.6;
            color: var(--text-muted);
            margin: 18px 0 16px 0;
            text-align: center;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--border-color);
            padding: 12px 16px;
            border-radius: 10px;
        }

        :root.light-mode .simulasi-note-text {
            background: #f8fafc;
            border-color: rgba(15, 23, 42, 0.1);
        }

        .simulasi-note-text svg {
            color: #2dd4bf;
            vertical-align: -2px;
            margin-right: 6px;
            display: inline-block;
        }

        :root.light-mode .simulasi-note-text svg {
            color: #0f766e;
        }

        @media (max-width: 576px) {
            .range-main-val {
                font-size: 21px;
            }
        }

        .range-sub-val {
            font-size: 13px;
            color: var(--text-muted);
            font-weight: 500;
        }

        /* Rincian Simulasi Box */
        .simulasi-rincian-box {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: 20px 22px;
            margin-bottom: 22px;
            animation: fadeInResult 0.35s ease;
        }

        :root.light-mode .simulasi-rincian-box {
            background: #f8fafc;
            border-color: rgba(8, 56, 84, 0.08);
        }

        .rincian-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 14px;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--border-color);
        }

        .rincian-header h4 {
            margin: 0;
            font-size: 15px;
            font-weight: 700;
            color: var(--text-main);
        }

        .rincian-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            font-size: 14px;
            border-bottom: 1px dashed rgba(255, 255, 255, 0.06);
        }

        :root.light-mode .rincian-row {
            border-bottom-color: rgba(8, 56, 84, 0.07);
        }

        .rincian-row:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .rincian-row.highlight-row {
            margin-top: 6px;
            padding-top: 14px;
            border-top: 1px solid var(--border-color);
            border-bottom: none;
        }

        .rincian-label {
            color: var(--text-muted);
            font-weight: 500;
        }

        .rincian-val {
            font-weight: 700;
            color: var(--text-main);
            text-align: right;
        }

        @keyframes fadeInResult {
            from {
                opacity: 0;
                transform: translateY(8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Layout & Responsive Simulasi */
        .simulasi-grid {
            grid-template-columns: 1.15fr 0.85fr;
            align-items: start;
            gap: 40px;
        }

        .simulasi-grid > * {
            min-width: 0;
        }

        .simulasi-card-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 8px;
        }

        .simulasi-icon-box {
            width: 44px;
            height: 44px;
            flex-shrink: 0;
            background: rgba(45, 212, 191, 0.12);
            border-color: rgba(45, 212, 191, 0.28);
            color: #2dd4bf;
        }

        :root.light-mode .simulasi-icon-box {
            background: rgba(15, 118, 110, 0.1);
            border-color: rgba(15, 118, 110, 0.24);
            color: #0f766e;
        }

        .selected-item-price {
            text-align: right;
            flex-shrink: 0;
        }

        .simulasi-sidebar {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .simulasi-security-card {
            padding: 24px;
        }

        .simulasi-security-heading {
            display: flex;
            align-items: center;
            gap: 10px;
            font-family: var(--font-heading);
            font-size: 17px;
            font-weight: 700;
            margin: 0 0 12px 0;
            color: var(--text-main);
        }

        .simulasi-security-heading svg {
            color: #2dd4bf;
            flex-shrink: 0;
        }

        :root.light-mode .simulasi-security-heading svg,
        :root.light-mode .simulasi-security-list li svg {
            color: #0f766e;
        }

        .simulasi-security-list {
            list-style: none;
            padding: 0;
            margin: 0 0 16px 0;
            display: flex;
            flex-direction: column;
            gap: 10px;
            color: var(--text-muted);
            font-size: 13px;
        }

        .simulasi-security-list li {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            line-height: 1.5;
        }

        .simulasi-security-list li svg {
            color: #2dd4bf;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .simulasi-cta-wrap {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 6px;
        }

        .btn-wa-cta {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            min-height: 50px;
            padding: 15px 20px;
            background: #15803d;
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: var(--radius-sm);
            font-family: var(--font-body);
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.2px;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.16);
            transition: var(--transition-smooth);
        }

        .btn-wa-cta:hover {
            background: #166534;
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.22);
        }

        .btn-wa-cta:active {
            transform: translateY(0);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.14);
        }

        .btn-wa-cta:focus-visible {
            outline: 3px solid rgba(22, 163, 74, 0.45);
            outline-offset: 2px;
        }

        .btn-wa-cta svg {
            width: 22px;
            height: 22px;
            flex-shrink: 0;
        }

        .simulasi-security-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        @media (max-width: 1024px) {
            .simulasi-grid {
                grid-template-columns: 1fr;
                gap: 28px;
            }
        }

        @media (max-width: 768px) {
            .simulasi-container.page-content-section {
                padding: 48px 0 64px 0;
            }

            .simulasi-container .calculator-card,
            .simulasi-container .premium-about-card {
                padding: 24px 20px;
            }

            .simulasi-security-card {
                padding: 20px;
            }
        }

        @media (max-width: 576px) {
            .simulasi-grid {
                gap: 20px;
            }

            .simulasi-container.page-content-section {
                padding: 36px 0 56px 0;
            }

            .simulasi-container .calculator-card {
                padding: 20px 16px;
                border-radius: var(--radius-md);
            }

            .simulasi-card-header {
                align-items: flex-start;
                gap: 10px;
            }

            .simulasi-icon-box {
                width: 38px;
                height: 38px;
            }

            .simulasi-container .calc-title {
                font-size: 19px;
            }

            .simulasi-container .calc-desc {
                font-size: 12.5px;
                line-height: 1.45;
            }

            .input-search-custom {
                padding: 12px 38px 12px 38px;
                font-size: 16px;
            }

            .search-icon-badge {
                left: 12px;
            }

            .clear-search-btn {
                right: 8px;
            }

            .autocomplete-dropdown {
                max-height: 260px;
            }

            .autocomplete-item {
                padding: 10px 14px;
                gap: 10px;
            }

            .autocomplete-item-title {
                font-size: 13.5px;
            }

            .quick-chips-wrapper {
                gap: 6px;
                margin-top: 12px;
            }

            .quick-chip-label {
                width: 100%;
                margin-bottom: 2px;
            }

            .quick-chip {
                padding: 6px 11px;
                font-size: 12px;
            }

            .btn-simulasi-submit {
                padding: 14px 18px;
                font-size: 14px;
            }

            .selected-item-banner {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
                padding: 14px 16px;
            }

            .selected-item-info h4 {
                font-size: 15px;
            }

            .selected-item-price {
                text-align: left;
                width: 100%;
                padding-top: 10px;
                border-top: 1px solid rgba(255, 255, 255, 0.1);
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 8px;
            }

            :root.light-mode .selected-item-price {
                border-top-color: rgba(8, 56, 84, 0.1);
            }

            .range-highlight-card {
                padding: 18px 16px;
                margin-bottom: 16px;
            }

            .range-main-val {
                font-size: 20px;
                word-break: break-word;
            }

            .simulasi-note-text {
                font-size: 12px !important;
                padding: 10px 12px !important;
                margin: 14px 0 !important;
            }

            #wa-submit-btn {
                padding: 14px 16px !important;
                font-size: 14px;
                gap: 8px;
            }

            #wa-submit-btn svg {
                width: 22px;
                height: 22px;
                flex-shrink: 0;
            }

            .simulasi-sidebar {
                gap: 18px;
            }

            .simulasi-container .premium-about-card {
                padding: 20px 16px;
            }

            .simulasi-container .feature-card {
                padding: 14px;
                gap: 12px;
            }

            .simulasi-security-card {
                padding: 18px 16px;
            }

            .simulasi-security-actions {
                flex-direction: column;
            }

            .simulasi-security-actions .btn {
                width: 100%;
                justify-content: center;
                text-align: center;
            }
        }

        @media (max-width: 380px) {
            .range-main-val {
                font-size: 18px;
            }

            .quick-chip {
                font-size: 11.5px;
                padding: 5px 10px;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $waNumber = preg_replace('/[^0-9]/', '', @$CONF->whatsapp ?: '6281181126771');
    @endphp

    <!-- Subpage Hero Section -->
    <section class="subhero-section">
        <div class="container">
            <span class="section-badge">CEK TAKSIRAN GADAI ELEKTRONIK</span>
            <h1 class="subhero-title">Simulasi <span class="gold-text">Taksiran Elektronik</span></h1>
            <p class="subhero-subtitle">Cek estimasi taksiran, rentang pinjaman (paling rendah s/d paling tinggi), sewa
                modal, dan biaya administrasi khusus Barang Elektronik Anda secara instan & transparan.</p>
        </div>
    </section>

    <!-- Main Simulation Section -->
    <section class="page-content-section simulasi-container">
        <div class="container">
            <div class="about-detail-grid simulasi-grid">
                <!-- Left Column: The 2-Input Form & Results -->
                <div class="calculator-card-wrapper" id="kalkulator">
                    <div class="calculator-card">
                        <div class="simulasi-card-header">
                            <div class="feature-icon-wrapper simulasi-icon-box">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-6 14H7v-2h6v2zm4-4H7v-2h10v2zm0-4H7V7h10v2z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="calc-title" style="margin-bottom: 2px;">Cek Taksiran Elektronik</h3>
                                <p class="calc-desc" style="margin-bottom: 0;">Pilih jenis barang & ketik nama barang untuk
                                    melihat estimasi nilai terendah s/d tertinggi</p>
                            </div>
                        </div>

                        <div style="height: 1px; background: var(--border-color); margin: 20px 0 24px 0;"></div>

                        <!-- FORM SIMULASI ELEKTRONIK -->
                        <div class="calc-form" style="margin-bottom: 24px;">
                            <!-- Input Pertama: Nama Lengkap -->
                            <div class="input-group" style="display: block; width: 100%;">
                                <label class="input-label" for="simulasi-customer-name">
                                    Nama Lengkap <span class="wilayah-required">*</span>
                                    <span class="wilayah-warn-badge" id="customer-name-warn">Wajib diisi</span>
                                </label>
                                <input type="text" id="simulasi-customer-name" class="input-control-custom"
                                    placeholder="Masukkan nama lengkap Anda" maxlength="100" required>
                                <p class="wilayah-hint is-error" id="customer-name-error" style="display: none;">Silakan isi Nama Lengkap terlebih dahulu.</p>
                            </div>

                            <!-- Input 1: Jenis Barang -->
                            <div class="input-group">
                                <label class="input-label" for="simulasi-jenis">1. Jenis Barang Elektronik</label>
                                <select class="input-select" id="simulasi-jenis" onchange="onCategoryChange()">
                                    @foreach ($categories as $cat)
                                        <option value="{{ $cat['id'] }}" {{ $cat['id'] === 'all' ? 'selected' : '' }}>
                                            {{ $cat['name'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Input 2: Nama Barang (Live Autocomplete with Skeleton) -->
                            <div class="input-group" style="position: relative;">
                                <label class="input-label" for="simulasi-nama">2. Nama Barang Elektronik</label>
                                <div class="search-input-wrapper">
                                    <span class="search-icon-badge" aria-hidden="true">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M15.5 14h-.79l-.28-.27A6.471 6.471 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z" />
                                        </svg>
                                    </span>
                                    <input type="text" id="simulasi-nama" class="input-search-custom"
                                        placeholder="Ketik tipe / seri barang (contoh: iPhone 15 Pro, MacBook Air, Sony A7, PS5...)"
                                        autocomplete="off" maxlength="100" onkeydown="handleKeyDown(event)"
                                        oninput="handleSearchInput(this.value)">
                                    <input type="hidden" id="simulasi-kode" value="">
                                    <button type="button" class="clear-search-btn" id="btn-clear-search"
                                        onclick="clearSearch()" title="Hapus pencarian" aria-label="Hapus pencarian">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z" />
                                        </svg>
                                    </button>
                                    <!-- Autocomplete Results Dropdown with Skeleton Loading -->
                                    <div class="autocomplete-dropdown" id="dropdown-search"></div>
                                </div>

                                <!-- Quick Suggestion Chips with Solid Icons -->
                                {{-- <div class="quick-chips-wrapper">
                                    <span class="quick-chip-label">Populer:</span>
                                    <span class="quick-chip" onclick="quickSelect('iPhone 15 Pro Max 256GB')">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"
                                            style="vertical-align: -1px; margin-right: 4px;">
                                            <path
                                                d="M17 1.01L7 1c-1.1 0-2 .9-2 2v18c0 1.1.9 2 2 2h10c1.1 0 2-.9 2-2V3c0-1.1-.9-1.99-2-1.99zM17 19H7V5h10v14z" />
                                        </svg>iPhone 15 Pro Max
                                    </span>
                                    <span class="quick-chip" onclick="quickSelect('MacBook Air 13&quot; M2 8GB/256GB')">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"
                                            style="vertical-align: -1px; margin-right: 4px;">
                                            <path
                                                d="M20 18c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2H4c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2H0v2h24v-2h-4zM4 6h16v10H4V6z" />
                                        </svg>MacBook Air M2
                                    </span>
                                    <span class="quick-chip" onclick="quickSelect('Samsung Galaxy S24 Ultra 256GB')">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"
                                            style="vertical-align: -1px; margin-right: 4px;">
                                            <path
                                                d="M17 1.01L7 1c-1.1 0-2 .9-2 2v18c0 1.1.9 2 2 2h10c1.1 0 2-.9 2-2V3c0-1.1-.9-1.99-2-1.99zM17 19H7V5h10v14z" />
                                        </svg>Galaxy S24 Ultra
                                    </span>
                                    <span class="quick-chip" onclick="quickSelect('Sony Alpha A7 III (Body Only)')">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"
                                            style="vertical-align: -1px; margin-right: 4px;">
                                            <path
                                                d="M9 2L7.17 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2h-3.17L15 2H9zm3 15c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5z" />
                                        </svg>Sony A7 III
                                    </span>
                                    <span class="quick-chip"
                                        onclick="quickSelect('Sony PlayStation 5 Slim Disc Edition')">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"
                                            style="vertical-align: -1px; margin-right: 4px;">
                                            <path
                                                d="M21 6H3c-1.1 0-2 .9-2 2v8c0 1.1.9 2 2 2h18c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zm-10 7H8v3H6v-3H3v-2h3V8h2v3h3v2zm4.5 2c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zm4-3c-.83 0-1.5-.67-1.5-1.5S18.67 9 19.5 9s1.5.67 1.5 1.5-.67 1.5-1.5 1.5z" />
                                        </svg>PS5 Slim
                                    </span>
                                </div> --}}
                            </div>

                            <!-- Input 3: Wilayah -->
                            <div class="input-group" style="display: block; width: 100%;">
                                <label class="input-label" for="simulasi-wilayah">
                                    3. Wilayah <span class="wilayah-required">*</span>
                                    <span class="wilayah-warn-badge" id="wilayah-warn">Wajib dipilih</span>
                                </label>
                                <select class="input-select" id="simulasi-wilayah" onchange="onWilayahChange()" disabled>
                                    <option value="">Pilih barang terlebih dahulu</option>
                                </select>
                                <p class="wilayah-hint" id="wilayah-hint">Harga taksiran mengikuti wilayah cabang tempat Anda menggadaikan barang.</p>
                            </div>

                            <!-- Checklist & SUBMIT SIMULASI BUTTON -->
                            <div>
                                <label class="simulasi-consent-label" for="simulasi-offer-consent">
                                    <input type="checkbox" id="simulasi-offer-consent" class="simulasi-consent-checkbox">
                                    <span>Untuk memudahkan penyampaian informasi ke depannya, apakah kakak berkenan jika Kami menawarkan produk pada jam 08.00 - 18.00 (Hari Kerja) atau setiap saat? <span class="wilayah-required">*</span></span>
                                </label>
                                <p class="wilayah-hint is-error" id="checklist-error" style="display: none; margin-top: 4px;">Silakan centang persetujuan terlebih dahulu.</p>
                            </div>
                            <button type="button" class="btn-simulasi-submit" id="btn-submit-simulasi"
                                onclick="submitSimulasi()">
                                <span id="btn-submit-text">Simulasikan Taksiran Sekarang</span>
                            </button>
                        </div>

                        <!-- HASIL SIMULASI WRAPPER (Target scroll & Skeleton state - Hidden by default) -->
                        <div id="kalkulator-hasil" class="result-skeleton-overlay" style="display: none;">
                            <!-- Selected Item Banner -->
                            <div class="selected-item-banner" id="item-banner" style="display: none;">
                                <div class="selected-item-info">
                                    <h4 id="banner-item-name">-</h4>
                                </div>
                            </div>

                            <!-- RENTANG UTAMA ESTIMASI PENCAIRAN -->
                            <div class="range-highlight-card" id="range-card">
                                <div class="range-badge">
                                    Estimasi Nilai Pencairan Bersih
                                </div>
                                <div class="range-sub-val">Rentang Dana Cair Bersih (Terendah s/d Tertinggi):</div>
                                <div class="range-main-val" id="range-pencairan-display">-</div>
                            </div>

                            <!-- TULISAN DIBAWAH RANGE CARD & DIATAS BUTTON AJUKAN -->
                            <p class="simulasi-note-text">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z" />
                                </svg>
                                Nilai pencairan akhir ditentukan berdasarkan hasil pemeriksaan fisik perangkat secara
                                langsung di cabang Serba Gadai.
                            </p>

                            <!-- ACTION CTA BUTTONS -->
                            <div class="simulasi-cta-wrap">
                                <a href="https://api.whatsapp.com/send?phone={{ $waNumber }}" id="wa-submit-btn"
                                    target="_blank" rel="noopener" onclick="trackUtmClick()" class="btn-wa-cta">
                                    <span>Ajukan Gadai Barang Ini</span>
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91C2.13 13.66 2.59 15.36 3.45 16.86L2.05 22L7.3 20.62C8.75 21.41 10.38 21.83 12.04 21.83C17.5 21.83 21.95 17.38 21.95 11.92C21.95 9.27 20.92 6.78 19.05 4.91C17.18 3.03 14.69 2 12.04 2ZM12.05 3.67C14.25 3.67 16.31 4.53 17.87 6.09C19.42 7.65 20.28 9.72 20.28 11.92C20.28 16.46 16.58 20.15 12.04 20.15C10.56 20.15 9.11 19.76 7.85 19L7.55 18.83L4.43 19.65L5.26 16.61L5.06 16.29C4.24 14.98 3.8 13.47 3.8 11.91C3.81 7.37 7.5 3.67 12.05 3.67ZM8.53 7.33C8.37 7.33 8.1 7.39 7.87 7.64C7.65 7.89 7 8.5 7 9.71C7 10.93 7.89 12.1 8 12.27C8.14 12.44 9.76 14.94 12.25 16.02C14.36 16.93 14.79 16.75 15.23 16.7C15.68 16.66 16.69 16.1 16.89 15.53C17.1 14.96 17.1 14.47 17.04 14.36C16.97 14.26 16.81 14.2 16.56 14.08C16.31 13.95 15.09 13.35 14.87 13.27C14.64 13.18 14.48 13.14 14.31 13.39C14.15 13.64 13.67 14.2 13.53 14.36C13.38 14.53 13.24 14.55 12.99 14.43C12.74 14.3 11.94 14.04 11 13.2C10.26 12.54 9.77 11.73 9.62 11.48C9.48 11.23 9.61 11.1 9.73 10.97C9.84 10.86 9.98 10.68 10.1 10.54C10.23 10.39 10.27 10.29 10.35 10.13C10.43 9.96 10.39 9.82 10.33 9.7C10.27 9.57 9.77 8.35 9.56 7.86C9.36 7.38 9.16 7.44 9.01 7.43C8.86 7.43 8.7 7.33 8.53 7.33Z" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Info & Guidelines -->
                <div class="simulasi-sidebar">
                    <!-- 3 Steps Guide -->
                    <div class="premium-about-card">
                        <span class="section-badge">PANDUAN CEPAT</span>
                        <h3 style="margin-top: 8px; margin-bottom: 16px;">3 Langkah Gadai Elektronik</h3>
                        <div class="features-list" style="gap: 16px;">
                            <div class="feature-card">
                                <div class="feature-icon-wrapper">
                                    <span style="font-weight: 800; color: var(--primary); font-size: 16px;">1</span>
                                </div>
                                <div>
                                    <h4 class="feature-title">Pilih Barang & Simulasikan</h4>
                                    <p class="feature-desc-text">Ketik nama smartphone, laptop, kamera, atau barang
                                        elektronik Anda lalu klik <strong>Simulasikan</strong> untuk melihat estimasi nilai
                                        taksiran dan pinjaman secara instan.</p>
                                </div>
                            </div>
                            <div class="feature-card">
                                <div class="feature-icon-wrapper">
                                    <span style="font-weight: 800; color: var(--primary); font-size: 16px;">2</span>
                                </div>
                                <div>
                                    <h4 class="feature-title">Bawa Barang & KTP ke Cabang</h4>
                                    <p class="feature-desc-text">Kunjungi outlet resmi Serba Gadai dengan membawa KTP dan
                                        perangkat elektronik beserta kelengkapan (charger, kardus jika ada).</p>
                                </div>
                            </div>
                            <div class="feature-card">
                                <div class="feature-icon-wrapper">
                                    <span style="font-weight: 800; color: var(--primary); font-size: 16px;">3</span>
                                </div>
                                <div>
                                    <h4 class="feature-title">Dana Cair Dalam Hitungan Menit</h4>
                                    <p class="feature-desc-text">Petugas penaksir bersertifikasi akan memeriksa unit, dana
                                        langsung cair tunai atau transfer rekening tanpa potongan tersembunyi.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Keamanan & Regulasi Card -->
                    <div class="o-card simulasi-security-card">
                        <h4 class="simulasi-security-heading">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z" />
                            </svg>
                            <span>Jaminan Keamanan Serba Gadai</span>
                        </h4>
                        <ul class="simulasi-security-list">
                            <li>
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z" />
                                </svg>
                                <span>Berizin dan diawasi oleh Otoritas Jasa Keuangan (OJK).</span>
                            </li>
                            <li>
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z" />
                                </svg>
                                <span>Barang disimpan di ruang khusus bersegel dan terlindungi asuransi.</span>
                            </li>
                            <li>
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z" />
                                </svg>
                                <span>Tidak ada biaya tersembunyi, perhitungan sewa modal dan admin transparan.</span>
                            </li>
                        </ul>
                        <div class="simulasi-security-actions">
                            <a href="{{ route('outlet') }}" class="btn btn-outline btn-sm">Temukan Outlet Terdekat →</a>
                            <a href="{{ route('services') }}" class="btn btn-secondary btn-sm">Info Syarat & Ketentuan</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('customJs')
    <script>
        (function() {
            // Security: Helper for XSS protection
            function escapeHtml(str) {
                if (!str) return '';
                return String(str)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            // State variables
            let currentItem = null;
            let selectedItem = null;
            let searchDebounceTimer = null;
            const waBasePhone = "{{ $waNumber }}";
            const csrfToken = document.querySelector('meta[name="csrf-token"]') ? document.querySelector(
                'meta[name="csrf-token"]').getAttribute('content') : '';

            // Initial Popular Items loaded from controller
            const initialItems = @json($initialItems ?? []);
            let utmSession = @json($utmSession ?? []);
            try {
                if (utmSession && Object.keys(utmSession).length > 0) {
                    window.sessionStorage.setItem('utm_params', JSON.stringify(utmSession));
                } else {
                    const storedUtm = window.sessionStorage.getItem('utm_params');
                    if (storedUtm) {
                        utmSession = JSON.parse(storedUtm) || {};
                    }
                }
            } catch (e) {}

            function buildUtmSuffix() {
                const source = utmSession && utmSession.utm_source ? utmSession.utm_source : '';
                const code = utmSession && utmSession.unique_code ? utmSession.unique_code : '';
                let out = '';

                if (source) {
                    const medium = utmSession.utm_medium ? utmSession.utm_medium : '';
                    const campaign = utmSession.utm_campaign ? utmSession.utm_campaign : '';
                    const refParts = [source];
                    if (medium) refParts.push(medium);
                    if (campaign) refParts.push(campaign);
                    out += `* Sumber: ${refParts.join(' - ')}\n`;
                }

                if (code) {
                    out += `* Kode Ref: ${code}\n`;
                }

                return out;
            }

            window.trackUtmClick = function() {
                const nameEl = document.getElementById('simulasi-customer-name');
                const consentEl = document.getElementById('simulasi-offer-consent');
                const customerName = nameEl ? nameEl.value.trim() : '';
                const offerConsent = !!(consentEl && consentEl.checked);

                if ((!utmSession || !utmSession.utm_source) && !customerName) return;

                const payload = Object.assign({}, utmSession || {}, {
                    customer_name: customerName,
                    offer_consent: offerConsent,
                    region_id: currentItem && currentItem.region_id ? currentItem.region_id : null
                });

                fetch("{{ route('simulasi.utm.track') }}", {
                    method: 'POST',
                    keepalive: true,
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload)
                }).catch(function() {});
            };

            // Handle Enter key in input
            window.handleKeyDown = function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    const dropdown = document.getElementById('dropdown-search');
                    dropdown.style.display = 'none';
                    submitSimulasi();
                }
            };

            // Handle Category change
            window.onCategoryChange = function() {
                const query = document.getElementById('simulasi-nama').value.trim();
                if (query.length > 0) {
                    searchElectronics(query);
                }
            };

            // Handle Input Search with Skeleton Loading & Debounce
            window.handleSearchInput = function(val) {
                const clearBtn = document.getElementById('btn-clear-search');
                const codeInput = document.getElementById('simulasi-kode');
                if (codeInput) {
                    codeInput.value = '';
                }
                selectedItem = null;
                resetWilayah();

                const trimmed = val.trim();

                if (trimmed.length > 0) {
                    clearBtn.style.display = 'flex';
                } else {
                    clearBtn.style.display = 'none';
                    document.getElementById('dropdown-search').style.display = 'none';
                    return;
                }

                // Show instant skeleton loading inside dropdown
                renderSearchSkeleton();

                clearTimeout(searchDebounceTimer);
                searchDebounceTimer = setTimeout(function() {
                    searchElectronics(trimmed);
                }, 220);
            };

            // Clear search input
            window.clearSearch = function() {
                const input = document.getElementById('simulasi-nama');
                input.value = '';
                input.focus();
                const codeInput = document.getElementById('simulasi-kode');
                if (codeInput) {
                    codeInput.value = '';
                }
                selectedItem = null;
                resetWilayah();
                document.getElementById('btn-clear-search').style.display = 'none';
                document.getElementById('dropdown-search').style.display = 'none';
            };

            // Quick select from chips
            window.quickSelect = function(name, code = '') {
                document.getElementById('simulasi-nama').value = name;
                const codeInput = document.getElementById('simulasi-kode');
                if (codeInput) {
                    codeInput.value = code;
                }
                selectedItem = null;
                document.getElementById('btn-clear-search').style.display = 'flex';
                renderSearchSkeleton();
                searchElectronics(name, true, code);
            };

            // Render Skeleton Loading in Search Dropdown
            function renderSearchSkeleton() {
                const dropdown = document.getElementById('dropdown-search');
                dropdown.innerHTML = `
            <div class="skeleton-search-item">
                <div class="skeleton-search-icon skeleton-shimmer"></div>
                <div class="skeleton-search-body">
                    <div class="skeleton-line w-70 skeleton-shimmer"></div>
                    <div class="skeleton-line w-40 skeleton-shimmer"></div>
                </div>
                <div class="skeleton-line w-25 skeleton-shimmer"></div>
            </div>
            <div class="skeleton-search-item">
                <div class="skeleton-search-icon skeleton-shimmer"></div>
                <div class="skeleton-search-body">
                    <div class="skeleton-line w-70 skeleton-shimmer" style="width: 60%;"></div>
                    <div class="skeleton-line w-40 skeleton-shimmer" style="width: 35%;"></div>
                </div>
                <div class="skeleton-line w-25 skeleton-shimmer"></div>
            </div>
            <div class="skeleton-search-item">
                <div class="skeleton-search-icon skeleton-shimmer"></div>
                <div class="skeleton-search-body">
                    <div class="skeleton-line w-70 skeleton-shimmer" style="width: 80%;"></div>
                    <div class="skeleton-line w-40 skeleton-shimmer" style="width: 45%;"></div>
                </div>
                <div class="skeleton-line w-25 skeleton-shimmer"></div>
            </div>
        `;
                dropdown.style.display = 'block';
            }

            // Search via Backend API with Security Headers
            function searchElectronics(keyword, autoSelectAndSimulate = false, code = '') {
                const category = document.getElementById('simulasi-jenis').value;
                const dropdown = document.getElementById('dropdown-search');
                const startTime = Date.now();

                let searchUrl =
                    `{{ route('simulasi.search') }}?jenis=${encodeURIComponent(category)}&nama=${encodeURIComponent(keyword)}`;
                if (code) {
                    searchUrl += `&kode=${encodeURIComponent(code)}`;
                }

                fetch(searchUrl, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        }
                    })
                    .then(res => {
                        if (!res.ok) throw new Error('Network error');
                        return res.json();
                    })
                    .then(res => {
                        const elapsed = Date.now() - startTime;
                        const remainingDelay = Math.max(0, 220 - elapsed);

                        setTimeout(function() {
                            if (res.status === 'success' && res.data && res.data.length > 0) {
                                renderDropdown(res.data);
                                if (autoSelectAndSimulate) {
                                    const target = (code ? res.data.find(d => d.code === code) : null) ||
                                        res.data[0];
                                    selectedItem = target;
                                    const codeInput = document.getElementById('simulasi-kode');
                                    if (codeInput && target.code) {
                                        codeInput.value = target.code;
                                    }
                                    dropdown.style.display = 'none';
                                    finalizeSimulasi(target);
                                }
                            } else {
                                renderEmptyDropdown(keyword);
                            }
                        }, remainingDelay);
                    })
                    .catch(err => {
                        console.error('Search error:', err);
                        dropdown.style.display = 'none';
                    });
            }

            // Render search results dropdown with sanitization
            function renderDropdown(items) {
                const dropdown = document.getElementById('dropdown-search');
                dropdown.innerHTML = '';

                items.forEach(function(item) {
                    const div = document.createElement('div');
                    div.className = 'autocomplete-item';
                    div.innerHTML = `
                <div>
                    <div class="autocomplete-item-title">${escapeHtml(item.name)}</div>
                    <div class="autocomplete-item-meta">${escapeHtml(item.brand)} • ${escapeHtml(item.code)}</div>
                </div>
            `;
                    div.addEventListener('click', function() {
                        document.getElementById('simulasi-nama').value = item.name;
                        const codeInput = document.getElementById('simulasi-kode');
                        if (codeInput) {
                            codeInput.value = item.code || '';
                        }
                        selectedItem = item;
                        document.getElementById('btn-clear-search').style.display = 'flex';
                        dropdown.style.display = 'none';
                        loadWilayahOptions(item);
                    });
                    dropdown.appendChild(div);
                });

                dropdown.style.display = 'block';
            }

            // Render empty state
            function renderEmptyDropdown(keyword) {
                const dropdown = document.getElementById('dropdown-search');
                dropdown.innerHTML = `
            <div style="padding: 16px; text-align: center; color: var(--text-muted); font-size: 13px;">
                Barang "<strong>${escapeHtml(keyword)}</strong>" belum ada di daftar cepat.<br>
                <span style="font-size: 11px; margin-top: 4px; display: inline-block;">Silakan klik <strong>Simulasikan</strong> atau hubungi WhatsApp kami.</span>
            </div>
        `;
                dropdown.style.display = 'block';
            }

            // Set active item and update calculations (Simple Min s/d Max Range)
            function setItem(item, animateResults = true) {
                currentItem = item;

                // Show results wrapper
                const resultsWrapper = document.getElementById('kalkulator-hasil');
                if (resultsWrapper) {
                    resultsWrapper.style.display = 'block';
                }

                // Show banner
                const banner = document.getElementById('item-banner');
                if (banner) {
                    banner.style.display = 'flex';
                    document.getElementById('banner-item-name').textContent = item.name;
                    
                }

                // Update Range Main Box
                const range = item.breakdown.range;
                const rangeDisplay = document.getElementById('range-pencairan-display');
                if (rangeDisplay) {
                    rangeDisplay.textContent = range.pencairan_range_fmt;
                }

                updateWhatsAppLink();

                if (animateResults) {
                    triggerResultShimmer();
                }
            }

            // Trigger brief skeleton shimmer on results when simulating
            function triggerResultShimmer() {
                const resultsWrapper = document.getElementById('kalkulator-hasil');
                if (resultsWrapper) {
                    resultsWrapper.classList.add('is-loading');
                    setTimeout(function() {
                        resultsWrapper.classList.remove('is-loading');
                    }, 300);
                }
            }

            // =====================================================
            // WILAYAH, IDENTITAS & VALIDASI
            // =====================================================
            const WILAYAH_STORAGE_KEY = 'sg_selected_wilayah';
            const WILAYAH_DEFAULT_HINT = 'Harga taksiran mengikuti wilayah cabang tempat Anda menggadaikan barang.';
            let wilayahLoadedFor = null;
            let wilayahRequest = null;

            function formatRupiah(val) {
                return 'Rp ' + Math.round(Number(val) || 0).toLocaleString('id-ID');
            }

            function getWilayahSelect() {
                return document.getElementById('simulasi-wilayah');
            }

            function readSavedWilayah() {
                try {
                    return localStorage.getItem(WILAYAH_STORAGE_KEY) || '';
                } catch (e) {
                    return '';
                }
            }

            function saveWilayah(val) {
                try {
                    localStorage.setItem(WILAYAH_STORAGE_KEY, val);
                } catch (e) {}
            }

            function setWilayahHint(msg, isError) {
                const hint = document.getElementById('wilayah-hint');
                if (!hint) return;
                hint.textContent = msg;
                hint.classList.toggle('is-error', !!isError);
            }

            function markWilayahInvalid(show) {
                const sel = getWilayahSelect();
                const badge = document.getElementById('wilayah-warn');
                if (sel) sel.classList.toggle('is-invalid', show);
                if (badge) badge.classList.toggle('is-visible', show);
            }

            function hideResults() {
                const resultsWrapper = document.getElementById('kalkulator-hasil');
                if (resultsWrapper) {
                    resultsWrapper.style.display = 'none';
                }
                currentItem = null;
            }

            function resetWilayah() {
                const sel = getWilayahSelect();
                wilayahLoadedFor = null;
                wilayahRequest = null;
                if (sel) {
                    sel.innerHTML = '<option value="">Pilih barang terlebih dahulu</option>';
                    sel.disabled = true;
                }
                markWilayahInvalid(false);
                setWilayahHint(WILAYAH_DEFAULT_HINT, false);
            }

            function populateWilayah(regions) {
                const sel = getWilayahSelect();
                if (!regions.length) {
                    sel.innerHTML = '<option value="">Wilayah tidak tersedia</option>';
                    sel.disabled = true;
                    setWilayahHint('Harga per wilayah untuk barang ini belum tersedia, estimasi memakai harga umum.', false);
                    return regions;
                }

                sel.innerHTML = '<option value="">-- Pilih Wilayah (Wajib) --</option>' +
                    regions.map(r =>
                        `<option value="${escapeHtml(String(r.region_id))}">${escapeHtml(r.region_name)}</option>`
                    ).join('');

                const saved = readSavedWilayah();
                if (saved && regions.some(r => String(r.region_id) === saved)) {
                    sel.value = saved;
                }
                sel.disabled = false;
                return regions;
            }

            function loadWilayahOptions(item) {
                const sel = getWilayahSelect();
                if (!sel || !item || !item.detail_id) {
                    resetWilayah();
                    return Promise.resolve([]);
                }
                if (wilayahLoadedFor === item.detail_id && wilayahRequest) {
                    return wilayahRequest;
                }

                const detailId = item.detail_id;
                wilayahLoadedFor = detailId;
                markWilayahInvalid(false);
                setWilayahHint(WILAYAH_DEFAULT_HINT, false);

                if (Array.isArray(item.regions)) {
                    wilayahRequest = Promise.resolve(populateWilayah(item.regions));
                    return wilayahRequest;
                }

                sel.disabled = true;
                sel.innerHTML = '<option value="">Memuat wilayah...</option>';

                wilayahRequest = fetch(`{{ route('simulasi.wilayah') }}?detail_id=${encodeURIComponent(detailId)}`, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    })
                    .then(res => res.ok ? res.json() : { data: [] })
                    .catch(() => ({ data: [] }))
                    .then(res => {
                        if (wilayahLoadedFor !== detailId) return [];
                        const regions = Array.isArray(res.data) ? res.data : [];
                        item.regions = regions;
                        return populateWilayah(regions);
                    });

                return wilayahRequest;
            }

            function buildBreakdown(price) {
                const min = Math.round(price * 0.40);
                const max = Math.round(price * 1.00);
                const rangeFmt = formatRupiah(min) + ' - ' + formatRupiah(max);
                return {
                    range: {
                        taksir_min: min,
                        taksir_max: max,
                        pinjaman_min: min,
                        pinjaman_max: max,
                        pencairan_min: min,
                        pencairan_max: max,
                        admin_min: 0,
                        admin_max: 0,
                        taksir_range_fmt: rangeFmt,
                        pinjaman_range_fmt: rangeFmt,
                        pencairan_range_fmt: rangeFmt,
                        admin_range_fmt: 'Rp 0'
                    }
                };
            }

            function finalizeSimulasi(item, done) {
                const finish = function(ok) {
                    if (typeof done === 'function') done(ok);
                };

                loadWilayahOptions(item).then(function(regions) {
                    if (!regions.length) {
                        setItem(item, true);
                        scrollToResults();
                        finish(true);
                        return;
                    }

                    const sel = getWilayahSelect();
                    const regionId = sel.value;
                    if (!regionId) {
                        hideResults();
                        markWilayahInvalid(true);
                        setWilayahHint('Silakan pilih wilayah terlebih dahulu untuk melihat estimasi taksiran.', true);
                        sel.focus();
                        finish(false);
                        return;
                    }

                    markWilayahInvalid(false);
                    setWilayahHint(WILAYAH_DEFAULT_HINT, false);
                    const regionName = sel.options[sel.selectedIndex].text;

                    const syncRegionRef = function() {
                        fetch(`{{ route('simulasi.ref') }}?wilayah=${encodeURIComponent(regionId)}`, {
                                headers: {
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'Accept': 'application/json'
                                }
                            })
                            .then(r => r.ok ? r.json() : null)
                            .then(ref => {
                                if (ref && ref.status === 'success' && ref.unique_code) {
                                    utmSession = Object.assign({}, utmSession || {}, {
                                        unique_code: ref.unique_code
                                    });
                                    try {
                                        window.sessionStorage.setItem('utm_params', JSON.stringify(utmSession));
                                    } catch (e) {}
                                    updateWhatsAppLink();
                                }
                            })
                            .catch(() => {});
                    };

                    const region = (item.regions || []).find(r => String(r.region_id) === String(regionId));
                    const regionPrice = region ? Number(region.price) : 0;
                    if (regionPrice > 0) {
                        setItem(Object.assign({}, item, {
                            base_price: regionPrice,
                            base_price_fmt: formatRupiah(regionPrice),
                            breakdown: buildBreakdown(regionPrice),
                            region_id: regionId,
                            region_name: regionName
                        }), true);
                        syncRegionRef();
                        scrollToResults();
                        finish(true);
                        return;
                    }

                    fetch(`{{ route('simulasi.harga') }}?detail_id=${encodeURIComponent(item.detail_id)}&wilayah=${encodeURIComponent(regionId)}`, {
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            }
                        })
                        .then(res => {
                            if (!res.ok) throw new Error('Network error');
                            return res.json();
                        })
                        .then(res => {
                            if (res.status === 'success' && res.data) {
                                setItem(Object.assign({}, item, {
                                    base_price: res.data.base_price,
                                    base_price_fmt: res.data.base_price_fmt,
                                    breakdown: res.data.breakdown,
                                    region_id: regionId,
                                    region_name: regionName
                                }), true);
                                syncRegionRef();
                                scrollToResults();
                                finish(true);
                            } else {
                                hideResults();
                                setWilayahHint(res.message || 'Harga barang untuk wilayah ini belum tersedia.', true);
                                finish(false);
                            }
                        })
                        .catch(function(err) {
                            console.error('Harga wilayah error:', err);
                            setWilayahHint('Gagal memuat harga wilayah, silakan coba lagi.', true);
                            finish(false);
                        });
                });
            }

            window.onWilayahChange = function() {
                const sel = getWilayahSelect();
                if (!sel) return;
                if (sel.value) {
                    saveWilayah(sel.value);
                    markWilayahInvalid(false);
                    setWilayahHint(WILAYAH_DEFAULT_HINT, false);
                }
                if (sel.value && currentItem && selectedItem) {
                    finalizeSimulasi(selectedItem);
                }
            };

            function setCustomerNameInvalid(show) {
                const nameEl = document.getElementById('simulasi-customer-name');
                const warnEl = document.getElementById('customer-name-warn');
                const errEl = document.getElementById('customer-name-error');
                if (nameEl) nameEl.classList.toggle('is-invalid', show);
                if (warnEl) warnEl.classList.toggle('is-visible', show);
                if (errEl) errEl.style.display = show ? 'block' : 'none';
            }

            function setCheckListInvalid(show) {
                const checkEl = document.getElementById('simulasi-offer-consent');
                const errEl = document.getElementById('checklist-error');
                if (checkEl) checkEl.classList.toggle('is-invalid', show);
                if (errEl) errEl.style.display = show ? 'block' : 'none';
            }

            function validateIdentityAndConsent() {
                const nameEl = document.getElementById('simulasi-customer-name');
                const checkEl = document.getElementById('simulasi-offer-consent');
                const val = nameEl ? nameEl.value.trim() : '';

                if (!val) {
                    setCustomerNameInvalid(true);
                    if (nameEl) {
                        const y = nameEl.getBoundingClientRect().top + window.pageYOffset - 110;
                        window.scrollTo({ top: y, behavior: 'smooth' });
                        nameEl.focus();
                    }
                    return false;
                }
                setCustomerNameInvalid(false);

                if (checkEl && !checkEl.checked) {
                    setCheckListInvalid(true);
                    const z = checkEl.getBoundingClientRect().top + window.pageYOffset - 110;
                    window.scrollTo({ top: z, behavior: 'smooth' });
                    checkEl.focus();
                    return false;
                }
                setCheckListInvalid(false);

                return true;
            }

            // SUBMIT SIMULASI BUTTON ACTION
            window.submitSimulasi = function() {
                const inputVal = document.getElementById('simulasi-nama').value.trim();
                const codeInput = document.getElementById('simulasi-kode');
                const codeVal = (codeInput ? codeInput.value : '').trim();
                const categoryVal = document.getElementById('simulasi-jenis').value;
                const btn = document.getElementById('btn-submit-simulasi');
                const btnText = document.getElementById('btn-submit-text');

                // Close dropdown
                document.getElementById('dropdown-search').style.display = 'none';

                if (!validateIdentityAndConsent()) {
                    return;
                }

                if (!inputVal) {
                    document.getElementById('simulasi-nama').focus();
                    return;
                }

                // Animate button state
                btn.disabled = true;
                btnText.textContent = 'Menghitung Taksiran...';

                // Trigger shimmer effect on the results container
                const resultsWrapper = document.getElementById('kalkulator-hasil');
                if (resultsWrapper) {
                    resultsWrapper.classList.add('is-loading');
                }

                const resetSubmitState = function() {
                    btn.disabled = false;
                    btnText.textContent = 'Simulasikan Taksiran Sekarang';
                    if (resultsWrapper) {
                        resultsWrapper.classList.remove('is-loading');
                    }
                };

                // If user already clicked this item from autocomplete dropdown or quick chips
                if (selectedItem && ((codeVal && selectedItem.code === codeVal) || (!codeVal && selectedItem.name
                        .toLowerCase() === inputVal.toLowerCase()))) {
                    setTimeout(function() {
                        finalizeSimulasi(selectedItem, resetSubmitState);
                    }, 350);
                    return;
                }

                // Fetch best match with item.code if present
                const query = inputVal || '';
                let searchUrl =
                    `{{ route('simulasi.search') }}?jenis=${encodeURIComponent(categoryVal)}&nama=${encodeURIComponent(query)}`;
                if (codeVal) {
                    searchUrl += `&kode=${encodeURIComponent(codeVal)}`;
                }

                fetch(searchUrl, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        }
                    })
                    .then(res => res.json())
                    .then(res => {
                        setTimeout(function() {
                            if (res.status === 'success' && res.data && res.data.length > 0) {
                                const matched = (codeVal ? res.data.find(d => d.code === codeVal) :
                                    null) || res.data[0];
                                selectedItem = matched;
                                if (codeInput && matched.code) {
                                    codeInput.value = matched.code;
                                }
                                document.getElementById('simulasi-nama').value = matched.name;
                                finalizeSimulasi(matched, resetSubmitState);
                                return;
                            }

                            resetSubmitState();
                            if (currentItem) {
                                setItem(currentItem, true);
                                scrollToResults();
                            }
                        }, 350);
                    })
                    .catch(err => {
                        resetSubmitState();
                        console.error('Submit error:', err);
                    });
            };

            // Smooth scroll helper
            function scrollToResults() {
                const hasil = document.getElementById('kalkulator-hasil');
                if (hasil) {
                    const yOffset = -80;
                    const y = hasil.getBoundingClientRect().top + window.pageYOffset + yOffset;
                    window.scrollTo({
                        top: y,
                        behavior: 'smooth'
                    });
                }
            }

            const waTemplateElektronik = @json(@$CONF->whatsapp_simulasi_elektronik ?: \App\Http\Controllers\BackEnd\UtmController::DEFAULT_WA_ELEKTRONIK);

            function getCustomerName() {
                const nameEl = document.getElementById('simulasi-customer-name');
                return nameEl ? nameEl.value.trim() : '';
            }

            function getConsentText() {
                const consentEl = document.getElementById('simulasi-offer-consent');
                return consentEl && consentEl.checked ?
                    'Saya setuju untuk diinfokan promo melalui Whatsapp.' :
                    '';
            }

            function getUtmSourceLabel() {
                return utmSession && utmSession.utm_source ? utmSession.utm_source : '';
            }

            function renderWaTemplate(template, vars) {
                const lines = String(template || '').split(/\r?\n/);
                const out = [];
                lines.forEach(function(line) {
                    const tokens = line.match(/\{[a-z_]+\}/g);
                    if (tokens && tokens.every(function(t) { return !vars[t.slice(1, -1)]; })) {
                        return;
                    }
                    let rendered = line.replace(/\{([a-z_]+)\}/g, function(_, key) {
                        return vars[key] !== undefined && vars[key] !== null ? String(vars[key]) : '';
                    });
                    rendered = rendered.replace(/\s{2,}/g, ' ').trim();
                    if (rendered === '' && out.length > 0 && out[out.length - 1] === '') {
                        return;
                    }
                    out.push(rendered);
                });
                return out.join('\n').trim();
            }

            function getUtmVars() {
                const u = utmSession || {};
                return {
                    sumber: getUtmSourceLabel(),
                    utm_source: u.utm_source || '',
                    utm_medium: u.utm_medium || '',
                    utm_campaign: u.utm_campaign || '',
                    utm_term: u.utm_term || '',
                    utm_content: u.utm_content || '',
                    utm_gpb: u.utm_gpb || '',
                    kode_ref: u.unique_code || ''
                };
            }

            // Update WhatsApp CTA link with pre-filled assessment inquiry (Min - Max Range)
            function updateWhatsAppLink() {
                if (!currentItem) return;

                const range = currentItem.breakdown.range;
                const msg = renderWaTemplate(waTemplateElektronik, Object.assign({
                    nama: getCustomerName(),
                    barang: `${currentItem.name} (${currentItem.brand})`,
                    wilayah: currentItem.region_name || '',
                    estimasi: range.pencairan_range_fmt,
                    persetujuan: getConsentText()
                }, getUtmVars()));

                const waUrl = `https://api.whatsapp.com/send?phone=${waBasePhone}&text=${encodeURIComponent(msg)}`;
                const btn = document.getElementById('wa-submit-btn');
                if (btn) {
                    btn.href = waUrl;
                }
            }

            ['simulasi-customer-name', 'simulasi-offer-consent'].forEach(function(id) {
                const el = document.getElementById(id);
                if (el) {
                    const eventName = id === 'simulasi-customer-name' ? 'input' : 'change';
                    el.addEventListener(eventName, function() {
                        if (id === 'simulasi-customer-name' && el.value.trim()) {
                            setCustomerNameInvalid(false);
                        }
                        if (id === 'simulasi-offer-consent' && el.checked) {
                            setCheckListInvalid(false);
                        }
                        updateWhatsAppLink();
                    });
                }
            });

            // Hide dropdown when clicking outside
            document.addEventListener('click', function(e) {
                const dropdown = document.getElementById('dropdown-search');
                const input = document.getElementById('simulasi-nama');
                if (!dropdown.contains(e.target) && e.target !== input) {
                    dropdown.style.display = 'none';
                }
            });

        })();
    </script>
@endpush
