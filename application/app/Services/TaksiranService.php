<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Throwable;

class TaksiranService
{
    /**
     * Daftar Kategori Khusus Elektronik
     */
    public static function getCategories(): array
    {
        return [
            [
                'id' => 'all',
                'name' => 'Pilih Jenis Barang Elektronik',
                'icon' => 'grid'
            ],
            [
                'id' => 'smartphone',
                'name' => 'Smartphone & Tablet',
                'icon' => 'smartphone',
                'desc' => 'iPhone, Samsung Galaxy, iPad, Xiaomi, Oppo, Vivo, dll.'
            ],
            [
                'id' => 'laptop',
                'name' => 'Laptop & Komputer',
                'icon' => 'laptop',
                'desc' => 'MacBook, Asus ROG/ZenBook, Lenovo Legion, HP, Acer, dll.'
            ],
            [
                'id' => 'kamera',
                'name' => 'Kamera & Lensa',
                'icon' => 'camera',
                'desc' => 'Sony Alpha, Canon EOS, Fujifilm, Nikon Mirrorless & DSLR.'
            ],
            [
                'id' => 'tv_audio',
                'name' => 'Smart TV & Audio',
                'icon' => 'tv',
                'desc' => 'Smart TV LED/OLED Samsung/LG, Speaker Marshall, JBL, Soundbar.'
            ],
            [
                'id' => 'gadget',
                'name' => 'Gadget & Konsol Game',
                'icon' => 'gamepad',
                'desc' => 'PlayStation 5, Nintendo Switch, Apple Watch, Drone DJI.'
            ],
        ];
    }

    /**
     * Hitung Biaya Administrasi (Tanpa Biaya Admin = 0)
     */
    public static function calculateAdminFee(float $pinjaman): float
    {
        return 0;
    }

    /**
     * Hitung Estimasi Rentang Nilai Taksiran & Pencairan (Grade Terendah 40% s/d Tertinggi 100% dari STLE)
     */
    public static function calculateGradeBreakdown(float $basePrice): array
    {
        $minPencairan = round($basePrice * 0.40);
        $maxPencairan = round($basePrice * 1.00);

        $range = [
            'taksir_min' => $minPencairan,
            'taksir_max' => $maxPencairan,
            'pinjaman_min' => $minPencairan,
            'pinjaman_max' => $maxPencairan,
            'pencairan_min' => $minPencairan,
            'pencairan_max' => $maxPencairan,
            'admin_min' => 0,
            'admin_max' => 0,

            'taksir_range_fmt' => 'Rp ' . number_format($minPencairan, 0, ',', '.') . ' - Rp ' . number_format($maxPencairan, 0, ',', '.'),
            'pinjaman_range_fmt' => 'Rp ' . number_format($minPencairan, 0, ',', '.') . ' - Rp ' . number_format($maxPencairan, 0, ',', '.'),
            'pencairan_range_fmt' => 'Rp ' . number_format($minPencairan, 0, ',', '.') . ' - Rp ' . number_format($maxPencairan, 0, ',', '.'),
            'admin_range_fmt' => 'Rp 0',
        ];

        return [
            'range' => $range,
        ];
    }

    /**
     * Search Elektronik dari Database db2 (db_gadaimulia) atau Fallback Catalog
     */
    public static function search(string $category = '', string $keyword = '', string $code = '', int $limit = 12): array
    {
        $keyword = trim($keyword);
        $code = trim($code);

        // 1. Coba query dari Database db2 (product.collateral_item_details & collateral_item_prices)
        $dbResults = self::searchFromDb2($category, $keyword, $code, $limit);
        if (!empty($dbResults)) {
            return $dbResults;
        }

        return [
            'status' => 404,
            'message' => 'Barang tidak ditemukan',
            'data' => [],
        ];
    }

