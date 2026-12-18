<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class UtmLog extends Model
{
    use SoftDeletes;

    protected $table = 'utm_logs';

    protected $fillable = [
        'unique_code',
        'customer_name',
        'offer_consent',
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'utm_term',
        'utm_content',
        'landing_url',
        'ip_address',
        'user_agent',
        'utm_gpb',
    ];

    const exportData = [
        'unique_code'         => 'Kode Unik',
        'customer_name'       => 'Nama',
        'offer_consent_label' => 'Setuju Promo',
        'utm_source'          => 'UTM Source',
        'utm_medium'          => 'UTM Medium',
        'utm_campaign'        => 'UTM Campaign',
        'utm_term'            => 'UTM Term',
        'utm_content'         => 'UTM Content',
        'utm_gpb'             => 'UTM GPB',
        'landing_url'         => 'Landing URL',
        'created_at_wib'      => 'Created (WIB)',
    ];

    protected $casts = [
        'offer_consent' => 'boolean',
    ];

    public function getOfferConsentLabelAttribute(): string
    {
        return $this->offer_consent ? 'Setuju' : 'Tidak';
    }

    public function getCreatedAtWibAttribute(): string
    {
        return $this->created_at
            ? $this->created_at->copy()->timezone('Asia/Jakarta')->format('Y-m-d H:i:s') . ' WIB'
            : '-';
    }

    /**
     * Generate a unique tracking code.
     * Format dengan wilayah: {kode_wilayah}-gpn{nomorUrut} (contoh: 201-gpn0001).
     * Fallback tanpa wilayah: UTM-XXXXXXXX.
     */
    public static function generateUniqueCode(?string $regionCode = null): string
    {
        $regionCode = trim((string) $regionCode);
        if ($regionCode !== '') {
            $prefix = $regionCode . '-gpn';
            $existingCodes = self::withTrashed()->where('unique_code', 'like', $prefix . '%')->pluck('unique_code');

            $maxSeq = 0;
            foreach ($existingCodes as $existing) {
                $suffix = substr((string) $existing, strlen($prefix));
                if (ctype_digit($suffix)) {
                    $num = (int) $suffix;
                    if ($num > $maxSeq) {
                        $maxSeq = $num;
                    }
                }
            }

            $seq = $maxSeq + 1;
            do {
                $code = $prefix . str_pad((string) $seq, 2, '0', STR_PAD_LEFT);
                $seq++;
            } while (self::withTrashed()->where('unique_code', $code)->exists());

            return $code;
        }

        do {
            $code = 'UTM-' . strtoupper(Str::random(8));
        } while (self::withTrashed()->where('unique_code', $code)->exists());

        return $code;
    }
}
