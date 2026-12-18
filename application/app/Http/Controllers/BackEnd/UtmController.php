<?php

namespace App\Http\Controllers\BackEnd;

use App\Exports\DataExport;
use App\Models\Config;
use App\Models\UtmLog;
use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Response;

class UtmController extends BackEndController
{
    public function __construct()
    {
        $this->middleware('auth');
        parent::__construct();
    }

    public const DEFAULT_WA_ELEKTRONIK = "Halo Serba Gadai, saya {nama} ingin mengajukan taksiran gadai elektronik:\n* Barang: {barang}\n* Wilayah: {wilayah}\n* Estimasi Rentang Pencairan: {estimasi}\n* Kode Ref: {kode_ref}\n\n{persetujuan}";

    public const DEFAULT_WA_EMAS = "Halo Serba Gadai, saya {nama} ingin mengajukan taksiran gadai emas:\n* Barang Jaminan: {barang}\n* Kadar / Berat: {kadar} Karat / {berat} gr\n* Estimasi Nilai Taksiran: {estimasi}\n* Kode Ref: {kode_ref}\n\n{persetujuan}";

    public function index()
    {
        $config = Config::find(1);
        $data['sidebar'] = 'utm';
        $data['waElektronik'] = ($config && !empty($config->whatsapp_simulasi_elektronik))
            ? $config->whatsapp_simulasi_elektronik
            : self::DEFAULT_WA_ELEKTRONIK;
        $data['waEmas'] = ($config && !empty($config->whatsapp_simulasi_emas))
            ? $config->whatsapp_simulasi_emas
            : self::DEFAULT_WA_EMAS;
        $data['defaultWaElektronik'] = self::DEFAULT_WA_ELEKTRONIK;
        $data['defaultWaEmas'] = self::DEFAULT_WA_EMAS;

        return view('backend.utm.index', $data);
    }

    public function saveWhatsappTemplate(Request $request)
    {
        $validated = $request->validate([
            'whatsapp_simulasi_elektronik' => 'nullable|string|max:2000',
            'whatsapp_simulasi_emas'       => 'nullable|string|max:2000',
        ]);

        $config = Config::find(1);
        if (!$config) {
            return Response::json(['status' => 'error', 'message' => 'Config tidak ditemukan'], 404);
        }

        $elek = isset($validated['whatsapp_simulasi_elektronik']) ? trim($validated['whatsapp_simulasi_elektronik']) : '';
        $emas = isset($validated['whatsapp_simulasi_emas']) ? trim($validated['whatsapp_simulasi_emas']) : '';

        $config->whatsapp_simulasi_elektronik = $elek !== '' ? $elek : null;
        $config->whatsapp_simulasi_emas = $emas !== '' ? $emas : null;
        $config->save();

        return Response::json([
            'status'  => 'success',
            'message' => 'Template text WhatsApp berhasil disimpan.',
        ]);
    }

    private function buildFilteredQuery(Request $request)
    {
        $datas = UtmLog::orderBy('created_at', 'desc');

        $filter = [
            'utm_logs.unique_code'   => 'like',
            'utm_logs.customer_name' => 'like',
            'utm_logs.utm_source'    => 'like',
            'utm_logs.utm_medium'    => 'like',
            'utm_logs.utm_campaign'  => 'like',
            'utm_logs.utm_gpb'  => 'like',
        ];

        foreach ($filter as $key => $operator) {
            $reqKey = str_replace('.', '_', $key);
            if (!empty($request->$reqKey)) {
                $datas->where($key, $operator, '%' . $request->$reqKey . '%');
            }
        }

        return $datas;
    }