    /**
     * Query data barang elektronik langsung dari db2 (db_gadaimulia)
     */
    protected static function searchFromDb2(string $category, string $keyword, string $code = '', int $limit = 12): array
    {
        $categoryMap = [
            'smartphone' => ['HANDPHONE', 'HANDPHONE-001', 'TABLET', 'TABLET-001'],
            'laptop' => ['LAPTOP', 'PC-ALL-IN-ONE'],
            'kamera' => ['KAMERA'],
            'tv_audio' => ['TELEVISI'],
            'gadget' => ['KONSOL', 'SMART WATCH', 'DRONE'],
        ];

        try {
            $db2 = DB::connection('db2');

            // Model Modern: product.collateral_item_details
            $query = $db2->table('product.collateral_item_details as d')
                ->join('product.collateral_items as c', 'c.collateral_items_id', '=', 'd.collateral_item_id')
                ->leftJoin('product.collateral_item_prices as p', function ($join) {
                    $join->on('p.collateral_item_detail_id', '=', 'd.collateral_item_detail_id')
                        ->where('p.is_active', true)
                        ->where('p.price', '>', 100000);
                })
                ->where('d.is_active', true);

            if (!empty($category) && isset($categoryMap[$category])) {
                $query->whereIn('c.code', $categoryMap[$category]);
            } else {
                $query->whereIn('c.code', '');
            }

            if (!empty($code)) {
                $query->where(function ($q) use ($code, $keyword) {
                    $q->where('d.code', $code);
                    if (!empty($keyword)) {
                        $q->orWhere('d.name', 'ILIKE', '%' . $keyword . '%');
                    }
                });
                $query->orderByRaw("CASE WHEN d.code = ? THEN 0 ELSE 1 END", [$code]);
            } elseif (!empty($keyword)) {
                $query->where('d.name', 'ILIKE', '%' . $keyword . '%');
            }

            $rows = $query->selectRaw('
                d.collateral_item_detail_id,
                d.code,
                d.name,
                c.name as category_name,
                c.code as category_code,
                MIN(p.price) as min_price,
                MAX(p.price) as max_price,
                AVG(p.price) as avg_price
            ')
                ->groupBy('d.collateral_item_detail_id', 'd.code', 'd.name', 'c.name', 'c.code')
                ->orderBy('d.name', 'ASC')
                ->limit($limit)
                ->get();

            if ($rows->isNotEmpty()) {
                $regionsByItem = self::getRegionsForItems(
                    $rows->pluck('collateral_item_detail_id')->map(fn ($id) => (int) $id)->all()
                );

                $list = [];
                foreach ($rows as $row) {
                    $stle = (float) $row->max_price;
                    if ($stle <= 100000) {
                        $stle = (float) $row->min_price;
                    }
                    if ($stle <= 100000) {
                        $stle = 5000000;
                    }

                    // Grade paling rendah 40% dan paling tinggi 100% dari harga STLE, tanpa biaya admin
                    $minPencairan = round($stle * 0.40);
                    $maxPencairan = round($stle * 1.00);

                    $range = [
                        'taksir_min' => $minPencairan,
                        'taksir_max' => $maxPencairan,
                        'pinjaman_min' => $minPencairan,
                        'pinjaman_max' => $maxPencairan,
                        'pencairan_min' => $minPencairan,
                        'pencairan_max' => $maxPencairan,
                        'admin_min' => 0,
                        'admin_max' => 0,

                        'taksir_range_fmt' => 'Rp ' . number_format($minPencairan, 0, ',', '.') . ' - Rp ' . number_format($maxPencairan, 0, ',', '.'),
                        'pinjaman_range_fmt' => 'Rp ' . number_format($minPencairan, 0, ',', '.') . ' - Rp ' . number_format($maxPencairan, 0, ',', '.'),
                        'pencairan_range_fmt' => 'Rp ' . number_format($minPencairan, 0, ',', '.') . ' - Rp ' . number_format($maxPencairan, 0, ',', '.'),
                        'admin_range_fmt' => 'Rp 0',
                    ];

                    $list[] = [
                        'detail_id' => (int) $row->collateral_item_detail_id,
                        'code' => $row->code ?: strtoupper(substr(md5($row->name), 0, 8)),
                        'name' => $row->name,
                        'brand' => $row->category_name ?: 'Elektronik',
                        'category' => $category ?: 'electronics',
                        'base_price' => $stle,
                        'base_price_fmt' => 'Rp ' . number_format($stle, 0, ',', '.'),
                        'breakdown' => [
                            'range' => $range,
                        ],
                        'regions' => $regionsByItem[(int) $row->collateral_item_detail_id] ?? [],
                    ];
                }

                return $list;
            }
        } catch (Throwable $e) {
            // DB2 error / timeout, proceed to fallback
        }

        // Coba model lama (tblbarang) jika ada
        try {
            $db2 = DB::connection('db2');
            $legacyQuery = $db2->table('tblbarang as b')
                ->join('tblbarang_detail as bd', 'bd.fk_barang', '=', 'b.kd_barang')
                ->where('b.barang_active', 'true')
                ->where('bd.fk_wilayah', '2');

            if (!empty($code)) {
                $legacyQuery->where('b.kd_barang', $code);
            } elseif (!empty($keyword)) {
                $legacyQuery->where('b.nm_barang', 'ILIKE', '%' . $keyword . '%');
            }

            $legacyRows = $legacyQuery->select('b.kd_barang', 'b.nm_barang', 'bd.harga')->limit($limit)->get();
            if ($legacyRows->isNotEmpty()) {
                $list = [];
                foreach ($legacyRows as $r) {
                    $basePrice = (float) $r->harga;
                    if ($basePrice <= 0)
                        continue;

                    $breakdown = self::calculateGradeBreakdown($basePrice);
                    $list[] = [
                        'code' => $r->kd_barang,
                        'name' => $r->nm_barang,
                        'brand' => 'Elektronik',
                        'category' => $category ?: 'electronics',
                        'base_price' => $basePrice,
                        'base_price_fmt' => 'Rp ' . number_format($basePrice, 0, ',', '.'),
                        'breakdown' => $breakdown,
                    ];
                }
                if (!empty($list))
                    return $list;
            }
        } catch (Throwable $e) {
            // Ignore
        }

        return [];
    }

    public static function getRegionsForItems(array $detailIds): array
    {
        $detailIds = array_values(array_unique(array_filter($detailIds, fn ($id) => $id > 0)));
        if (empty($detailIds)) {
            return [];
        }

        try {
            $rows = DB::connection('db2')
                ->table('product.collateral_item_prices as cip')
                ->join('master.region as rg', 'rg.region_id', '=', 'cip.region_id')
                ->whereIn('cip.collateral_item_detail_id', $detailIds)
                ->where('cip.is_active', true)
                ->where('cip.price', '>', 0)
                ->where('rg.is_active', true)
                ->groupBy('cip.collateral_item_detail_id', 'rg.region_id', 'rg.region_name', 'rg.region_code')
                ->orderBy('rg.region_name', 'ASC')
                ->selectRaw('cip.collateral_item_detail_id, rg.region_id, rg.region_name, rg.region_code, MAX(cip.price) as price')
                ->get();

            $grouped = [];
            foreach ($rows as $row) {
                $grouped[(int) $row->collateral_item_detail_id][] = [
                    'region_id' => (int) $row->region_id,
                    'region_name' => (string) $row->region_name,
                    'region_code' => (string) ($row->region_code ?? ''),
                    'price' => (float) $row->price,
                ];
            }

            return $grouped;
        } catch (Throwable $e) {
            return [];
        }
    }

    public static function getRegions(int $detailId): array
    {
        if ($detailId <= 0) {
            return [];
        }

        return Cache::remember("simulasi:regions:{$detailId}", now()->addMinutes(10), function () use ($detailId) {
            return self::getRegionsForItems([$detailId])[$detailId] ?? [];
        });
    }

    public static function getRegionCode(int $regionId): string
    {
        if ($regionId <= 0) {
            return '';
        }

        return Cache::remember("simulasi:region_code:{$regionId}", now()->addMinutes(10), function () use ($regionId) {
            try {
                $code = DB::connection('db2')
                    ->table('master.region')
                    ->where('region_id', $regionId)
                    ->value('region_code');

                return trim((string) ($code ?? ''));
            } catch (Throwable $e) {
                return '';
            }
        });
    }

    public static function getRegionPrice(int $detailId, int $regionId): float
    {
        if ($detailId <= 0 || $regionId <= 0) {
            return 0;
        }

        try {
            $price = DB::connection('db2')
                ->table('product.collateral_item_prices')
                ->where('collateral_item_detail_id', $detailId)
                ->where('region_id', $regionId)
                ->where('is_active', true)
                ->max('price');

            return (float) ($price ?? 0);
        } catch (Throwable $e) {
            return 0;
        }
    }
}

