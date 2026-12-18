<?php

namespace App\Http\Controllers\FrontEnd;

use App\Models\Outlet;
use App\Models\Pages;
use App\Models\Promo;
use App\Models\UtmLog;
use App\Services\MailerService;
use App\Services\TaksiranService;
use App\Services\UtmService;
use App\Util\Constant;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageController extends FrontEndController
{
    public function __construct()
    {
        parent::__construct();
    }

    public function home()
    {
        $data['page'] = json_decode(Pages::where('types', Constant::PAGES_TYPES_HOME)->first()->content);
        $data['promos'] = Promo::active()->orderBy('valid_date', 'desc')->limit(6)->get();
        $data['outlets'] = Outlet::with('province')->active()->get();
        return view('frontend.pages.home', $data);
    }

    public function simulasi(Request $request, UtmService $utmService)
    {
        $categories = TaksiranService::getCategories();
        $initialItems = TaksiranService::search('', '', 8);
        $utmSession = $utmService->get($request);
        return view('frontend.pages.simulasi', compact('categories', 'initialItems', 'utmSession'));
    }

    public function whatsapp(Request $request, UtmService $utmService)
    {
        $sessionUtm = $utmService->get($request);
        $rawSource = $request->input('utm_source') ?: ($sessionUtm['utm_source'] ?? null);
        $utmSource = !empty($rawSource) ? $rawSource : 'direct';
        $utmMedium = $request->input('utm_medium') ?: ($sessionUtm['utm_medium'] ?? null);
        $utmCampaign = $request->input('utm_campaign') ?: ($sessionUtm['utm_campaign'] ?? null);
        $utmTerm = $request->input('utm_term') ?: ($sessionUtm['utm_term'] ?? null);
        $utmContent = $request->input('utm_content') ?: ($sessionUtm['utm_content'] ?? null);
        $utmGpb = $request->input('utm_gpb') ?: ($sessionUtm['utm_gpb'] ?? null);

        $uniqueCode = UtmLog::generateUniqueCode();

        UtmLog::create([
            'unique_code' => Str::limit((string) $uniqueCode, 32, ''),
            'offer_consent' => false,
            'utm_source' => Str::limit((string) $utmSource, 150, ''),
            'utm_medium' => $utmMedium !== null ? Str::limit((string) $utmMedium, 150, '') : null,
            'utm_campaign' => $utmCampaign !== null ? Str::limit((string) $utmCampaign, 150, '') : null,
            'utm_term' => $utmTerm !== null ? Str::limit((string) $utmTerm, 150, '') : null,
            'utm_content' => $utmContent !== null ? Str::limit((string) $utmContent, 150, '') : null,
            'utm_gpb' => $utmGpb !== null ? Str::limit((string) $utmGpb, 150, '') : null,
            'landing_url' => Str::limit((string) ($request->input('landing_url') ?: $request->fullUrl()), 500, ''),
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 500, ''),
        ]);

        $config = \App\Models\Config::find(1);
        $waNumber = preg_replace('/[^0-9]/', '', ($config->whatsapp ?? '') ?: '6281181126771');
        if (str_starts_with($waNumber, '0')) {
            $waNumber = '62' . substr($waNumber, 1);
        }

        $message = "Halooo Serba Gadai👋 Aku mau kepoin layanan Serba Gadai nih!, boleh info lebih lanjut?😁";
        if (!empty($rawSource)) {
            $message .= "\n\nSource: " . trim((string) $rawSource);
        }

        return redirect()->away('https://api.whatsapp.com/send?phone=' . $waNumber . '&text=' . rawurlencode($message));
    }

    public function searchTaksiran(Request $request)
    {
        // Security: Validation & Sanitization
        $validated = $request->validate([
            'jenis' => 'nullable|string|max:40',
            'nama' => 'nullable|string|max:100',
            'kode' => 'nullable|string|max:50',
        ]);

        $allowedCategories = ['all', 'smartphone', 'laptop', 'kamera', 'tv_audio', 'gadget'];
        $rawCategory = trim((string) ($validated['jenis'] ?? ''));
        $category = in_array($rawCategory, $allowedCategories, true) ? $rawCategory : '';

        // Sanitize search query: strip tags, remove unwanted control chars, trim
        $rawQuery = (string) ($validated['nama'] ?? '');
        $query = trim(strip_tags(preg_replace('/[\x00-\x1F\x7F]/u', '', $rawQuery)));
        $query = mb_substr($query, 0, 100);

        // Sanitize item code
        $rawCode = (string) ($validated['kode'] ?? '');
        $code = trim(strip_tags(preg_replace('/[\x00-\x1F\x7F]/u', '', $rawCode)));
        $code = mb_substr($code, 0, 50);

        $results = TaksiranService::search($category, $query, $code, 12);

        return response()->json([
            'status' => 'success',
            'count' => count($results),
            'data' => $results,
        ], 200, [
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options' => 'SAMEORIGIN',
        ]);
    }

    public function calculateCustomTaksiran(Request $request)
    {
        // Security: Validation & Sanitization
        $validated = $request->validate([
            'price' => 'required|numeric|min:100000|max:500000000',
        ]);

        $price = (float) $validated['price'];
        $breakdown = TaksiranService::calculateGradeBreakdown($price);

        return response()->json([
            'status' => 'success',
            'data' => $breakdown,
        ], 200, [
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options' => 'SAMEORIGIN',
        ]);
    }

    public function getWilayah(Request $request)
    {
        $validated = $request->validate([
            'detail_id' => 'required|integer|min:1',
        ]);

        return response()->json([
            'status' => 'success',
            'data' => TaksiranService::getRegions((int) $validated['detail_id']),
        ], 200, [
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options' => 'SAMEORIGIN',
        ]);
    }

    public function getHargaWilayah(Request $request)
    {
        $validated = $request->validate([
            'detail_id' => 'required|integer|min:1',
            'wilayah' => 'required|integer|min:1',
        ]);

        $price = TaksiranService::getRegionPrice((int) $validated['detail_id'], (int) $validated['wilayah']);
        $headers = [
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options' => 'SAMEORIGIN',
        ];

        if ($price <= 0) {
            return response()->json([
                'status' => 'not_found',
                'message' => 'Harga barang untuk wilayah ini belum tersedia.',
            ], 200, $headers);
        }

        return response()->json([
            'status' => 'success',
            'data' => [
                'base_price' => $price,
                'base_price_fmt' => 'Rp ' . number_format($price, 0, ',', '.'),
                'breakdown' => TaksiranService::calculateGradeBreakdown($price),
            ],
        ], 200, $headers);
    }

    public function getRefCode(Request $request)
    {
        $validated = $request->validate([
            'wilayah' => 'required|integer|min:1',
        ]);

        $regionCode = TaksiranService::getRegionCode((int) $validated['wilayah']);
        $code = UtmLog::generateUniqueCode($regionCode !== '' ? $regionCode : null);

        return response()->json([
            'status' => 'success',
            'unique_code' => $code,
            'region_code' => $regionCode,
        ], 200, [
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options' => 'SAMEORIGIN',
        ]);
    }

    public function trackUtm(Request $request, UtmService $utmService)
    {
        $validated = $request->validate([
            'customer_name' => 'nullable|string|max:150',
            'offer_consent' => 'nullable|boolean',
            'region_id' => 'nullable|integer|min:1',
        ]);

        $rawCustomerName = (string) ($validated['customer_name'] ?? '');
        $customerName = trim(strip_tags(preg_replace('/[\x00-\x1F\x7F]/u', '', $rawCustomerName)));
        $customerName = mb_substr($customerName, 0, 150);
        $offerConsent = (bool) ($validated['offer_consent'] ?? false);

        $sessionUtm = $utmService->get($request);
        $utmSource = $sessionUtm['utm_source'] ?? $request->input('utm_source');

        if (empty($utmSource)) {
            if ($customerName === '') {
                return response()->json(['status' => 'skipped']);
            }
            $utmSource = 'direct';
        }

        $regionId = (int) ($validated['region_id'] ?? 0);
        $regionCode = $regionId > 0 ? TaksiranService::getRegionCode($regionId) : '';

        $uniqueCode = $request->input('unique_code') ?: ($sessionUtm['unique_code'] ?? null);
        if (empty($uniqueCode) || ($regionCode !== '' && str_starts_with((string) $uniqueCode, 'UTM-'))) {
            $uniqueCode = UtmLog::generateUniqueCode($regionCode !== '' ? $regionCode : null);
        }

        $utmLog = UtmLog::firstOrCreate(
            ['unique_code' => Str::limit((string) $uniqueCode, 32, '')],
            [
                'customer_name' => $customerName !== '' ? $customerName : null,
                'offer_consent' => $offerConsent,
                'utm_source' => Str::limit((string) $utmSource, 150, ''),
                'utm_medium' => isset($sessionUtm['utm_medium']) ? Str::limit((string) $sessionUtm['utm_medium'], 150, '') : ($request->filled('utm_medium') ? Str::limit((string) $request->input('utm_medium'), 150, '') : null),
                'utm_campaign' => isset($sessionUtm['utm_campaign']) ? Str::limit((string) $sessionUtm['utm_campaign'], 150, '') : ($request->filled('utm_campaign') ? Str::limit((string) $request->input('utm_campaign'), 150, '') : null),
                'utm_term' => isset($sessionUtm['utm_term']) ? Str::limit((string) $sessionUtm['utm_term'], 150, '') : ($request->filled('utm_term') ? Str::limit((string) $request->input('utm_term'), 150, '') : null),
                'utm_content' => isset($sessionUtm['utm_content']) ? Str::limit((string) $sessionUtm['utm_content'], 150, '') : ($request->filled('utm_content') ? Str::limit((string) $request->input('utm_content'), 150, '') : null),
                'utm_gpb' => isset($sessionUtm['utm_gpb']) ? Str::limit((string) $sessionUtm['utm_gpb'], 150, '') : ($request->filled('utm_gpb') ? Str::limit((string) $request->input('utm_gpb'), 150, '') : null),
                'landing_url' => Str::limit((string) ($sessionUtm['landing_url'] ?? $request->input('landing_url', url('/simulasi'))), 500, ''),
                'ip_address' => $request->ip(),
                'user_agent' => Str::limit((string) $request->userAgent(), 500, ''),
            ]
        );

        if (!$utmLog->wasRecentlyCreated && ($customerName !== '' || $request->has('offer_consent'))) {
            if ($customerName !== '') {
                $utmLog->customer_name = $customerName;
            }
            if ($request->has('offer_consent')) {
                $utmLog->offer_consent = $offerConsent;
            }
            $utmLog->save();
        }

        return response()->json([
            'status' => 'success',
            'unique_code' => $utmLog->unique_code,
        ]);
    }

    public function about()
    {
        $data['page'] = json_decode(Pages::where('types', Constant::PAGES_TYPES_ABOUT)->first()->content);
        $data['outlets'] = Outlet::active()
            ->select('province.image', 'outlets.province_id', 'province.name as province_name')
            ->join('province', 'province.id', '=', 'outlets.province_id')
            ->orderBy('province.outlet_count', 'desc')
            ->groupBy('outlets.province_id', 'province.image', 'province.name', 'province.outlet_count')
            ->limit(3)
            ->get();
        return view('frontend.pages.about', $data);
    }

    public function sendContact(Request $request)
    {
        $contact = new stdClass();
        $contact->name = $request->name;
        $contact->email = $request->email;
        $contact->message = $request->message;
        MailerService::contact($contact);

        return view('frontend.pages.contact')->with('success', 'Terima kasih telah menghubungi kami');
    }
}



