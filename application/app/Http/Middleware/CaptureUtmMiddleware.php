<?php

namespace App\Http\Middleware;

use App\Models\UtmLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class CaptureUtmMiddleware
{
    public const SESSION_KEY = 'utm_params';

    public const KEYS = [
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'utm_term',
        'utm_content',
        'utm_gpb',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $incoming = collect($request->only(self::KEYS))
            ->filter(fn ($value) => is_string($value) && filled(trim($value)))
            ->map(fn ($value) => Str::limit(trim($value), 150, ''))
            ->all();

        if (!empty($incoming)) {
            $existing = $request->session()->get(self::SESSION_KEY, []);
            $merged = array_merge($existing, $incoming);

            // Generate unique_code di session saja; simpan ke DB dilakukan saat klik "Ajukan Gadai"
            $existingSignature = $request->session()->get('utm_signature');
            $utmOnly = collect($merged)->only(self::KEYS)->all();
            $newSignature = md5(json_encode($utmOnly));

            if (empty($merged['unique_code']) || $existingSignature !== $newSignature) {
                try {
                    $merged['unique_code'] = UtmLog::generateUniqueCode();
                } catch (Throwable $e) {
                    $merged['unique_code'] = 'UTM-' . strtoupper(Str::random(8));
                }
                $merged['landing_url'] = Str::limit($request->fullUrl(), 500, '');
                $request->session()->put('utm_signature', $newSignature);
            }

            $request->session()->put(self::SESSION_KEY, $merged);
        }

        return $next($request);
    }
}