<?php

namespace App\Services;

use App\Models\Config;
use App\Http\Middleware\CaptureUtmMiddleware;
use Illuminate\Http\Request;

class UtmService
{
    public function get(Request $request): array
    {
        return $request->session()->get(CaptureUtmMiddleware::SESSION_KEY, []);
    }

    public function buildWhatsappUrl(Request $request, string $phone = '62812XXXXXXXX'): string
    {
        $data['config'] = Config::find(1);
        $utm      = $this->get($request);
        $source   = $utm['utm_source'] ?? 'website';
        $campaign = $utm['utm_campaign'] ?? null;
        $code     = $utm['unique_code'] ?? null;
        $gpb      = $utm['utm_gpb'] ?? null;

        $refTag = $campaign ? "{$source} - {$campaign} - {$gpb}" : $source;

        $pesan = "Halo Serba Gadai, saya mau mengajukan gadai.\n\n"
               . "Sumber: {$refTag}";

        if ($code) {
            $pesan .= "\nKode Ref: {$code}";
        }

        return "https://wa.me/{$phone}?text=" . rawurlencode($pesan);
    }
}