    public function indexData(Request $request)
    {
        $datas = $this->buildFilteredQuery($request);

        return DataTables::of($datas->get())
            ->editColumn('unique_code', function ($data) {
                return '<span class="label label-primary" style="font-size:12px;">' . e($data->unique_code) . '</span>';
            })
            ->editColumn('customer_name', function ($data) {
                return !empty($data->customer_name) ? e($data->customer_name) : '-';
            })
            ->editColumn('offer_consent', function ($data) {
                return $data->offer_consent
                    ? '<span class="label label-success">Setuju</span>'
                    : '<span class="label label-default">Tidak</span>';
            })
            ->editColumn('landing_url', function ($data) {
                if (empty($data->landing_url)) {
                    return '-';
                }
                return '<span title="' . e($data->landing_url) . '">' . e(Str::limit($data->landing_url, 45)) . '</span>';
            })
            ->editColumn('created_at', function ($data) {
                return $data->created_at ? $data->created_at->copy()->timezone('Asia/Jakarta')->format('Y-m-d H:i:s') . ' WIB' : '-';
            })
            ->addColumn('action', function ($data) {
                $params = array_filter([
                    'utm_source'   => $data->utm_source,
                    'utm_medium'   => $data->utm_medium,
                    'utm_campaign' => $data->utm_campaign,
                    'utm_term'     => $data->utm_term,
                    'utm_content'  => $data->utm_content,
                    'utm_gpb'      => $data->utm_gpb,
                ]);
                $baseUrl = $data->landing_url ? strtok($data->landing_url, '?') : url('/');
                $fullUrl = !empty($params) ? $baseUrl . '?' . http_build_query($params) : $baseUrl;

                $copyBtn = '<button type="button" class="btn btn-xs btn-info" onclick="copyUtmUrl(this)" data-url="' . e($fullUrl) . '" title="Copy Link UTM"><i class="fa fa-copy"></i> Copy</button> ';
                $delBtn  = '<button type="button" class="btn btn-xs btn-danger" onclick="deleteUtm(' . (int) $data->id . ')" title="Hapus"><i class="fa fa-trash"></i></button>';

                return $copyBtn . $delBtn;
            })
            ->escapeColumns([])
            ->make(true);
    }

    public function save(Request $request)
    {
        $validated = $request->validate([
            'utm_source'   => 'required|string|max:150',
            'utm_medium'   => 'nullable|string|max:150',
            'utm_campaign' => 'nullable|string|max:150',
            'utm_term'     => 'nullable|string|max:150',
            'utm_content'  => 'nullable|string|max:150',
            'utm_gpb'  => 'nullable|string|max:150',
            'landing_url'  => 'nullable|string|max:500',
        ]);

        $params = array_filter([
            'utm_source'   => trim($validated['utm_source']),
            'utm_medium'   => isset($validated['utm_medium']) ? trim($validated['utm_medium']) : null,
            'utm_campaign' => isset($validated['utm_campaign']) ? trim($validated['utm_campaign']) : null,
            'utm_term'     => isset($validated['utm_term']) ? trim($validated['utm_term']) : null,
            'utm_content'  => isset($validated['utm_content']) ? trim($validated['utm_content']) : null,
            'utm_gpb'      => isset($validated['utm_gpb']) ? trim($validated['utm_gpb']) : null,
        ]);

        $baseUrl = !empty($validated['landing_url']) ? trim($validated['landing_url']) : url('/');
        $separator = str_contains($baseUrl, '?') ? '&' : '?';
        $fullUrl = $baseUrl . $separator . http_build_query($params);

        return Response::json([
            'status' => 'success',
            'data'   => [
                'landing_url' => Str::limit($fullUrl, 500, ''),
                'params'      => $params,
            ],
        ]);
    }

    public function export(Request $request)
    {
        $datas = $this->buildFilteredQuery($request)->get();

        $data['data'] = [
            'model' => UtmLog::class,
            'items' => $datas,
        ];

        $data['properties'] = [
            'title'       => 'Export Data UTM Tracking',
            'description' => 'Data UTM Tracking',
        ];

        return Excel::download(new DataExport($data), 'export_utm_' . time() . '.xlsx');
    }

    public function delete($id = null)
    {
        $item = UtmLog::find($id);
        if (!$item) {
            return Response::json(['status' => 'error', 'message' => 'Data tidak ditemukan'], 404);
        }
        $item->delete();

        return Response::json(['status' => 'success']);
    }
}
